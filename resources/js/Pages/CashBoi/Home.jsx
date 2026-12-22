import { useEffect, useRef, useState } from 'react';
import {
  ArrowRight, Check, ChevronDown, ChevronLeft, ChevronRight, Info, Rocket,
} from 'lucide-react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_HOME } from '../../cashboi/data/fallbackContent';
import Seo, { JsonLd, PLAY_STORE_URL } from '../../cashboi/components/Seo';
import { toBn, useContent } from '../../cashboi/content/useContent';
import { Icon } from '../../cashboi/content/icons';
import AccountsOverview from '../../cashboi/components/site/AccountsOverview';
import { BusinessAudience, BusinessReports } from '../../cashboi/components/site/BusinessReports';
import { SectionHead, SmartLink, CtaBand, PlayStoreIcon } from '../../cashboi/components/site/ui';

const HERO_SLIDE_MS = 5500;
const ICON_TINT = ['', 'ws-icon--green', 'ws-icon--gold'];
const PROBLEM_ICONS = { '💸': 'Wallet', '🧮': 'Calculator', '📦': 'Package', '📈': 'BarChart3' };

/** Only <br>, <em> and <strong> from the admin-entered slide title are rendered as HTML. */
function safeTitle(raw) {
  return String(raw || '')
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/&lt;br\s*\/?&gt;/gi, '<br />')
    .replace(/&lt;(\/?)(em|strong)&gt;/gi, '<$1$2>');
}

export default function Home({ sections = {} }) {
  const [data, setData] = useState(() => cachedOr('/cms/api/public/home', FALLBACK_HOME));
  const [slide, setSlide] = useState(0);
  const pausedRef = useRef(false);
  const c = useContent('home');
  const { t } = c;
  const g = c.global.general;

  useEffect(() => {
    withFallback(() => publicApi.home(), FALLBACK_HOME).then(setData);
  }, []);

  const sec = (key) => sections?.[key]?.content || {};
  const isSecActive = (key) => sections?.[key]?.is_active !== false;

  // Real business packages for the pricing cards; falls back to the editable plans if unavailable.
  const [packages, setPackages] = useState(() => cachedOr('/cms/api/public/pricing?type=BUSINESS', null)?.packages || []);
  useEffect(() => {
    publicApi.pricing('BUSINESS').then((d) => setPackages(Array.isArray(d?.packages) ? d.packages : [])).catch(() => {});
  }, []);

  const heroDyn = sec('hero');
  const hero = { ...(data?.hero || {}), ...heroDyn };
  const slides = (heroDyn.slides?.length ? heroDyn.slides : (data?.heroSlides?.length ? data.heroSlides : FALLBACK_HOME.heroSlides)) || [];
  const count = slides.length || 1;

  useEffect(() => {
    if (count < 2) return undefined;
    const id = setInterval(() => { if (!pausedRef.current) setSlide((s) => (s + 1) % count); }, HERO_SLIDE_MS);
    return () => clearInterval(id);
  }, [count]);

  const safeSlide = slide < count ? slide : 0;
  const active = slides[safeSlide] || { title: hero.title, subtitle: hero.subtitle };
  const stats = heroDyn.stats?.length ? heroDyn.stats : (data?.stats?.length ? data.stats : FALLBACK_HOME.stats);
  const heroNotes = heroDyn.notes?.length ? heroDyn.notes : (c.hero.note || []);

  const testimonialsDyn = sec('testimonials');
  const testimonials = testimonialsDyn.items?.length ? testimonialsDyn.items : (data?.testimonials?.length ? data.testimonials : FALLBACK_HOME.testimonials);
  const featuresDyn = sec('features');
  const features = featuresDyn.items?.length ? featuresDyn.items : (data?.features?.length ? data.features : []);
  const personalFallback = data?.homePersonalSection?.published ? data.homePersonalSection : null;
  const personal = isSecActive('personal')
    ? { ...(personalFallback || {}), ...sec('personal') }
    : null;

  const aboutSec = { ...c.about, ...sec('about') };
  const problemSec = { ...c.problem, ...sec('problem') };
  const featuresSec = { ...c.features, ...featuresDyn };
  const offlineSec = { ...c.offline, ...sec('offline') };
  const controlSec = { ...c.control, ...sec('control') };
  const waysSec = { ...c.ways, ...sec('ways') };
  const setupSec = { ...c.setup, ...sec('setup') };
  const audienceSec = { ...c.audience, ...sec('audience') };
  const knowSec = { ...c.know, ...sec('know') };
  const whySec = { ...c.why, ...sec('why') };
  const trustSec = { ...c.trust, ...sec('trust') };
  const testimonialsSec = { ...c.testimonials, ...testimonialsDyn };
  const pricingSec = { ...c.pricing, ...sec('pricing') };
  const faqSec = { ...c.faq, ...sec('faq') };
  const ctaSec = { ...c.cta, ...sec('cta') };
  const seoSec = { ...c.seo, ...sec('seo') };

  const playUrl = PLAY_STORE_URL;
  const startUrl = hero.primaryBtnUrl || playUrl;
  const startsInPlayStore = /^https?:\/\/play\.google\.com\//i.test(startUrl);
  const startText = hero.primaryBtnText || (startsInPlayStore ? 'Google Play থেকে ডাউনলোড করুন' : g.startText);
  const secondUrl = hero.secondaryBtnUrl || g.bookingUrl;
  const secondText = (hero.secondaryBtnText || g.bookingText).replace(/\s*→\s*$/, '');

  const paid = packages.filter((p) => p.code !== 'FREE' && p.packageStatus !== 'INACTIVE');
  const anyFeatured = paid.some((p) => p.featured);
  const topPriced = paid.filter((p) => !p.customPricing).sort((x, y) => (y.monthlyPrice || 0) - (x.monthlyPrice || 0))[0];
  const plans = paid.length ? paid.map((p) => {
    const m = (p.prices || []).find((x) => x.cycleCode === 'MONTHLY');
    const featured = anyFeatured ? p.featured : p === topPriced;
    return {
      name: p.nameBn || p.name,
      badge: featured ? (anyFeatured ? 'জনপ্রিয়' : 'সব সুবিধা') : '',
      price: p.customPricing || !m ? 'কথা বলে ঠিক করুন' : `৳ ${toBn(Number(m.finalPrice).toLocaleString('en-IN'))}`,
      was: !p.customPricing && m && m.discountPct > 0 && m.baseMonthlyPrice > m.finalPrice ? `৳ ${toBn(m.baseMonthlyPrice)}` : '',
      period: p.customPricing || !m ? '' : '/মাস',
      note: p.tagline || (p.customPricing ? 'বড় প্রতিষ্ঠান ও ডিস্ট্রিবিউটরের জন্য' : ''),
      btnText: p.customPricing ? 'যোগাযোগ করুন' : 'বিস্তারিত দেখুন',
      btnUrl: p.customPricing ? '/contact' : '/packages',
    };
  }) : (pricingSec.plans || []);

  const faqLd = {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: (faqSec.items || []).filter((f) => f.q && f.a).map((f) => ({ '@type': 'Question', name: t(f.q), acceptedAnswer: { '@type': 'Answer', text: t(f.a) } })),
  };

  const aboutPanelItems = aboutSec.panelItems?.length ? aboutSec.panelItems : [
    { icon: 'Receipt', title: 'বিক্রি ও POS', text: 'রসিদসহ দ্রুত বিক্রি' },
    { icon: 'BellRing', title: 'বাকির খাতা', text: 'SMS রিমাইন্ডার' },
    { icon: 'Package', title: 'ইনভেন্টরি', text: 'স্টক ও কম-স্টক অ্যালার্ট' },
    { icon: 'Wallet', title: 'মানি ম্যানেজার', text: 'আয়-ব্যয় ও বাজেট' },
  ];

  return (
    <div className="ws-home">
      <Seo rawTitle={t(seoSec.title)} description={t(seoSec.description)} keywords={seoSec.keywords || []} path="/" />
      <JsonLd id="home-faq" data={faqLd.mainEntity.length ? faqLd : null} />

      {/* ---------------- Hero ---------------- */}
      {isSecActive('hero') && (
        <section className="ws-hero">
          <div className="ws-container ws-hero-inner">
            <div onMouseEnter={() => { pausedRef.current = true; }} onMouseLeave={() => { pausedRef.current = false; }}>
              {hero.badgeText && <span className="ws-eyebrow ws-eyebrow--light">{hero.badgeText}</span>}
              <div key={safeSlide} className="ws-hero-slide">
                <h1 dangerouslySetInnerHTML={{ __html: safeTitle(active.title) }} />
                <p className="ws-hero-sub">{active.subtitle}</p>
              </div>
              <div className="ws-hero-actions">
                <SmartLink to={startUrl} className="ws-btn ws-btn--primary">
                  {startsInPlayStore && <PlayStoreIcon size={18} />}
                  {startText}
                  <ArrowRight size={18} aria-hidden="true" />
                </SmartLink>
                <SmartLink to={secondUrl} className="ws-btn ws-btn--ghost-light">
                  {secondText}
                  <Info size={16} aria-hidden="true" />
                </SmartLink>
              </div>
              <ul className="ws-hero-note">
                {heroNotes.map((n) => <li key={n}><Check size={16} /> {t(n)}</li>)}
              </ul>
              {stats?.length > 0 && (
                <div className="ws-proof">
                  {stats.slice(0, 4).map((s2, i) => (
                    <span key={s2.id ?? s2.label} style={{ display: 'contents' }}>
                      {i > 0 && <i />}
                      <div><b>{s2.value}</b><small>{s2.label}</small></div>
                    </span>
                  ))}
                </div>
              )}
              {count > 1 && (
                <div className="ws-hero-dots" role="tablist" aria-label="স্লাইড">
                  <button type="button" className="ws-arrow" aria-label="আগের স্লাইড" onClick={() => setSlide((s) => (s - 1 + count) % count)}><ChevronLeft size={16} /></button>
                  {slides.map((_, i) => (
                    <button key={i} type="button" role="tab" aria-selected={i === safeSlide} aria-label={`স্লাইড ${i + 1}`} className={i === safeSlide ? 'on' : ''} onClick={() => setSlide(i)} />
                  ))}
                  <button type="button" className="ws-arrow" aria-label="পরের স্লাইড" onClick={() => setSlide((s) => (s + 1) % count)}><ChevronRight size={16} /></button>
                </div>
              )}
            </div>

            {hero.heroVideo ? (
              <video
                key={hero.heroVideo}
                className="ws-hero-image"
                src={hero.heroVideo}
                autoPlay
                loop
                muted
                playsInline
                style={{ width: '100%', maxWidth: '508px', borderRadius: '12px', objectFit: 'cover' }}
              />
            ) : (
              <img
                className="ws-hero-image"
                src={hero.heroImage || '/assets/c2.gif'}
                alt={hero.heroImageAlt || 'ক্যাশবইয়ে ব্যবসার হিসাব রাখার অ্যানিমেশন'}
                width={508}
                height={337}
              />
            )}
          </div>
        </section>
      )}

      {/* ---------------- About (what is CashBoi) ---------------- */}
      {isSecActive('about') && (
        <section className="ws-section ws-bg-slate">
          <div className="ws-container ws-about ws-reveal">
            <div>
              <SectionHead align="left" tag={aboutSec.tag} title={aboutSec.title} />
              <p>{t(aboutSec.text)}</p>
              <div className="ws-chips">{(aboutSec.chips || []).map((x) => <span key={x}>{x}</span>)}</div>
            </div>
            <ul className="ws-about-panel" role="list">
              {aboutPanelItems.map((x) => (
                <li key={x.title}>
                  <span className="ws-about-icon"><Icon name={x.icon} image={x.iconImage} size={19} aria-hidden="true" /></span>
                  <b>{x.title}</b>
                  <small>{x.text}</small>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      {/* ---------------- Problem ---------------- */}
      {isSecActive('problem') && (
        <section className="ws-problem-section" lang="bn" aria-labelledby="cashboi-problem-heading">
          <div className="ws-container ws-problem">
            <header className="ws-problem-heading">
              <h2 id="cashboi-problem-heading">
                {problemSec.headingPrefix || 'ব্যবসা চলছে, কিন্তু'} <span>{problemSec.headingHighlight || 'হিসাব মিলছে তো?'}</span>
              </h2>
            </header>
            <div className="ws-problem-photo">
              <img
                className="ws-problem-image"
                src={problemSec.image || '/assets/c1.png'}
                alt={problemSec.imageAlt || 'দোকানের কাউন্টারে খাতায় হিসাব লিখছেন এক ব্যবসায়ী, পাশে জমে থাকা রসিদ মেলানোর দৃশ্য।'}
                width={1774}
                height={887}
                loading="lazy"
              />
            </div>
            <ul className="ws-problem-list" role="list">
              {(problemSec.items || []).map((item) => (
                <li key={item.title}>
                  <span className="ws-problem-icon" aria-hidden="true">
                    <Icon name={PROBLEM_ICONS[item.icon] || 'HelpCircle'} size={20} strokeWidth={1.7} />
                  </span>
                  <span>{item.title}</span>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      {/* ---------------- Features (admin: features / home) ---------------- */}
      {isSecActive('features') && features.length > 0 && (
        <section className="ws-section ws-bg-sky" id="features">
          <div className="ws-container">
            <SectionHead tag={featuresSec.tag} title={featuresSec.title} lead={t(featuresSec.lead)} />
            <div className="ws-grid ws-grid--3">
              {features.map((f, idx) => (
                <article className="ws-card ws-reveal" key={f.id ?? idx}>
                  <span className={`ws-icon ws-icon--${f.iconColor || 'navy'}`}>
                    {f.iconImage ? <img src={f.iconImage} alt="" style={{ width: 22, height: 22, objectFit: 'contain' }} /> : f.icon}
                  </span>
                  <h3>{String(f.title || '').trim()}</h3>
                  <p>{f.description}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Offline ---------------- */}
      {isSecActive('offline') && (
        <section className="ws-section ws-bg-white">
          <div className="ws-container ws-reveal tw-grid tw-grid-cols-2 tw-items-center tw-gap-6 tw-text-left tw-[overflow-wrap:anywhere] max-[640px]:tw-grid-cols-[minmax(0,3fr)_minmax(0,2fr)] max-[640px]:tw-items-start max-[640px]:tw-gap-3">
            <div className="[&>.ws-head]:tw-mb-4">
              <SectionHead align="left" tag={offlineSec.tag} title={offlineSec.title} lead={t(offlineSec.lead)} />
              <ul className="tw-m-0 tw-grid tw-auto-rows-fr tw-list-none tw-gap-2 tw-p-0">
                {(offlineSec.points || []).map((p) => (
                  <li key={p.text} className="tw-flex tw-items-center tw-gap-2 tw-text-base">
                    <span className="tw-grid tw-h-6 tw-w-5 tw-flex-none tw-place-items-center tw-text-[color:var(--ws-blue)]">
                      <Icon name={p.icon} image={p.iconImage} size={18} />
                    </span>
                    <span>{p.text}</span>
                  </li>
                ))}
              </ul>
              {(offlineSec.visualTitle || offlineSec.visualText) && (
                <p className="ws-highlight !tw-m-0 !tw-mt-4 !tw-px-3.5 !tw-py-2.5">
                  {offlineSec.visualTitle && <strong>{offlineSec.visualTitle}</strong>}
                  {offlineSec.visualTitle && offlineSec.visualText && ' — '}
                  {offlineSec.visualText}
                </p>
              )}
            </div>
            <img
              className="ws-offline-image"
              src={offlineSec.image || '/assets/c3.png'}
              alt={offlineSec.imageAlt || 'দোকানের কাউন্টারে ল্যাপটপে ক্যাশবইয়ের ড্যাশবোর্ড'}
              width={1774}
              height={887}
              loading="lazy"
            />
          </div>
        </section>
      )}

      {isSecActive('control') && (
        <AccountsOverview personal={personal} control={{ ...controlSec, lead: t(controlSec.lead), highlight: t(controlSec.highlight) }} />
      )}

      {/* ---------------- Ways to start ---------------- */}
      {isSecActive('ways') && (
        <section id="cashboi-start-steps" className="ws-section ws-bg-slate tw-scroll-mt-24">
          <div className="ws-container">
            <SectionHead tag={<><Rocket size={14} /> {waysSec.tag}</>} title={waysSec.title} lead={t(waysSec.lead)} />
            <div className="ws-grid ws-grid--2">
              <div className="ws-way ws-reveal">
                <h3>{waysSec.selfTitle}</h3>
                <ol className="ws-steps">{(waysSec.selfSteps || []).map((s, i) => <li key={s}><b>{i + 1}</b><span>{s}</span></li>)}</ol>
                <SmartLink to={startUrl} className="ws-btn ws-btn--primary hover:!tw-text-white hover:!tw-transform-none">{g.startText} <ArrowRight size={17} /></SmartLink>
              </div>
              <div className="ws-way ws-way--accent ws-reveal">
                <h3>{waysSec.teamTitle}</h3>
                <ol className="ws-steps">{(waysSec.teamSteps || []).map((s, i) => <li key={s}><b>{i + 1}</b><span>{s}</span></li>)}</ol>
                <SmartLink to={g.bookingUrl} className="ws-btn ws-btn--ghost-light">{g.bookingText} <ArrowRight size={17} /></SmartLink>
              </div>
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Setup band ---------------- */}
      {isSecActive('setup') && (
        <section className="ws-band">
          <div className="ws-container ws-band-inner">
            <div>
              <span className="ws-eyebrow ws-eyebrow--light">{setupSec.tag}</span>
              <h2>{setupSec.title}</h2>
              <p>{t(setupSec.text)}</p>
              {setupSec.highlight && <p className="ws-band-strong">{t(setupSec.highlight)}</p>}
            </div>
            <div>
              <div className="ws-band-list">
                {(setupSec.items || []).map((x) => <span key={x}><Check size={16} /> {x}</span>)}
                <SmartLink to={g.bookingUrl} className="ws-btn ws-btn--light">{g.bookingText} <ArrowRight size={17} /></SmartLink>
              </div>
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Audience ---------------- */}
      {isSecActive('audience') && (
        <BusinessAudience section={{ ...audienceSec, lead: t(audienceSec.lead) }} />
      )}

      {/* ---------------- Know your business ---------------- */}
      {isSecActive('know') && (
        <BusinessReports section={{ ...knowSec, intro: t(knowSec.intro), highlight: t(knowSec.highlight) }} />
      )}

      {/* ---------------- Why ---------------- */}
      {isSecActive('why') && (
        <section className="ws-section ws-bg-white">
          <div className="ws-container">
            <SectionHead tag={whySec.tag} title={whySec.title} />
            <div className="ws-grid ws-grid--3">
              {(whySec.items || []).map((r, i) => (
                <article className="ws-card ws-reveal" key={r.title}>
                  <span className={`ws-icon ${ICON_TINT[i % 3]}`}><Icon name={r.icon} image={r.iconImage} size={22} /></span>
                  <h3>{r.title}</h3>
                  <p>{r.text}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Trust ---------------- */}
      {isSecActive('trust') && (
        <section className="ws-section ws-dark ws-bg-slate">
          <div className="ws-container">
            <SectionHead light tag={trustSec.tag} title={trustSec.title} />
            <div className="ws-trust ws-reveal tw-grid !tw-grid-cols-1 sm:!tw-grid-cols-2 lg:!tw-grid-cols-4 tw-gap-4">
              {(trustSec.items || []).map((x, idx) => (
                <div
                  key={x.text}
                  style={{
                    border: `1.5px solid ${idx % 2 === 0 ? '#009eff' : '#00306C'}`,
                    boxShadow: `0 5px 0 ${idx % 2 === 0 ? '#009eff' : '#00306C'}`,
                    borderRadius: '14px',
                  }}
                >
                  <Icon name={x.icon} image={x.iconImage} size={20} />
                  <span>{x.text}</span>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Testimonials ---------------- */}
      {isSecActive('testimonials') && testimonials?.length > 0 && (
        <section className="ws-section ws-bg-white">
          <div className="ws-container">
            <SectionHead tag={testimonialsSec.tag} title={testimonialsSec.title} />
            <div className="ws-grid ws-grid--3">
              {testimonials.map((q, idx) => (
                <figure className="ws-card ws-quote ws-reveal" key={q.id ?? q.name ?? idx} style={{ margin: 0 }}>
                  <div className="ws-stars" aria-label={`${q.rating} তারা`}>{'★'.repeat(q.rating || 5)}{'☆'.repeat(Math.max(0, 5 - (q.rating || 5)))}</div>
                  <blockquote>“{q.text}”</blockquote>
                  <figcaption className="ws-author">
                    <span className="ws-avatar">{q.avatarUrl ? <img src={q.avatarUrl} alt={q.name} loading="lazy" /> : q.avatarInitials}</span>
                    <span><b>{q.name}</b><small>{q.role}</small></span>
                  </figcaption>
                </figure>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Pricing ---------------- */}
      {isSecActive('pricing') && (
        <section className="ws-section ws-bg-sky">
          <div className="ws-container">
            <SectionHead tag={pricingSec.tag} title={pricingSec.title} lead={t(pricingSec.lead)} />
            <div className="ws-grid ws-grid--3">
              {plans.map((p) => {
                const toNum = (s) => Number(String(s || '').replace(/[০-৯]/g, (d) => '০১২৩৪৫৬৭৮৯'.indexOf(d)).replace(/[^\d.]/g, '')) || 0;
                const saved = !p.note && p.was && p.price ? toNum(p.was) - toNum(p.price) : 0;
                const noteText = p.note || (saved > 0 ? `${toBn(saved)} টাকা সাশ্রয়` : '');
                return (
                <div className={`ws-plan ws-reveal${p.badge ? ' ws-plan--featured' : ''}`} key={p.name}>
                  <div className="ws-plan-name">{p.name}{p.badge && <em>{p.badge}</em>}</div>
                  <strong className={p.period ? '' : 'ws-plan-talk'}>{p.was && <del className="ws-was">{p.was}</del>}{p.price}{p.period && <small> {p.period}</small>}</strong>
                  <p>{noteText}</p>
                  <SmartLink to={p.btnUrl || '/packages'} className={`ws-btn ${p.badge ? 'ws-btn--primary' : 'ws-btn--outline'}`}>{p.btnText || 'বিস্তারিত দেখুন'} <ArrowRight size={16} /></SmartLink>
                </div>
                );
              })}
            </div>
          </div>
        </section>
      )}

      {/* ---------------- FAQ ---------------- */}
      {isSecActive('faq') && (
        <section className="ws-section ws-bg-white">
          <div className="ws-container">
            <div className="tw-flex tw-flex-col tw-items-start tw-gap-1.5 max-[1000px]:tw-pb-4 [&>.ws-head]:tw-m-0 [&>.ws-head>h2]:tw-mb-0">
              <SectionHead align="left" tag={faqSec.tag} title={faqSec.title} />
              <SmartLink to="/personal#faq" className="ws-btn ws-btn--outline ws-btn--sm">আরও প্রশ্ন দেখুন <ArrowRight size={15} /></SmartLink>
            </div>
            <div className="ws-faq">
              {(faqSec.items || []).filter((f) => f.q).map((f, i) => (
                <details key={f.q} open={i === 0}>
                  <summary>{t(f.q)} <ChevronDown size={18} /></summary>
                  <div>{t(f.a)}</div>
                </details>
              ))}
            </div>
          </div>
        </section>
      )}

      {isSecActive('cta') && (
        <CtaBand
          eyebrow={t(ctaSec.eyebrow)}
          title={t(ctaSec.title)}
          text={t(ctaSec.text)}
          playUrl={playUrl}
          secondary={<SmartLink to={g.bookingUrl} className="ws-btn ws-btn--ghost-light">{g.bookingText}</SmartLink>}
        />
      )}
    </div>
  );
}
