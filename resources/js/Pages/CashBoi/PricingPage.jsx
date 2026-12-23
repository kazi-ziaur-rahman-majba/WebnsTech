import React, { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { API_BASE_URL } from '../../cashboi/api';
import { FALLBACK_PRICING } from '../../cashboi/data/fallbackContent';
import Seo from '../../cashboi/components/Seo';
import { Building2, Check, Headphones, Languages, Layers, ShieldCheck, Sparkles, Store, Wallet, X } from 'lucide-react';
import '../../cashboi/pricing.css';
import { PageHero, SectionHead } from '../../cashboi/components/site/ui';

const API_BASE = `${API_BASE_URL}/cms/api/public/pricing`;

const ICONS = {
  FREE: Wallet, BASIC: Store, PREMIUM: Sparkles, BUSINESS: Store, ENTERPRISE: Building2, CUSTOM: Building2,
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
    <main className="ws-content pricing-page">
      <Seo
        title="প্যাকেজ ও মূল্য — হিসাব, ইনভেন্টরি ও POS সফটওয়্যারের দাম"
        description="ক্যাশবই-এর ব্যক্তিগত ও ব্যবসায়িক প্যাকেজের মূল্য তালিকা দেখুন। অ্যাকাউন্টিং, ইনভেন্টরি, POS ও মানি ম্যানেজার — ফ্রি ট্রায়াল দিয়ে শুরু করুন।"
        keywords={['ক্যাশবই দাম', 'cashboi price', 'accounting software price Bangladesh', 'POS software price', 'inventory software price']}
        path="/packages"
      />
      <PageHero icon={Layers} tag={T.eyebrow[lang]} title={T.heading[lang]} subtitle={T.sub[lang]} />
      <div className="ws-container pricing-inner">

        <div className="type-toggle">
          {[
            { key: 'PERSONAL', label: T.personal[lang] },
            { key: 'BUSINESS', label: T.business[lang] },
          ].map((option) => (
            <button
              key={option.key}
              type="button"
              onClick={() => setType(option.key)}
              aria-pressed={type === option.key}
              className="type-button"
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
                  aria-pressed={cycleCode === cycleOption.code}
                  className="cycle-button"
                >
                  {cycleOption.labelBn}
                  {getCycleDiscount(cycleOption.code) > 0 && (
                    <span className="cycle-badge">-{getCycleDiscount(cycleOption.code)}%</span>
                  )}
                </button>
              ))}
            </div>

            <div className={`card-grid ${type === 'PERSONAL' ? 'grid-two' : ''}`}>
              {priced.map((p, packageIndex) => {
                const Icon = ICONS[p.code] ?? Wallet;
                return (
                  <div
                    key={p.id}
                    className={`pricing-card ${p.featured ? 'pricing-featured' : ''} ${p.id === selectedPackageId ? 'pricing-selected' : ''}`}
                    onClick={() => setSelectedPackageId(p.id)}
                  >
                    <div className="package-body">
                      <div className="package-content">
                        <div className="package-heading-row">
                          <span className="package-icon-tile">
                            <Icon className="package-icon" size={22} strokeWidth={1.75} />
                          </span>
                          <div>
                            <h2 className="package-title">{lang === 'bn' && p.nameBn ? p.nameBn : p.name}</h2>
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
                                <span className="package-unit">{cycle?.months === 1 ? '/মাস' : `/${cycle?.labelBn}`}</span>
                              )}
                            </>
                          )}
                        </div>
                        {(p.featured || p.discountPct > 0) && (
                          <div className="pricing-badges">
                            {p.featured && <span className="package-ribbon">{T.popular[lang]}</span>}
                            {p.discountPct > 0 && (
                              <span className="package-discount">-{p.discountPct}%</span>
                            )}
                          </div>
                        )}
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
                        <a href="tel:+8801988000800" className="package-cta custom-cta">
                          <span aria-hidden="true">☎</span> 8801988000800
                        </a>
                      ) : p.total === 0 ? (
                        <a
                          href="https://play.google.com/store/apps/details?id=com.webnstech.cashboi&hl=en"
                          target="_blank"
                          rel="noreferrer"
                          className="package-cta"
                        >
                          {T.startFree[lang]}
                        </a>
                      ) : (
                        <button
                          type="button"
                          className="package-cta"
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

            <SectionHead title={T.compare[lang]} />
            <div className="comparison-card">
              <div className="comparison-scroll" role="region" tabIndex={0} aria-label={T.compare[lang]}>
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
              <div className="trust-item"><ShieldCheck size={28} /><div><strong>১০০% নিরাপদ ও নির্ভরযোগ্য</strong><small>বাণিজ্যিক ব্যবহারের জন্য তৈরি</small></div></div>
              <div className="trust-item"><Headphones size={28} /><div><strong>২৪/৭ গ্রাহক সহায়তা</strong><small>শুরু ও ব্যবহারে সহায়তা পাবেন</small></div></div>
              <div className="trust-item"><Languages size={28} /><div><strong>বাংলায় তৈরি</strong><small>সহজ ও ব্যবসাবান্ধব অভিজ্ঞতা</small></div></div>
            </div>
          </>
        )}
      </div>
    </main>
  );
}
