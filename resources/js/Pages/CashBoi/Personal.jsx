import FeatureGrid from '../../cashboi/components/site/FeatureGrid';
import { useEffect, useState } from 'react';
import { ChevronDown, Wallet } from 'lucide-react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_PERSONAL } from '../../cashboi/data/fallbackContent';
import Seo, { JsonLd, PLAY_STORE_URL } from '../../cashboi/components/Seo';
import { toBn, useContent } from '../../cashboi/content/useContent';
import { CtaBand, DownloadButton, PageHero, SectionHead } from '../../cashboi/components/site/ui';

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
    <main className="ws-content">
      <Seo title={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/personal" />
      <JsonLd id="personal-faq" data={faqLd} />
      <PageHero tag="ক্যাশবই পার্সোনাল" icon={Wallet}
        image={hero?.heroImage || '/assets/c4.png'} imageAlt={hero?.heroImageAlt || 'ক্যাশবইয়ে ব্যক্তিগত হিসাবের ড্যাশবোর্ড'}
        title={hero?.title || 'ব্যক্তিগত হিসাব'} subtitle={hero?.subtitle}>
        <DownloadButton url={hero?.primaryBtnUrl && /play\.google/.test(hero.primaryBtnUrl) ? hero.primaryBtnUrl : PLAY_STORE_URL} />
      </PageHero>

      {features?.length > 0 && (
        <section className="ws-section">
          <div className="ws-container">
            <SectionHead tag={c.features.tag} title={c.features.title} lead={t(c.features.lead)} />
            <FeatureGrid features={features} />
          </div>
        </section>
      )}

      {(steps?.length > 0 || faqs?.length > 0) && (
        <section className="ws-section ws-bg-slate">
          <div className="ws-container cb-personal-guide">
            {steps?.length > 0 && (
              <div>
                <SectionHead align="left" tag={c.steps.tag} title={t(c.steps.title, { n: toBn(steps.length) })} />
                <ol className="ws-timeline">
                  {steps.map((s, i) => (
                    <li key={s.id}>
                      <span>{s.stepNumber || toBn(i + 1)}</span>
                      <div><h3>{s.title}</h3><p>{s.description}</p></div>
                    </li>
                  ))}
                </ol>
              </div>
            )}
            {faqs?.length > 0 && (
              <div id="faq">
                <SectionHead align="left" tag={c.faq.tag} title={c.faq.title} />
                <div className="ws-faq">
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
      )}

      <CtaBand title={t(c.cta.title)} text={t(c.cta.text)} playUrl={PLAY_STORE_URL} />
    </main>
  );
}
