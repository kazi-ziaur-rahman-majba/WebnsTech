import { useEffect, useState } from 'react';
import { publicApi, withFallback } from '../../cashboi/api';
import { FALLBACK_PERSONAL } from '../../cashboi/data/fallbackContent';
import FeatureCard from '../../cashboi/components/FeatureCard';
import Faq from '../../cashboi/components/Faq';
import Seo from '../../cashboi/components/Seo';

export default function Personal() {
  const [data, setData] = useState(FALLBACK_PERSONAL);

  useEffect(() => {
    withFallback(() => publicApi.personal(), FALLBACK_PERSONAL).then(setData);
  }, []);

  const { hero, features, steps, faqs } = data;
  const stepColors = ['var(--navy)', 'var(--teal)', 'var(--gold)'];

  return (
    <div>
      <Seo
        title="ব্যক্তিগত হিসাব"
        description="আপনার দৈনন্দিন আয়-ব্যয়ের হিসাব সহজে রাখুন ক্যাশবই অ্যাপে। খরচ ট্র্যাক করুন, সঞ্চয় বাড়ান — সম্পূর্ণ বিনামূল্যে।"
        path="/personal"
      />
      {hero && (
        <div className="page-hero">
          <h1>{hero.title}</h1>
          <p>{hero.subtitle}</p>
          {hero.primaryBtnText && (
            <a href={hero.primaryBtnUrl || '#'} className="btn-white" target="_blank" rel="noopener noreferrer">
              {hero.primaryBtnText}
            </a>
          )}
        </div>
      )}

      {features?.length > 0 && (
        <div className="section">
          <div className="section-inner">
            <div className="section-tag">পার্সোনাল ফিচার</div>
            <h2>আপনার আর্থিক জীবন একটু সহজ করুন</h2>
            <p className="section-lead">মাসে কত আয় হলো, কোথায় কত গেল — এসব জানলে সঞ্চয় করা সহজ হয়।</p>
            <div className="feat-grid">
              {features.map((f) => (
                <FeatureCard key={f.id} icon={f.icon} iconColor={f.iconColor} title={f.title} description={f.description} />
              ))}
            </div>
          </div>
        </div>
      )}

      <div className="section section-alt">
        <div className="section-inner">
          <div className="two-col">
            <div>
              <div className="section-tag">কীভাবে কাজ করে</div>
              <h2>মাত্র {steps?.length || 3} ধাপে শুরু করুন</h2>
              <div style={{ display: 'flex', flexDirection: 'column', gap: 20, marginTop: 20 }}>
                {steps?.map((s, i) => (
                  <div key={s.id} style={{ display: 'flex', gap: 14, alignItems: 'flex-start' }}>
                    <div
                      style={{
                        minWidth: 36, height: 36, background: stepColors[i % stepColors.length], color: '#fff',
                        borderRadius: '50%', display: 'flex', alignItems: 'center', justifyContent: 'center', fontWeight: 700, fontSize: 14,
                      }}
                    >
                      {s.stepNumber}
                    </div>
                    <div>
                      <div style={{ fontWeight: 600, color: 'var(--navy)', marginBottom: 4 }}>{s.title}</div>
                      <div style={{ fontSize: 13, color: 'var(--muted)' }}>{s.description}</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
            <div>
              <Faq items={faqs} />
            </div>
          </div>
        </div>
      </div>

      <div className="cta-banner">
        <h2>এখনই শুরু করুন — ১০০% বিনামূল্যে</h2>
        <p>আপনার আর্থিক ভবিষ্যৎ গড়তে CashBoi আপনার পাশে।</p>
        <div className="app-badges">
          <a href={hero?.primaryBtnUrl || '#'} className="app-badge" target="_blank" rel="noopener noreferrer">
            📲 Google Play থেকে ডাউনলোড
          </a>
        </div>
      </div>
    </div>
  );
}
