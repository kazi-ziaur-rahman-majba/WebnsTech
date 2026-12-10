import { useEffect, useState } from 'react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_BUSINESS } from '../../cashboi/data/fallbackContent';
import Seo, { PLAY_STORE_URL } from '../../cashboi/components/Seo';
import { useContent } from '../../cashboi/content/useContent';
import { CtaBand, PageHero, PlayButton, SectionHead, SmartLink } from '../../cashboi/components/site/ui';

export default function Business() {
  const [data, setData] = useState(() => cachedOr('/cms/api/public/business', FALLBACK_BUSINESS));
  const c = useContent('business');
  const { t } = c;
  const g = c.global.general;

  useEffect(() => {
    withFallback(() => publicApi.business(), FALLBACK_BUSINESS).then(setData);
  }, []);

  const { hero, features, businessTypes } = data;

  return (
    <>
      <Seo title={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/business" />
      <PageHero tag="CashBoi Business" title={hero?.title || 'ব্যবসার হিসাব'} subtitle={hero?.subtitle}>
        <PlayButton url={hero?.primaryBtnUrl && /play\.google/.test(hero.primaryBtnUrl) ? hero.primaryBtnUrl : PLAY_STORE_URL} />
        <SmartLink to={g.bookingUrl} className="ws-btn ws-btn--ghost-light">{g.bookingText}</SmartLink>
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

      {businessTypes?.length > 0 && (
        <section className="ws-section ws-section--alt">
          <div className="ws-container">
            <SectionHead tag={c.types.tag} title={c.types.title} lead={t(c.types.lead)} />
            <div className="ws-types ws-reveal">
              {businessTypes.map((b) => (
                <div key={b.id}><span>{b.icon}</span><b>{b.labelBn}</b></div>
              ))}
            </div>
          </div>
        </section>
      )}

      <div style={{ paddingTop: 88 }}>
        <CtaBand
          title={t(c.cta.title)}
          text={t(c.cta.text)}
          playUrl={PLAY_STORE_URL}
          secondary={<SmartLink to={g.bookingUrl} className="ws-btn ws-btn--ghost-light">{g.bookingText}</SmartLink>}
        />
      </div>
    </>
  );
}
