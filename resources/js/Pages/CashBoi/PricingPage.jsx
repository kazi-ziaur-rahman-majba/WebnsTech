import React, { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { API_BASE_URL } from '../../cashboi/api';
import { FALLBACK_PRICING } from '../../cashboi/data/fallbackContent';
import Seo from '../../cashboi/components/Seo';

const API_BASE = `${API_BASE_URL}/cms/api/public/pricing`;

const IconBase = ({ className, size = 20, children }) => (
  <svg
    viewBox="0 0 24 24"
    width={size}
    height={size}
    fill="none"
    stroke="currentColor"
    strokeWidth="2"
    strokeLinecap="round"
    strokeLinejoin="round"
    className={className}
  >
    {children}
  </svg>
);

const Check = (props) => (
  <IconBase {...props}>
    <polyline points="20 6 9 17 4 12" />
  </IconBase>
);

const X = (props) => (
  <IconBase {...props}>
    <line x1="18" y1="6" x2="6" y2="18" />
    <line x1="6" y1="6" x2="18" y2="18" />
  </IconBase>
);

const Wallet = (props) => (
  <IconBase {...props}>
    <path d="M21 7H3v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7z" />
    <path d="M16 3H8a2 2 0 0 0-2 2v2h12V5a2 2 0 0 0-2-2z" />
    <path d="M18 12h.01" />
  </IconBase>
);

const Landmark = (props) => (
  <IconBase {...props}>
    <path d="M12 2l8 7h-3v11h-4V12H11v8H7V9H4l8-7z" />
  </IconBase>
);

const Sparkles = (props) => (
  <IconBase {...props}>
    <path d="M12 3l1.09 3.29L16 7l-2.5 1.5L12 12l-1.5-3.5L8 7l2.91-.71L12 3z" />
    <path d="M5 19l1 1 1-1 1-1-1-1-1-1-1 1-1 1 1 1z" />
    <path d="M18 16l2 2 2-2 2-2-2-2-2-2-2 2-2 2 2 2z" />
  </IconBase>
);

const ICONS = {
  FREE: Wallet,
  PREMIUM: Sparkles,
  BASIC: Landmark,
  CUSTOM: Sparkles,
};

const VALUE_BN = {
  Limited: 'সীমিত',
  Unlimited: 'আনলিমিটেড',
  Multiple: 'একাধিক',
  Single: 'একক',
  Regular: 'নিয়মিত',
  Priority: 'অগ্রাধিকার',
  Dedicated: 'নির্ধারিত',
  Custom: 'কাস্টম',
};

const T = {
  eyebrow: { en: 'CashBoi Packages', bn: 'ক্যাশবই প্যাকেজ' },
  heading: {
    en: 'Choose the plan that fits how you manage money',
    bn: 'আপনার প্রয়োজন এবং বাজেট অনুযায়ী প্যাকেজ নির্বাচন করুন।',
  },
  sub: {
    en: 'Switch between account type and billing cycle to see live pricing.',
    bn: 'অ্যাকাউন্টের ধরন ও বিলিং সাইকেল পরিবর্তন করে সরাসরি মূল্য দেখুন।',
  },
  personal: { en: 'Personal', bn: 'ব্যক্তিগত' },
  business: { en: 'Business', bn: 'ব্যবসা' },
  compare: { en: 'Compare features', bn: 'ফিচার তুলনা করুন' },
  feature: { en: 'Feature', bn: 'ফিচার' },
  billed: { en: 'billed', bn: 'বিল হবে' },
  every: { en: 'every', bn: 'প্রতি' },
  months: { en: 'months', bn: 'মাস' },
  contact: { en: 'Contact us', bn: 'যোগাযোগ করুন' },
  talkToSales: { en: 'Talk to sales', bn: 'বিক্রয় দলের সাথে কথা বলুন' },
  startFree: { en: 'Start free', bn: 'ফ্রি শুরু করুন' },
  subscribe: { en: 'Subscribe', bn: 'সাবস্ক্রাইব করুন' },
  popular: { en: 'MOST POPULAR', bn: 'সবচেয়ে জনপ্রিয়' },
  footer: {
    en: '',
    bn: '',
  },
  loadError: { en: "Couldn't load pricing. Retry", bn: 'মূল্য লোড করা যায়নি। আবার চেষ্টা করুন' },
};

const BENGALI_DIGITS = '০১২৩৪৫৬৭৮৯';

function toBengaliNumber(value) {
  return String(value).replace(/\d/g, (digit) => BENGALI_DIGITS[digit]);
}

function money(n, lang) {
  if (n === null || n === undefined) return T.contact[lang];
  if (n === 0) return lang === 'bn' ? 'ফ্রি' : 'Free';
  const formatted = Math.round(n).toLocaleString('en-IN');
  return '\u09F3' + (lang === 'bn' ? toBengaliNumber(formatted) : formatted);
}

function moneyDecimal(n, lang, decimals = 2) {
  if (n === null || n === undefined) return T.contact[lang];
  if (n === 0) return lang === 'bn' ? 'ফ্রি' : 'Free';
  const formatted = n.toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  return '\u09F3' + (lang === 'bn' ? toBengaliNumber(formatted) : formatted);
}

function formatDate(date) {
  const d = new Date(date);
  const dd = String(d.getDate()).padStart(2, '0');
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const yy = d.getFullYear();
  return `${dd}-${mm}-${yy}`;
}

function Cell({ value, lang }) {
  if (value === 'Y') return <Check className="icon-icon icon-yes" size={18} strokeWidth={2.5} />;
  if (value === 'N') return <X className="icon-icon icon-no" size={18} strokeWidth={2.5} />;
  const display = lang === 'bn' && VALUE_BN[value] ? VALUE_BN[value] : value;
  return <span className="comparison-text">{display}</span>;
}

export default function PricingPage() {
  const [type, setType] = useState('BUSINESS');
  const [cycleCode, setCycleCode] = useState('');
  const [selectedPackageId, setSelectedPackageId] = useState(null);
  const lang = 'bn';
  const [pricingCache, setPricingCache] = useState(FALLBACK_PRICING);

  useEffect(() => {
    let cancelled = false;

    const planTypes = ['PERSONAL', 'BUSINESS'];
    Promise.all(
      planTypes.map((planType) =>
        fetch(`${API_BASE}?type=${planType}`)
          .then((res) => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
          })
          .then((json) => [planType, json])
          .catch(() => [planType, FALLBACK_PRICING[planType]])
      )
    )
      .then((results) => {
        if (cancelled) return;
        const cache = results.reduce(
          (memo, [planType, json]) => ({ ...memo, [planType]: json }),
          {}
        );
        setPricingCache(cache);
      });

    return () => {
      cancelled = true;
    };
  }, []);

  const data = pricingCache[type];
  const cycles = data?.cycles ?? [];
  const packages = data?.packages ?? [];
  const featureGroups = data?.featureGroups ?? [];
  const cycle = cycles.find((c) => c.code === cycleCode) ?? cycles[0];

  useEffect(() => {
    if (!data) return;

    const findDefaultCycle = () => {
      const sixMonth = cycles.find((c) => c.months === 6 || String(c.code).includes('6'));
      return sixMonth?.code ?? cycles[0]?.code ?? '';
    };

    if (!cycleCode || !cycles.some((c) => c.code === cycleCode)) {
      setCycleCode(findDefaultCycle());
    }

    if (!selectedPackageId || !packages.some((p) => p.id === selectedPackageId)) {
      const featured = packages.find((p) => p.featured);
      setSelectedPackageId(featured?.id ?? packages[0]?.id ?? null);
    }
  }, [data]);

  const navigate = (url) => router.visit(url);

  const priced = packages.map((p) => {
    const months = cycle?.months ?? 1;
    const prices = p.prices || [];
    const priceEntry = prices.find((pr) => pr.cycleCode === (cycle?.code) || pr.billingCycle === (cycle?.code));

    if (p.customPricing) {
      return { ...p, total: null, perMonth: null };
    }

    if (priceEntry && priceEntry.finalPrice != null) {
      const total = Number(priceEntry.finalPrice);
      const originalTotal = Number(priceEntry.baseMonthlyPrice != null ? priceEntry.baseMonthlyPrice : (p.monthlyPrice != null ? p.monthlyPrice * months : 0));
      const perMonth = months > 0 ? total / months : total;
      const originalPerMonth = months > 0 ? originalTotal / months : originalTotal;
      const savePerMonth = originalPerMonth > perMonth ? originalPerMonth - perMonth : 0;
      const totalSave = originalTotal > total ? originalTotal - total : 0;
      return { ...p, total, perMonth, originalTotal, originalPerMonth, savePerMonth, totalSave, discountPct: Number(priceEntry.discountPct || 0) };
    }

    if (p.monthlyPrice != null) {
      const total = p.monthlyPrice * months;
      return { ...p, total, perMonth: p.monthlyPrice, originalTotal: total, originalPerMonth: p.monthlyPrice, savePerMonth: 0, totalSave: 0, discountPct: 0 };
    }

    return { ...p, total: null, perMonth: null, discountPct: 0 };
  });

  const cardFeatures = (packageIndex) => featureGroups
    .flatMap((group) => group.items || [])
    .filter((item) => item.values?.[packageIndex] === 'Y')
    .slice(0, 5);

  const getCycleDiscount = (cycleCode) => Math.max(0, ...packages.flatMap((p) =>
    (p.prices || [])
      .filter((price) => price.cycleCode === cycleCode)
      .map((price) => Number(price.discountPct || 0))
  ));

  return (
    <div className="pricing-page" lang="bn">
      <Seo
        title="প্যাকেজ ও মূল্য — হিসাব, ইনভেন্টরি ও POS সফটওয়্যারের দাম"
        description="ক্যাশবই-এর ব্যক্তিগত ও ব্যবসায়িক প্যাকেজের মূল্য তালিকা দেখুন। অ্যাকাউন্টিং, ইনভেন্টরি, POS ও মানি ম্যানেজার — ফ্রি ট্রায়াল দিয়ে শুরু করুন।"
        keywords={['ক্যাশবই দাম', 'cashboi price', 'accounting software price Bangladesh', 'POS software price', 'inventory software price']}
        path="/packages"
      />
      <div className="pricing-inner">
        <div className="pricing-hero">
          <p className="pricing-eyebrow">{T.eyebrow[lang]}</p>
          <h1 className="pricing-heading">{T.heading[lang]}</h1>
          <p className="pricing-sub">{T.sub[lang]}</p>
        </div>

        <div className="type-toggle">
          {[
            { key: 'PERSONAL', label: T.personal[lang] },
            { key: 'BUSINESS', label: T.business[lang] },
          ].map((option) => (
            <button
              key={option.key}
              type="button"
              onClick={() => setType(option.key)}
              className={`type-button ${type === option.key ? 'type-active' : ''}`}
            >
              {option.label}
            </button>
          ))}
        </div>

        {data && (
          <>
            <div className="cycle-row">
              {cycles.map((cycleOption) => (
                <button
                  key={cycleOption.code}
                  type="button"
                  onClick={() => setCycleCode(cycleOption.code)}
                  className={`cycle-button ${cycleCode === cycleOption.code ? 'cycle-active' : ''}`}
                >
                  {cycleOption.labelBn}
                  {getCycleDiscount(cycleOption.code) > 0 && (
                    <span className="cycle-badge">-{getCycleDiscount(cycleOption.code)}%</span>
                  )}
                </button>
              ))}
            </div>

            <div className={`card-grid ${type === 'PERSONAL' ? 'grid-two' : 'grid-four'}`}>
              {priced.map((p, packageIndex) => {
                const Icon = ICONS[p.code] ?? Wallet;
                return (
                  <div
                    key={p.id}
                    className={`pricing-card ${p.featured ? 'pricing-featured' : ''} ${p.id === selectedPackageId ? 'pricing-selected' : ''}`}
                    onClick={() => setSelectedPackageId(p.id)}
                  >
                    {p.featured && (
                      <div className="package-ribbon">
                        <span>{T.popular[lang]}</span>
                      </div>
                    )}
                    {p.discountPct > 0 && (
                      <div className={`discount-top-right ${p.discountPct >= 50 ? 'red' : 'yellow'}`}>
                        -{p.discountPct}%
                      </div>
                    )}
                    <div className="card-body">
                      <div className="package-content">
                        <div className="package-heading-row">
                          <span className={`package-icon-tile package-icon-${p.code.toLowerCase()}`}>
                            <Icon className="package-icon" size={22} strokeWidth={1.75} />
                          </span>
                          <div>
                            <h3 className="package-title">{lang === 'bn' && p.nameBn ? p.nameBn : p.name}</h3>
                            <p className="package-tagline">
                              {lang === 'bn' && p.taglineBn ? p.taglineBn : p.tagline || (p.code === 'FREE' ? 'শুরু করুন একদম বিনামূল্যে' : p.code === 'CUSTOM' ? 'বড় বা বিশেষ প্রয়োজনের জন্য' : type === 'BUSINESS' ? 'ছোট ব্যবসার জন্য দারুণ' : '')}
                            </p>
                          </div>
                        </div>
                        <div className="package-price-row">
                          {p.total === null ? (
                            <span className="package-price">{T.contact[lang]}</span>
                          ) : (
                            <>
                              {p.discountPct > 0 && p.originalTotal != null && p.originalTotal > p.total && (
                                <span className="package-original">{money(p.originalTotal, lang)}</span>
                              )}
                              <span className="package-price">{money(p.total, lang)}</span>
                              {p.total !== null && p.total > 0 && (
                                <>
                                  <span className="package-unit">{cycle?.months === 1 ? '/মাস' : `/${cycle?.labelBn}`}</span>
                                  {/* discount shown top-right; no inline badge */}
                                </>
                              )}
                            </>
                          )}
                        </div>
                        <ul className="package-features">
                          {cardFeatures(packageIndex).map((feature) => (
                            <li key={feature.feature}>
                              <Check size={14} strokeWidth={2.5} />
                              <span>{lang === 'bn' && feature.featureBn ? feature.featureBn : feature.feature}</span>
                            </li>
                          ))}
                        </ul>
                        {p.total !== null && p.total > 0 && cycle?.months && (
                          <div className="package-footer-cost">
                            <div className="cost-row">
                              <span className="cost-label">{lang === 'bn' ? 'মাসিক' : 'Monthly'}:</span>
                              <span className="cost-value">{money(p.perMonth, lang)}</span>
                            </div>
                            <div className="cost-row">
                              <span className="cost-label">{lang === 'bn' ? 'দৈনিক' : 'Daily'}:</span>
                              <span className="cost-value">{moneyDecimal(p.perMonth / 30, lang, 2)}</span>
                            </div>
                          </div>
                        )}
                      </div>
                      {p.total === null ? (
                        <a href="tel:+8801988000800" className={`package-cta custom-cta ${p.featured ? 'cta-featured' : ''}`}>
                          <span aria-hidden="true">☎</span> 8801988000800
                        </a>
                      ) : p.total === 0 ? (
                        <a
                          href="https://play.google.com/store/apps/details?id=com.webnstech.cashboi&hl=en"
                          target="_blank"
                          rel="noreferrer"
                          className={`package-cta ${p.featured ? 'cta-featured' : ''}`}
                        >
                          {T.startFree[lang]}
                        </a>
                      ) : (
                        <button
                          type="button"
                          className={`package-cta ${p.featured ? 'cta-featured' : ''}`}
                          onClick={() => {
                            const startDate = new Date();
                            const endDate = new Date(startDate);
                            endDate.setMonth(endDate.getMonth() + (cycle?.months ?? 1));

                            navigate('/subscribe', {
                              state: {
                                packageId: p.id,
                                packageName: lang === 'bn' && p.nameBn ? p.nameBn : p.name,
                                packageType: type,
                                packageTypeLabel: type === 'BUSINESS' ? T.business[lang] : T.personal[lang],
                                packageAmount: p.total,
                                packageAmountLabel: money(p.total, lang),
                                packageDurationMonths: cycle?.months ?? 1,
                                packageCycleLabel: cycle?.labelBn || cycle?.label || `${cycle?.months} মাস`,
                                packageStartDate: formatDate(startDate),
                                packageEndDate: formatDate(endDate),
                              },
                            });
                          }}
                        >
                          {T.subscribe[lang]}
                        </button>
                      )}
                    </div>
                  </div>
                );
              })}
            </div>

            <div className="comparison-card">
              <div className="comparison-header">
                <h2>{T.compare[lang]}</h2>
              </div>
              <div className="comparison-scroll">
                <table className="comparison-table">
                  <thead>
                    <tr>
                      <th>{T.feature[lang]}</th>
                      {packages.map((pkg) => (
                        <th key={pkg.id}>{lang === 'bn' && pkg.nameBn ? pkg.nameBn : pkg.name}</th>
                      ))}
                    </tr>
                  </thead>
                  <tbody>
                    {featureGroups.map((group) => (
                      <React.Fragment key={group.category}>
                        <tr className="group-row">
                          <td colSpan={packages.length + 1} className="group-title">
                            {lang === 'bn' && group.categoryBn ? group.categoryBn : group.category}
                          </td>
                        </tr>
                        {group.items.map((row) => (
                          <tr key={row.feature} className="feature-row">
                            <td className="feature-label">{lang === 'bn' && row.featureBn ? row.featureBn : row.feature}</td>
                            {row.values.map((v, i) => (
                              <td key={i} className="feature-value">
                                <Cell value={v} lang={lang} />
                              </td>
                            ))}
                          </tr>
                        ))}
                      </React.Fragment>
                    ))}
                  </tbody>
                  <tfoot>
                    <tr className="comparison-cta-row">
                      <td />
                      {priced.map((pkg) => (
                        <td key={`cta-${pkg.id}`} className="comparison-cta-cell">
                          {pkg.total === null ? (
                            <a href="tel:+8801988000800" className="package-cta custom-cta comparison-cta">
                              <span aria-hidden="true">☎</span> 8801988000800
                            </a>
                          ) : pkg.total === 0 ? (
                            <a
                              href="https://play.google.com/store/apps/details?id=com.webnstech.cashboi&hl=en"
                              target="_blank"
                              rel="noreferrer"
                              className="package-cta comparison-cta"
                            >
                              {T.startFree[lang]}
                            </a>
                          ) : (
                            <button
                              type="button"
                              className="package-cta comparison-cta"
                              onClick={() => {
                                const startDate = new Date();
                                const endDate = new Date(startDate);
                                endDate.setMonth(endDate.getMonth() + (cycle?.months ?? 1));

                                navigate('/subscribe', {
                                  state: {
                                    packageId: pkg.id,
                                    packageName: lang === 'bn' && pkg.nameBn ? pkg.nameBn : pkg.name,
                                    packageType: type,
                                    packageTypeLabel: type === 'BUSINESS' ? T.business[lang] : T.personal[lang],
                                    packageCycleCode: cycle?.code || '',
                                    packageAmount: pkg.total,
                                    packageAmountLabel: money(pkg.total, lang),
                                    packageDurationMonths: cycle?.months ?? 1,
                                    packageCycleLabel: cycle?.labelBn || cycle?.label || `${cycle?.months} মাস`,
                                    packageStartDate: formatDate(startDate),
                                    packageEndDate: formatDate(endDate),
                                  },
                                });
                              }}
                            >
                              {T.subscribe[lang]}
                            </button>
                          )}
                        </td>
                      ))}
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>

            <div className="pricing-trust-strip">
              <div className="trust-item"><span className="trust-icon">✓</span><div><strong>১০০% নিরাপদ ও নির্ভরযোগ্য</strong><small>বাণিজ্যিক ব্যবহারের জন্য তৈরি</small></div></div>
              <div className="trust-item"><span className="trust-icon">◌</span><div><strong>২৪/৭ গ্রাহক সহায়তা</strong><small>শুরু ও ব্যবহারে সহায়তা পাবেন</small></div></div>
              <div className="trust-item"><span className="trust-icon">◎</span><div><strong>বাংলায় তৈরি</strong><small>সহজ ও ব্যবসাবান্ধব অভিজ্ঞতা</small></div></div>
            </div>
          </>
        )}

        <p className="pricing-footer">{T.footer[lang]}</p>
      </div>

      <style>{`
        .pricing-page { min-height: 100vh; background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.12), transparent 28%), radial-gradient(circle at bottom right, rgba(16, 185, 129, 0.09), transparent 22%), var(--bg); padding: 20px 12px 32px; }
        .pricing-inner { max-width: 1180px; margin: 0 auto; }
        .pricing-hero { position: relative; text-align: center; margin-bottom: 22px; padding: 28px 20px 24px; border-radius: 28px; background: linear-gradient(135deg, rgba(15, 66, 111, 0.96), rgba(20, 83, 131, 0.92)); box-shadow: 0 22px 48px rgba(15, 66, 111, 0.14); overflow: hidden; }
        .pricing-hero::before { content: ''; position: absolute; top: -18px; left: -18px; width: 140px; height: 140px; border-radius: 50%; background: rgba(147, 197, 253, 0.18); filter: blur(24px); }
        .pricing-hero::after { content: ''; position: absolute; bottom: -18px; right: -18px; width: 120px; height: 120px; border-radius: 50%; background: rgba(34, 197, 94, 0.12); filter: blur(26px); }
        .pricing-eyebrow { position: relative; z-index: 1; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; padding: 8px 16px; border-radius: 999px; background: rgba(255, 255, 255, 0.12); color: #bef264; font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; }
        .pricing-heading { position: relative; z-index: 1; margin: 0 auto 14px; max-width: 760px; font-size: clamp(1.85rem, 3vw, 3.2rem); line-height: 1.03; color: #ffffff; }
        .pricing-sub { position: relative; z-index: 1; margin: 0 auto; max-width: 680px; color: rgba(255, 255, 255, 0.8); font-size: 0.95rem; line-height: 1.6; }
        .type-toggle { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 18px; }
        .type-button { min-width: 130px; border: 1px solid rgba(15, 23, 42, 0.12); background: #ffffff; color: #0f2937; border-radius: 999px; padding: 8px 16px; font-weight: 700; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .type-button:hover { transform: translateY(-1px); }
        .type-active { background: var(--navy); color: #ffffff; border-color: transparent; box-shadow: 0 16px 35px rgba(15, 23, 42, 0.14); }
        .status-panel { display: flex; align-items: center; justify-content: center; gap: 10px; background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.08); border-radius: 24px; padding: 14px 18px; color: #334155; box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06); margin-bottom: 24px; }
        .status-error { flex-direction: column; text-align: center; }
        .retry-button { border: none; border-radius: 999px; padding: 10px 20px; background: #eff6ff; color: #0f2937; font-weight: 700; cursor: pointer; }
        .cycle-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 22px; }
        .cycle-button { border: 1px solid rgba(15, 23, 42, 0.08); background: #ffffff; padding: 10px 16px; border-radius: 999px; color: #0f2937; font-weight: 700; transition: transform .2s ease, box-shadow .2s ease; }
        .cycle-button:hover { transform: translateY(-1px); }
        .cycle-active { background: var(--navy); color: #ffffff; border-color: transparent; box-shadow: 0 16px 35px rgba(15, 23, 42, 0.14); }
        .cycle-badge { margin-left: 4px; padding: 2px 6px; border-radius: 999px; font-size: 10px; background: #fef3c7; color: #92400e; font-weight: 700; }
        .card-grid { display: grid; gap: 14px; margin-bottom: 22px; }
        .grid-two { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-four { grid-template-columns: repeat(1, minmax(0, 1fr)); }
        @media (min-width: 900px) { .grid-four { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .pricing-card { position: relative; background: rgba(255, 255, 255, 0.94); border: 1px solid rgba(15, 23, 42, 0.1); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; min-height: 340px; transition: transform .25s ease, box-shadow .25s ease; }
        .pricing-card:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(15, 23, 42, 0.10); }
        .card-body { flex: 1; padding: 18px 16px 16px; display: flex; flex-direction: column; gap: 10px; }
        .package-content { flex: 1; display: flex; flex-direction: column; gap: 10px; }
        .package-heading-row { display: flex; align-items: flex-start; gap: 10px; }
        .package-icon-tile { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 10px; color: #fff; box-shadow: 0 7px 14px rgba(15, 23, 42, 0.12); }
        .package-icon-free { background: #3b82f6; }
        .package-icon-basic { background: #16a36b; }
        .package-icon-premium { background: #6d43d8; }
        .package-icon-custom { background: #f59e0b; }
        .package-icon { color: currentColor; margin-bottom: 0; }
        .package-title { margin: 0; font-size: 1.15rem; font-weight: 700; color: #0f2937; }
        .package-tagline { margin: 4px 0 0; color: #475569; font-size: .9rem; line-height: 1.35; }
        .package-ribbon { position: absolute; top: 0; right: 0; width: 130px; height: 130px; overflow: hidden; pointer-events: none; z-index: 2; }
        .package-ribbon span { position: absolute; top: 26px; right: -40px; width: 190px; padding: 8px 0; background: #0f3f93; color: #fff; font-size: 0.68rem; font-weight: 700; text-align: center; text-transform: uppercase; transform: rotate(45deg); transform-origin: center; box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18); letter-spacing: 0.02em; white-space: nowrap; }
        .pricing-selected { border-color: rgba(30, 136, 229, 0.45); box-shadow: 0 18px 44px rgba(14, 165, 233, 0.12); }
        .pricing-selected .card-top { background: linear-gradient(90deg, #0ea5e9 0%, #38bdf8 50%, #7dd3fc 100%); }
        .pricing-selected .package-cta { background: #16466d; }
        .package-price-row { display: flex; align-items: baseline; gap: 8px; flex-wrap: nowrap; white-space: nowrap; }
        .package-price { font-size: 1.7rem; font-weight: 700; color: #16a34a; }
        .package-unit { font-size: 0.86rem; color: #64748b; margin-bottom: 0; }
        .package-meta-row { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 4px; }
        .package-per-month { color: #334155; font-size: 0.92rem; font-weight: 700; }
        .package-save-month { color: #15803d; font-size: 0.85rem; font-weight: 700; }
        .package-save-total { margin-top: 2px; color: #15803d; font-size: 0.88rem; font-weight: 700; }
        .package-features { display: grid; gap: 7px; list-style: none; padding: 0; margin: 5px 0 0; color: #475569; font-size: .78rem; }
        .package-features li { display: flex; align-items: flex-start; gap: 6px; line-height: 1.3; }
        .package-features svg { flex: 0 0 auto; color: #16a36b; margin-top: 1px; }
        .package-footer-cost { display: flex; flex-direction: column; gap: 6px; padding-top: 12px; margin-top: 12px; border-top: 1px solid #e2e8f0; font-size: 0.85rem; }
        .cost-row { display: flex; justify-content: space-between; align-items: center; }
        .cost-label { color: #64748b; font-weight: 500; }
        .cost-value { color: #16a34a; font-weight: 700; }
        .package-original { color: #dc2626; font-size: 1.15rem; margin-right: 10px; text-decoration: line-through; }
        .discount-badge { margin-left: 8px; padding: 4px 8px; border-radius: 999px; font-size: 0.72rem; font-weight: 800; display: inline-block; }
        .discount-badge.yellow { background: #f59e0b; color: #0f172a; }
        .discount-badge.green { background: #16a34a; color: #ffffff; }
        .discount-top-right { position: absolute; top: 8px; right: 8px; left: auto; padding: 6px 8px; border-radius: 999px; font-size: 0.78rem; font-weight: 800; z-index: 4; box-shadow: 0 8px 18px rgba(15,23,42,0.12); }
        .discount-top-right.yellow { background: #f59e0b; color: #0f172a; }
        .discount-top-right.red { background: #dc2626; color: #ffffff; }
        @media (max-width: 640px) { .package-price-row { flex-wrap: wrap; } .discount-top-right { position: static; display: inline-block; margin-left: 6px; box-shadow: none; } }
        .package-billed { margin: 0; color: #64748b; font-size: .85rem; line-height: 1.3; min-height: 16px; }
        .package-cta { margin-top: auto; border: none; border-radius: 14px; padding: 8px 12px; font-weight: 700; background: var(--navy); color: #fff; transition: transform .2s ease, box-shadow .2s ease; align-self: stretch; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; }
        .custom-cta { background: #f59e0b; color: #fff; }
        .package-cta:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14); }
        .pricing-footer { margin-top: 18px; text-align: center; color: #64748b; font-size: .9rem; }
        .comparison-card { background: rgba(255, 255, 255, 0.96); border: 1px solid rgba(15, 23, 42, 0.1); border-radius: 32px; overflow: hidden; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12); }
        .comparison-header { padding: 22px 24px; border-bottom: 1px solid rgba(15, 23, 42, 0.08); }
        .comparison-header h2 { margin: 0; font-size: 1.15rem; font-weight: 700; color: #0f2937; }
        .comparison-scroll { overflow-x: auto; }
        .comparison-table { width: 100%; border-collapse: collapse; min-width: 760px; }
        .comparison-table th, .comparison-table td { padding: 10px 10px; text-align: center; border-bottom: 1px solid rgba(15, 23, 42, 0.06); line-height: 1.35; }
        .comparison-table th { background: #0f2937; color: #fff; font-size: .78rem; letter-spacing: .12em; text-transform: uppercase; }
        .comparison-cta-row td { border-bottom: none; padding: 14px 10px 16px; }
        .comparison-cta { width: 100%; justify-content: center; }
        .comparison-cta-cell { padding: 8px 10px 12px; }
        .comparison-table th:first-child,
        .comparison-table td:first-child { text-align: left; }
        .group-row td { background: rgba(248, 250, 252, 0.92); text-align: left; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #0f2937; padding: 8px 10px; }
        .feature-row td { color: #334155; }
        .feature-label { text-align: left; font-weight: 600; }
        .comparison-text { color: #334155; font-size: .95rem; }
        .icon-icon { display: inline-flex; color: #0f766e; }
        .icon-no { color: #dc2626; }
        .pricing-footer { margin-top: 24px; text-align: center; color: #64748b; font-size: .95rem; }
        .pricing-trust-strip { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 18px; padding: 20px 26px; background: rgba(255, 255, 255, .94); border: 1px solid rgba(15, 23, 42, .1); border-radius: 18px; box-shadow: 0 12px 28px rgba(15, 23, 42, .06); }
        .trust-item { display: flex; align-items: center; gap: 12px; color: #0f2937; }
        .trust-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 2px solid #16a36b; border-radius: 50%; color: #16a36b; font-size: 20px; font-weight: 800; }
        .trust-item strong, .trust-item small { display: block; }
        .trust-item strong { font-size: .84rem; }
        .trust-item small { margin-top: 3px; color: #64748b; font-size: .72rem; }
        @media (max-width: 640px) { .pricing-page { padding: 24px 12px 32px; } .grid-two, .grid-four { grid-template-columns: 1fr; } .package-title { font-size: 1.2rem; } .comparison-table th, .comparison-table td { padding: 12px 12px; } .pricing-trust-strip { grid-template-columns: 1fr; padding: 18px; gap: 14px; } }
      `}</style>
    </div>
  );
}
