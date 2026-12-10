import { useEffect, useRef, useState } from 'react';
import {
  ArrowRight, BarChart3, BellRing, Check, ChevronDown, ChevronLeft, ChevronRight, CloudOff, Monitor, Receipt, Rocket, Smartphone, Store, User,
} from 'lucide-react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_HOME } from '../../cashboi/data/fallbackContent';
import Seo, { JsonLd, PLAY_STORE_URL } from '../../cashboi/components/Seo';
import { toBn, useContent } from '../../cashboi/content/useContent';
import { Icon } from '../../cashboi/content/icons';
import { SectionHead, SmartLink, CtaBand } from '../../cashboi/components/site/ui';

const HERO_SLIDE_MS = 5500;
const ICON_TINT = ['', 'ws-icon--green', 'ws-icon--gold'];

/** Only <br>, <em> and <strong> from the admin-entered slide title are rendered as HTML. */
function safeTitle(raw) {
  return String(raw || '')
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/&lt;br\s*\/?&gt;/gi, '<br />')
    .replace(/&lt;(\/?)(em|strong)&gt;/gi, '<$1$2>');
}

export default function Home() {
  const [data, setData] = useState(() => cachedOr('/cms/api/public/home', FALLBACK_HOME));
  const [slide, setSlide] = useState(0);
  const pausedRef = useRef(false);
  const c = useContent('home');
  const { t } = c;
  const g = c.global.general;

  useEffect(() => {
    withFallback(() => publicApi.home(), FALLBACK_HOME).then(setData);
  }, []);

  // Real business packages for the pricing cards; falls back to the editable plans if unavailable.
  const [packages, setPackages] = useState(() => cachedOr('/cms/api/public/pricing?type=BUSINESS', null)?.packages || []);
  useEffect(() => {
    publicApi.pricing('BUSINESS').then((d) => setPackages(Array.isArray(d?.packages) ? d.packages : [])).catch(() => {});
  }, []);

  const hero = data?.hero || {};
  const slides = (data?.heroSlides?.length ? data.heroSlides : FALLBACK_HOME.heroSlides) || [];
  const count = slides.length || 1;

  useEffect(() => {
    if (count < 2) return undefined;
    const id = setInterval(() => { if (!pausedRef.current) setSlide((s) => (s + 1) % count); }, HERO_SLIDE_MS);
    return () => clearInterval(id);
  }, [count]);

  const safeSlide = slide < count ? slide : 0;
  const active = slides[safeSlide] || { title: hero.title, subtitle: hero.subtitle };
  const stats = data?.stats?.length ? data.stats : FALLBACK_HOME.stats;
  const testimonials = data?.testimonials?.length ? data.testimonials : FALLBACK_HOME.testimonials;
  const features = data?.features?.length ? data.features : [];
  const personal = data?.homePersonalSection?.published ? data.homePersonalSection : null;

  const playUrl = PLAY_STORE_URL;
  const startUrl = hero.primaryBtnUrl || playUrl;
  const startText = hero.primaryBtnText || g.startText;
  const secondUrl = hero.secondaryBtnUrl || g.bookingUrl;
  const secondText = hero.secondaryBtnText || g.bookingText;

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
  }) : (c.pricing.plans || []);

  const faqLd = {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: (c.faq.items || []).filter((f) => f.q && f.a).map((f) => ({ '@type': 'Question', name: t(f.q), acceptedAnswer: { '@type': 'Answer', text: t(f.a) } })),
  };

  return (
    <div className="ws-home">
      <Seo rawTitle={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/" />
      <JsonLd id="home-faq" data={faqLd.mainEntity.length ? faqLd : null} />

      {/* ---------------- Hero ---------------- */}
      <section className="ws-hero">
        <div className="ws-container ws-hero-inner">
          <div onMouseEnter={() => { pausedRef.current = true; }} onMouseLeave={() => { pausedRef.current = false; }}>
            {hero.badgeText && <span className="ws-eyebrow ws-eyebrow--light">{hero.badgeText}</span>}
            <div key={safeSlide} className="ws-hero-slide">
              <h1 dangerouslySetInnerHTML={{ __html: safeTitle(active.title) }} />
              <p className="ws-hero-sub">{active.subtitle}</p>
            </div>
            <div className="ws-hero-actions">
              <SmartLink to={startUrl} className="ws-btn ws-btn--primary">{startText} <ArrowRight size={18} /></SmartLink>
              <SmartLink to={secondUrl} className="ws-btn ws-btn--ghost-light">{secondText}</SmartLink>
            </div>
            <ul className="ws-hero-note">
              {(c.hero.note || []).map((n) => <li key={n}><Check size={16} /> {t(n)}</li>)}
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

          {data?.homePersonalSection?.imageUrl ? (
            <figure className="ws-shot">
              <img src={data.homePersonalSection.imageUrl} alt="ক্যাশবই অ্যাপের হোম স্ক্রিন — ব্যালেন্স, আয়-ব্যয় ও লেনদেন" width="300" height="620" />
              <figcaption><b>ক্যাশবই অ্যাপ</b><small>আসল অ্যাপের স্ক্রিন</small></figcaption>
            </figure>
          ) : (
          <div className="ws-phone-wrap" aria-hidden="true">
            <div className="ws-phone">
              <div className="ws-phone-screen">
                <div className="ws-phone-top"><span>{c.hero.cardTitle}</span><BarChart3 size={16} /></div>
                <div className="ws-phone-balance">
                  <small>{c.hero.cardLabel}</small>
                  <strong>{c.hero.cardValue}</strong>
                  <span>{c.hero.cardTrend}</span>
                </div>
                <div className="ws-phone-row">
                  <i style={{ background: '#FDF3E2', color: '#B7791F' }}><BellRing size={15} /></i>
                  <div><b>রহমান স্টোর</b><small>আজ পরিশোধের তারিখ</small></div>
                  <b>৳ ৮,৫০০</b>
                </div>
                <div className="ws-phone-row">
                  <i style={{ background: '#E3F6EE', color: '#0E9F6E' }}><Receipt size={15} /></i>
                  <div><b>আজকের বিক্রি</b><small>২৪টি লেনদেন</small></div>
                  <b className="pos">৳ ৩৪,২০০</b>
                </div>
                <div className="ws-phone-row">
                  <i style={{ background: '#EAF2FC', color: '#1D63B8' }}><Store size={15} /></i>
                  <div><b>স্টক কম</b><small>৩টি পণ্য</small></div>
                  <b>দেখুন</b>
                </div>
                <div className="ws-phone-bars">
                  {[38, 62, 45, 80, 56, 92, 70].map((h, i) => <span key={i} style={{ height: `${h}%` }} />)}
                </div>
              </div>
            </div>
            <div className="ws-float ws-float--a"><i style={{ background: '#E3F6EE', color: '#0E9F6E' }}><CloudOff size={16} /></i><span><b>অফলাইনেও চলে</b><small>নেট ছাড়া হিসাব</small></span></div>
            <div className="ws-float ws-float--b"><i style={{ background: '#FDF3E2', color: '#B7791F' }}><BellRing size={16} /></i><span><b>বাকির SMS গেছে</b><small>৳ ৮,৫০০ · রহমান স্টোর</small></span></div>
          </div>
          )}
        </div>
      </section>

      {/* ---------------- About (what is CashBoi) ---------------- */}
      <section className="ws-section">
        <div className="ws-container ws-about ws-reveal">
          <div>
            <SectionHead align="left" tag={c.about.tag} title={c.about.title} />
            <p>{t(c.about.text)}</p>
            <div className="ws-chips">{(c.about.chips || []).map((x) => <span key={x}>{x}</span>)}</div>
          </div>
          <div className="ws-about-panel">
            {[
              { icon: 'Receipt', title: 'বিক্রি ও POS', text: 'রসিদসহ দ্রুত বিক্রি', tint: '' },
              { icon: 'BellRing', title: 'বাকির খাতা', text: 'SMS রিমাইন্ডার', tint: 'ws-icon--gold' },
              { icon: 'Package', title: 'ইনভেন্টরি', text: 'স্টক ও কম-স্টক অ্যালার্ট', tint: 'ws-icon--green' },
              { icon: 'Wallet', title: 'মানি ম্যানেজার', text: 'আয়-ব্যয় ও বাজেট', tint: '' },
            ].map((x) => (
              <div key={x.title}>
                <span className={`ws-icon ${x.tint}`}><Icon name={x.icon} size={22} /></span>
                <b>{x.title}</b>
                <small>{x.text}</small>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ---------------- Problem ---------------- */}
      <section className="ws-section ws-section--alt">
        <div className="ws-container ws-problem ws-reveal">
          <div className="ws-problem-copy">
            <SectionHead align="left" tag={c.problem.tag} title={c.problem.title} />
            {(c.problem.paragraphs || []).map((p) => <p key={p}>{t(p)}</p>)}
          </div>
          <div className="ws-problem-list">
            {(c.problem.items || []).map((p) => (
              <div className="ws-problem-item" key={p.title}>
                <span>{p.icon}</span>
                <div><h3>{p.title}</h3><p>{p.text}</p></div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ---------------- Features (admin: features / home) ---------------- */}
      {features.length > 0 && (
        <section className="ws-section" id="features">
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

      {/* ---------------- Offline ---------------- */}
      <section className={`ws-section${features.length ? ' ws-section--alt' : ''}`}>
        <div className="ws-container ws-split ws-reveal">
          <div>
            <SectionHead align="left" tag={c.offline.tag} title={c.offline.title} lead={t(c.offline.lead)} />
            <ul className="ws-points">
              {(c.offline.points || []).map((p) => <li key={p.text}><span><Icon name={p.icon} size={18} /></span><span>{p.text}</span></li>)}
            </ul>
          </div>
          <div className="ws-visual ws-visual--dark">
            <div className="ws-offline">
              <div className="ws-offline-icon"><CloudOff size={44} /></div>
              <strong>{c.offline.visualTitle}</strong>
              <span>{c.offline.visualText}</span>
              <div className="ws-sync"><i /><i /><i /><i /><i /></div>
            </div>
          </div>
        </div>
      </section>

      {/* ---------------- Personal & business ---------------- */}
      <section className="ws-section">
        <div className="ws-container ws-split ws-split--reverse ws-reveal">
          <div>
            <SectionHead align="left" tag={c.split.tag} title={c.split.title} lead={t(c.split.lead)} />
            <div className="ws-duo">
              <div><b><User size={18} /> {c.split.personalTitle}</b><span>{c.split.personalText}</span></div>
              <div><b><Store size={18} /> {c.split.businessTitle}</b><span>{c.split.businessText}</span></div>
            </div>
            {c.split.highlight && <p className="ws-highlight">{t(c.split.highlight)}</p>}
          </div>
          <div className="ws-visual">
            <div className="ws-devices">
              <span><User size={40} /></span>
              <em>এক লগইন</em>
              <span><Store size={40} /></span>
            </div>
          </div>
        </div>
      </section>

      {/* ---------------- Home personal section (admin) ---------------- */}
      {personal && (
        <section className="ws-section ws-section--alt">
          <div className="ws-container ws-split ws-reveal">
            <div>
              <SectionHead align="left" tag={personal.tag} title={personal.title} lead={personal.subtitle} />
              <ul className="ws-check">
                {String(personal.bullets || '').split('\n').map((b) => b.trim()).filter(Boolean).map((b) => <li key={b}><Check size={18} /> {b}</li>)}
              </ul>
              {personal.ctaText && <SmartLink to={personal.ctaUrl || '/personal'} className="ws-btn ws-btn--navy" style={{ marginTop: 24 }}>{personal.ctaText}</SmartLink>}
            </div>
            <div className="ws-visual">
              <div className="ws-devices"><span><User size={40} /></span><em>ব্যক্তিগত হিসাব</em><span><Smartphone size={40} /></span></div>
            </div>
          </div>
        </section>
      )}

      {/* ---------------- Mobile & web ---------------- */}
      <section className="ws-section">
        <div className="ws-container ws-split ws-reveal">
          <div>
            <SectionHead align="left" tag={c.control.tag} title={c.control.title} lead={t(c.control.lead)} />
            <ul className="ws-points">
              <li><span><Smartphone size={18} /></span><span><b>{c.control.mobileTitle}</b> — {c.control.mobileText}</span></li>
              <li><span><Monitor size={18} /></span><span><b>{c.control.webTitle}</b> — {c.control.webText}</span></li>
            </ul>
            {c.control.highlight && <p className="ws-highlight">{t(c.control.highlight)}</p>}
          </div>
          <div className="ws-visual">
            <div className="ws-devices">
              <span><Smartphone size={40} /></span>
              <em>একই হিসাব</em>
              <span><Monitor size={40} /></span>
            </div>
          </div>
        </div>
      </section>

      {/* ---------------- Ways to start ---------------- */}
      <section className="ws-section ws-section--alt">
        <div className="ws-container">
          <SectionHead tag={<><Rocket size={14} /> {c.ways.tag}</>} title={c.ways.title} lead={t(c.ways.lead)} />
          <div className="ws-grid ws-grid--2">
            <div className="ws-way ws-reveal">
              <h3>{c.ways.selfTitle}</h3>
              <ol className="ws-steps">{(c.ways.selfSteps || []).map((s, i) => <li key={s}><b>{i + 1}</b><span>{s}</span></li>)}</ol>
              <SmartLink to={startUrl} className="ws-btn ws-btn--primary">{g.startText} <ArrowRight size={17} /></SmartLink>
            </div>
            <div className="ws-way ws-way--accent ws-reveal">
              <h3>{c.ways.teamTitle}</h3>
              <ol className="ws-steps">{(c.ways.teamSteps || []).map((s, i) => <li key={s}><b>{i + 1}</b><span>{s}</span></li>)}</ol>
              <SmartLink to={g.bookingUrl} className="ws-btn ws-btn--ghost-light">{g.bookingText} <ArrowRight size={17} /></SmartLink>
            </div>
          </div>
        </div>
      </section>

      {/* ---------------- Setup band ---------------- */}
      <section className="ws-band">
        <div className="ws-container ws-band-inner">
          <div>
            <span className="ws-eyebrow ws-eyebrow--light">{c.setup.tag}</span>
            <h2>{c.setup.title}</h2>
            <p>{t(c.setup.text)}</p>
            {c.setup.highlight && <p className="ws-band-strong">{t(c.setup.highlight)}</p>}
          </div>
          <div>
            <div className="ws-band-list">{(c.setup.items || []).map((x) => <span key={x}><Check size={16} /> {x}</span>)}</div>
            <SmartLink to={g.bookingUrl} className="ws-btn ws-btn--light">{g.bookingText} <ArrowRight size={17} /></SmartLink>
          </div>
        </div>
      </section>

      {/* ---------------- Audience ---------------- */}
      <section className="ws-section">
        <div className="ws-container">
          <SectionHead tag={c.audience.tag} title={c.audience.title} lead={t(c.audience.lead)} />
          <div className="ws-tags ws-reveal">{(c.audience.items || []).map((x) => <span key={x}><Store size={17} /> {x}</span>)}</div>
        </div>
      </section>

      {/* ---------------- Know your business ---------------- */}
      <section className="ws-section ws-section--alt">
        <div className="ws-container ws-know ws-reveal">
          <SectionHead tag={c.know.tag} title={c.know.title} />
          <p>{t(c.know.intro)}</p>
          <ul className="ws-know-list">{(c.know.questions || []).map((q, i) => <li key={q}><span>{i + 1}</span>{q}</li>)}</ul>
          {c.know.highlight && <p className="ws-highlight">{t(c.know.highlight)}</p>}
        </div>
      </section>

      {/* ---------------- Why ---------------- */}
      <section className="ws-section">
        <div className="ws-container">
          <SectionHead tag={c.why.tag} title={c.why.title} />
          <div className="ws-grid ws-grid--3">
            {(c.why.items || []).map((r, i) => (
              <article className="ws-card ws-reveal" key={r.title}>
                <span className={`ws-icon ${ICON_TINT[i % 3]}`}><Icon name={r.icon} size={22} /></span>
                <h3>{r.title}</h3>
                <p>{r.text}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* ---------------- Trust ---------------- */}
      <section className="ws-section ws-dark">
        <div className="ws-container">
          <SectionHead light tag={c.trust.tag} title={c.trust.title} />
          <div className="ws-trust ws-reveal">
            {(c.trust.items || []).map((x) => <div key={x.text}><Icon name={x.icon} size={20} /><span>{x.text}</span></div>)}
          </div>
        </div>
      </section>

      {/* ---------------- Testimonials ---------------- */}
      {testimonials?.length > 0 && (
        <section className="ws-section ws-section--alt">
          <div className="ws-container">
            <SectionHead tag={c.testimonials.tag} title={c.testimonials.title} />
            <div className="ws-grid ws-grid--3">
              {testimonials.map((q) => (
                <figure className="ws-card ws-quote ws-reveal" key={q.id ?? q.name} style={{ margin: 0 }}>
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
      <section className="ws-section">
        <div className="ws-container">
          <SectionHead tag={c.pricing.tag} title={c.pricing.title} lead={t(c.pricing.lead)} />
          <div className="ws-grid ws-grid--3">
            {plans.map((p) => (
              <div className={`ws-plan ws-reveal${p.badge ? ' ws-plan--featured' : ''}`} key={p.name}>
                <div className="ws-plan-name">{p.name}{p.badge && <em>{p.badge}</em>}</div>
                <strong className={p.period ? '' : 'ws-plan-talk'}>{p.was && <del className="ws-was">{p.was}</del>}{p.price}{p.period && <small> {p.period}</small>}</strong>
                <p>{p.note}</p>
                <SmartLink to={p.btnUrl || '/packages'} className={`ws-btn ${p.badge ? 'ws-btn--primary' : 'ws-btn--outline'}`}>{p.btnText || 'বিস্তারিত দেখুন'} <ArrowRight size={16} /></SmartLink>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ---------------- FAQ ---------------- */}
      <section className="ws-section ws-section--alt">
        <div className="ws-container">
          <SectionHead tag={c.faq.tag} title={c.faq.title} />
          <div className="ws-faq">
            {(c.faq.items || []).filter((f) => f.q).map((f, i) => (
              <details key={f.q} open={i === 0}>
                <summary>{t(f.q)} <ChevronDown size={18} /></summary>
                <div>{t(f.a)}</div>
              </details>
            ))}
          </div>
          <p style={{ textAlign: 'center', marginTop: 24 }}><SmartLink to="/faq" className="ws-btn ws-btn--outline ws-btn--sm">আরও প্রশ্ন দেখুন <ArrowRight size={15} /></SmartLink></p>
        </div>
      </section>

      <div style={{ paddingTop: 88 }}>
        <CtaBand
          eyebrow={t(c.cta.eyebrow)}
          title={t(c.cta.title)}
          text={t(c.cta.text)}
          playUrl={playUrl}
          secondary={<SmartLink to={g.bookingUrl} className="ws-btn ws-btn--ghost-light">{g.bookingText}</SmartLink>}
        />
      </div>
    </div>
  );
}
