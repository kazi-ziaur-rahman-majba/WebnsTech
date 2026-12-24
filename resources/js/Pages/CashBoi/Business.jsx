import { Store } from 'lucide-react';
import FeatureGrid from '../../cashboi/components/site/FeatureGrid';
import { useEffect, useState } from 'react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_BUSINESS } from '../../cashboi/data/fallbackContent';
import Seo, { PLAY_STORE_URL } from '../../cashboi/components/Seo';
import { useContent } from '../../cashboi/content/useContent';
import { CtaBand, DownloadButton, PageHero, SectionHead, SmartLink } from '../../cashboi/components/site/ui';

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
    <main className="ws-content">
      <Seo title={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/business" />
      <PageHero tag="ক্যাশবই বিজনেস" icon={Store}
        image={hero?.heroImage || '/assets/c3.png'} imageAlt={hero?.heroImageAlt || 'দোকানের কাউন্টারে ক্যাশবইয়ের ড্যাশবোর্ড'}
        title={hero?.title || 'ব্যবসার হিসাব'} subtitle={hero?.subtitle}>
        <DownloadButton url={hero?.primaryBtnUrl && /play\.google/.test(hero.primaryBtnUrl) ? hero.primaryBtnUrl : PLAY_STORE_URL} />
        <SmartLink to={g.bookingUrl} target="_blank" className="ws-btn ws-btn--outline">{g.bookingText}</SmartLink>
      </PageHero>

      {features?.length > 0 && (
        <section className="ws-section">
          <div className="ws-container">
            <SectionHead tag={c.features.tag} title={c.features.title} lead={t(c.features.lead)} />
            <FeatureGrid features={features} />
          </div>
        </section>
      )}

      {businessTypes?.length > 0 && (
        <section className="ws-section ws-bg-slate">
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

      <CtaBand
        title={t(c.cta.title)}
        text={t(c.cta.text)}
        playUrl={PLAY_STORE_URL}
        secondary={<SmartLink to={g.bookingUrl} target="_blank" className="ws-btn ws-btn--ghost-light">{g.bookingText}</SmartLink>}
      />
    </main>
  );
}
