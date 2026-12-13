import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { publicApi, withFallback } from '../api';
import { FALLBACK_BUSINESS } from '../data/fallbackContent';
import FeatureCard from '../components/FeatureCard';
import Seo from '../components/Seo';

export default function Business() {
  const [data, setData] = useState(FALLBACK_BUSINESS);

  useEffect(() => {
    withFallback(() => publicApi.business(), FALLBACK_BUSINESS).then(setData);
  }, []);

  const { hero, features, businessTypes } = data;

  return (
    <div>
      <Seo
        title="ব্যবসার হিসাব"
        description="আপনার ব্যবসার বাকি, স্টক, বিক্রি ও কর্মচারীর সম্পূর্ণ হিসাব রাখুন ক্যাশবই দিয়ে। একাধিক শাখা, ইন্টারনেট ছাড়াই ব্যবহার করুন।"
        path="/business"
      />
      {hero && (
        <div className="page-hero" style={{ background: 'linear-gradient(135deg,var(--navy) 0%,#0a4a5a 100%)' }}>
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
            <div className="section-tag">বিজনেস ফিচার</div>
            <h2>ব্যবসার সব কিছু এক অ্যাপেই</h2>
            <p className="section-lead">ছোট দোকান থেকে মাঝারি ব্যবসা — CashBoi Business সবার জন্য।</p>
            <div className="feat-grid">
              {features.map((f) => (
                <FeatureCard key={f.id} icon={f.icon} iconColor={f.iconColor} title={f.title} description={f.description} />
              ))}
            </div>
          </div>
        </div>
      )}

      {businessTypes?.length > 0 && (
        <div className="section section-alt">
          <div className="section-inner">
            <div className="section-tag">কারা ব্যবহার করছেন</div>
            <h2>সব ধরনের ব্যবসায় CashBoi</h2>
            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit,minmax(130px,1fr))', gap: 12, marginTop: 24 }}>
              {businessTypes.map((b) => (
                <div key={b.id} style={{ background: 'var(--white)', border: '1px solid var(--border)', borderRadius: 10, padding: 16, textAlign: 'center' }}>
                  <div style={{ fontSize: 24, marginBottom: 6 }}>{b.icon}</div>
                  <div style={{ fontSize: 12, fontWeight: 600, color: 'var(--navy)' }}>{b.labelBn}</div>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      <div className="cta-banner">
        <h2>আপনার ব্যবসা ডিজিটাল করুন আজই</h2>
        <p>CashBoi Business-এর সাথে আপনার ব্যবসার হিসাব নিখুঁতভাবে রাখুন।</p>
        <div className="app-badges">
          <Link to={hero?.primaryBtnUrl || '#'} className="app-badge" target="_blank" rel="noopener noreferrer">
            📲 Google Play থেকে ডাউনলোড
          </Link>
        </div>
      </div>
    </div>
  );
}
