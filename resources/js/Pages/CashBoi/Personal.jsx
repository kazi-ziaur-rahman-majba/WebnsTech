import { useEffect, useState } from 'react';
import { ChevronDown } from 'lucide-react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_PERSONAL } from '../../cashboi/data/fallbackContent';
import Seo, { JsonLd, PLAY_STORE_URL } from '../../cashboi/components/Seo';
import { toBn, useContent } from '../../cashboi/content/useContent';
import { CtaBand, PageHero, PlayButton, SectionHead } from '../../cashboi/components/site/ui';

const STEP_COLORS = ['#0E2A4D', '#0E9F6E', '#E9A23B'];

export default function Personal() {
  const [data, setData] = useState(() => cachedOr('/cms/api/public/personal', FALLBACK_PERSONAL));
  const c = useContent('personal');
  const { t } = c;

  useEffect(() => {
    withFallback(() => publicApi.personal(), FALLBACK_PERSONAL).then(setData);
  }, []);

  const { hero, features, steps, faqs } = data;
  const faqLd = faqs?.length ? {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: faqs.map((f) => ({ '@type': 'Question', name: f.question, acceptedAnswer: { '@type': 'Answer', text: f.answer } })),
  } : null;

  return (
    <>
      <Seo title={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/personal" />
      <JsonLd id="personal-faq" data={faqLd} />
      <PageHero variant="green" tag="CashBoi Personal" title={hero?.title || 'ব্যক্তিগত হিসাব'} subtitle={hero?.subtitle}>
        <PlayButton url={hero?.primaryBtnUrl && /play\.google/.test(hero.primaryBtnUrl) ? hero.primaryBtnUrl : PLAY_STORE_URL} />
      </PageHero>

      {features?.length > 0 && (
        <section className="ws-section">
          <div className="ws-container">
            <SectionHead tag={c.features.tag} title={c.features.title} lead={t(c.features.lead)} />
            <div className="ws-grid ws-grid--3">
              {features.map((f) => (
                <article className="ws-card ws-reveal" key={f.id}>
                  <span className={`ws-icon ws-icon--${f.iconColor || 'navy'}`}>{f.icon}</span>
                  <h3>{String(f.title || '').trim()}</h3>
                  <p>{f.description}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      <section className="ws-section ws-section--alt">
        <div className="ws-container ws-split" style={{ alignItems: 'start' }}>
          {steps?.length > 0 && (
            <div className="ws-reveal">
              <SectionHead align="left" tag={c.steps.tag} title={t(c.steps.title, { n: toBn(steps.length) })} />
              <ol className="ws-timeline">
                {steps.map((s, i) => (
                  <li key={s.id}>
                    <span style={{ background: STEP_COLORS[i % STEP_COLORS.length] }}>{s.stepNumber || toBn(i + 1)}</span>
                    <div><h3>{s.title}</h3><p>{s.description}</p></div>
                  </li>
                ))}
              </ol>
            </div>
          )}
          {faqs?.length > 0 && (
            <div className="ws-reveal">
              <SectionHead align="left" tag={c.faq.tag} title={c.faq.title} />
              <div className="ws-faq" style={{ margin: 0 }}>
                {faqs.map((f, i) => (
                  <details key={f.id ?? f.question} open={i === 0}>
                    <summary>{String(f.question || '').trim()} <ChevronDown size={18} /></summary>
                    <div>{f.answer}</div>
                  </details>
                ))}
              </div>
            </div>
          )}
        </div>
      </section>

      <div style={{ paddingTop: 88 }}>
        <CtaBand title={t(c.cta.title)} text={t(c.cta.text)} playUrl={PLAY_STORE_URL} />
      </div>
    </>
  );
}
