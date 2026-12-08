import { useEffect, useRef, useState } from 'react';
import { Link } from '@inertiajs/react';
import { ArrowRight, BarChart3, BellRing, Building2, Check, ChevronLeft, ChevronRight, CloudOff, CreditCard, Database, Handshake, HelpCircle, LayoutGrid, LockKeyhole, Monitor, Package, Receipt, Rocket, ShieldCheck, Smartphone, Sparkles, Store, Users, WifiOff, Zap } from 'lucide-react';
import { publicApi, withFallback } from '../../cashboi/api';
import { FALLBACK_HOME } from '../../cashboi/data/fallbackContent';
import TestimonialCard from '../../cashboi/components/TestimonialCard';
import Seo from '../../cashboi/components/Seo';

const HERO_SLIDE_MS = 5000;
const TRIAL_DAYS = 14;
const TRIAL_DAYS_BN = TRIAL_DAYS.toLocaleString('bn-BD');

export default function Home() {
  const [data, setData] = useState(FALLBACK_HOME);
  const [slide, setSlide] = useState(0);
  const [direction, setDirection] = useState(1);
  const pausedRef = useRef(false);

  useEffect(() => {
    withFallback(() => publicApi.home(), FALLBACK_HOME).then(setData);
  }, []);

  const slides = data?.heroSlides?.length ? data.heroSlides : FALLBACK_HOME.heroSlides;

  useEffect(() => {
    const id = setInterval(() => {
      if (!pausedRef.current) {
        setDirection(1);
        setSlide((s) => (s + 1) % slides.length);
      }
    }, HERO_SLIDE_MS);
    return () => clearInterval(id);
  }, [slides.length]);

  const hero = data?.hero;
  const safeSlide = slide < slides.length ? slide : 0;

  const goPrev = () => { setDirection(-1); setSlide((s) => (s - 1 + slides.length) % slides.length); };
  const goNext = () => { setDirection(1); setSlide((s) => (s + 1) % slides.length); };
  const goToSlide = (i) => { setDirection(i > safeSlide ? 1 : -1); setSlide(i); };
  const activeSlide = safeSlide === 0 && hero?.title
    ? { title: hero.title, subtitle: hero.subtitle || slides[0].subtitle }
    : slides[safeSlide];
  const stats = data?.stats?.length ? data.stats : FALLBACK_HOME.stats;
  const testimonials = data?.testimonials?.length ? data.testimonials : FALLBACK_HOME.testimonials;

  const goToApp = hero?.primaryBtnUrl || '/subscribe';

  return (
    <main className="cashboi-home">
      <Seo
        rawTitle="CashBoi (ক্যাশবই) - হিসাব রাখার অ্যাপ । হিসাব হোক সহজ।"
        description="CashBoi (ক্যাশবই) - বাংলাদেশের অন্যতম সেরা হিসাব ব্যবস্থাপনা অ্যাপ। এটি দিয়ে ব্যবসার হিসাব, দেনা-পাওনা, বিক্রির হিসাব এবং গ্রাহকের বকেয়া সহজেই ট্র্যাক করুন।"
        path="/"
      />
      <section className="hero hero-doc">
        <div className="hero-orbit hero-orbit-one" />
        <div className="hero-orbit hero-orbit-two" />
        <div
          className="hero-content"
          onMouseEnter={() => { pausedRef.current = true; }}
          onMouseLeave={() => { pausedRef.current = false; }}
        >
          <div className="hero-kicker"><span className="pulse-dot" /> বাংলাদেশের ছোট ও মাঝারি ব্যবসার ডিজিটাল সহকারী</div>
          <div key={safeSlide} className="hero-slide-anim" style={{ '--slide-dir': direction }}><h1 dangerouslySetInnerHTML={{ __html: activeSlide.title }} /><p>{activeSlide.subtitle}</p></div>
          <div className="hero-btns">
            <CtaLink to={goToApp} className="btn-white">আজই ক্যাশবই শুরু করুন <ArrowRight size={17} /></CtaLink>
            <Link href="/cashBoi/contact?topic=booking" className="btn-outline">বিজনেস সেটআপ বুকিং দিন</Link>
          </div>
          <div className="hero-note"><Check size={15} /> {TRIAL_DAYS_BN} দিন সম্পূর্ণ ফ্রি <span>·</span> কার্ড লাগবে না <span>·</span> ইন্টারনেট ছাড়াও চলে</div>
          <div className="hero-slide-controls">
            <button type="button" className="hero-arrow" aria-label="আগের স্লাইড" onClick={goPrev}>
              <ChevronLeft size={18} />
            </button>
            <div className="hero-dots" role="tablist" aria-label="হিরো স্লাইড">
              {slides.map((_, i) => (
                <button
                  key={i}
                  type="button"
                  role="tab"
                  aria-selected={safeSlide === i}
                  aria-label={`স্লাইড ${i + 1}`}
                  className={`hero-dot ${safeSlide === i ? "active" : ""}`}
                  onClick={() => goToSlide(i)}
                />
              ))}
            </div>
            <button type="button" className="hero-arrow" aria-label="পরের স্লাইড" onClick={goNext}>
              <ChevronRight size={18} />
            </button>
          </div>
        </div>
        <div className="hero-dashboard" aria-label="ক্যাশবই হিসাবের নমুনা">
          <div className="dashboard-top"><span className="dashboard-dot" /><span>আজকের হিসাব</span><BarChart3 size={17} /></div>
          <div className="dashboard-balance"><small>মোট বাকি</small><strong>৳ ১,২৫,৮০০</strong><span>এই মাসে ১২% কমেছে</span></div>
          <div className="dashboard-list"><div><span className="mini-icon orange"><BellRing size={14} /></span><span>রহমান স্টোর<br /><small>আজ পরিশোধের তারিখ</small></span><b>৳ ৮,৫০০</b></div><div><span className="mini-icon green"><Receipt size={14} /></span><span>আজকের বিক্রি<br /><small>২৪টি লেনদেন</small></span><b className="positive">৳ ৩৪,২০০</b></div></div>
        </div>
      </section>

      <div className="stats doc-stats">{stats.map((s) => <div className="stat" key={s.id}><div className="stat-num">{s.value}</div><div className="stat-label">{s.label}</div></div>)}</div>

      <section className="section problem-section"><div className="section-inner narrow-copy"><div className="section-tag">সমস্যা</div><h2>প্রতিদিনের ছোট হিসাবই একদিন বড় সমস্যা হয়ে দাঁড়ায়</h2><p>সারাদিন দোকানে ব্যস্ততা। কেউ বাকি নিলেন, কেউ পুরোনো টাকা দিলেন, নতুন মাল কিনতে টাকা গেল। দিন শেষে মনে হয়, “সব হিসাব তো রেখেছি...”</p><p>কিন্তু মাস শেষে জানতে গেলে শুরু হয় খাতা খোঁজা, ক্যালকুলেটরের টেপ আর হিসাব মেলানোর ঝামেলা।</p><div className="problem-grid"><Problem icon="💸" title="বাকির টাকা মাসের পর মাস আটকে থাকে" text="মনে করিয়ে দিতে ভুলে যান, বারবার তাগাদা দিলে সম্পর্ক নষ্ট হয়।" /><Problem icon="📦" title="স্টকেই আটকে থাকে সবচেয়ে বেশি টাকা" text="কোন মাল ঘুরছে আর কোনটা পড়ে আছে, খাতা তা বলে না।" /><Problem icon="📓" title="খাতা হারায়, ভেজে, ছিঁড়ে যায়" text="এক বছরের হিসাব এক মুহূর্তে শেষ।" /><Problem icon="🤔" title="লাভ হচ্ছে না লস, বোঝা যায় না" text="ক্যাশবাক্সে টাকা থাকলেই ব্যবসায় লাভ হয় না।" /></div></div></section>

      <section className="section offline-section"><div className="section-inner split-feature"><div><div className="section-tag">সবচেয়ে বড় পার্থক্য</div><h2>নেট থাকুক বা না থাকুক, আপনার হিসাব থেমে থাকবে না</h2><p className="section-lead">ক্যাশবইয়ের পুরো অ্যাপ ইন্টারনেট ছাড়াই চলে। বিদ্যুৎ গেলেও, নেট গেলেও, দোকান চলতে থাকে।</p><div className="offline-points"><p><WifiOff size={19} /> গ্রাম, বাজার বা নেটের দুর্বল জায়গায়ও দ্রুত</p><p><Database size={19} /> ডেটা খরচ প্রায় নেই বললেই চলে</p><p><Store size={19} /> মেলা, হাট বা ভ্রাম্যমাণ বিক্রিতেও হিসাব চালু</p></div></div><div className="offline-visual"><CloudOff size={42} /><strong>অফলাইন মোড</strong><span>হিসাব ফোনেই সেভ হচ্ছে</span><div className="offline-line"><i /><i /><i /><i /><i /></div></div></div></section>

      <section className="section section-alt"><div className="section-inner split-feature personal-business"><div className="split-illustration"><div className="split-badge"><Smartphone size={22} /></div><div className="split-badge business-badge"><Store size={22} /></div><div className="split-connector" /></div><div><div className="section-tag">একই অ্যাপে দুই জগৎ</div><h2>ব্যক্তিগত ও ব্যবসা, আলাদা আলাদা</h2><p className="section-lead">একই লগইন, কিন্তু হিসাব কখনও মিশবে না। ব্যবসার টাকা আর নিজের টাকা আলাদা রাখুন।</p><div className="account-columns"><div><b>👤 ব্যক্তিগত</b><span>আয়-ব্যয়, ধার, সঞ্চয়</span></div><div><b>🏪 ব্যবসা</b><span>বিক্রি, বাকি, স্টক, কর্মচারী</span></div></div><p className="highlight-line">ফলে মাস শেষে আপনি জানবেন — ব্যবসা কত দিল, আর আপনি কত নিলেন।</p></div></div></section>

      <section className="section feature-section"><div className="section-inner"><div className="section-tag">পুরো ব্যবসা এক জায়গায়</div><h2>খাতা থেকে ডিজিটাল ব্যবস্থাপনায়</h2><p className="section-lead">বিক্রি থেকে স্টক, বাকি থেকে রিপোর্ট — আপনার ব্যবসার প্রতিদিনের কাজ গুছিয়ে নিন।</p><div className="doc-feature-grid"><DocFeature icon={<Receipt />} title="বিক্রি ও আয়-ব্যয়" text="প্রতিদিনের লেনদেন, খরচ ও আসল লাভ এক জায়গায়।" /><DocFeature icon={<BellRing />} title="বাকি-পাওনা ও SMS" text="তারিখ এলে ভদ্র ভাষায় কাস্টমারকে মনে করিয়ে দিন।" /><DocFeature icon={<Package />} title="পণ্য ও স্টক" text="কোন মাল কত আছে, কোনটা ফুরিয়ে আসছে দেখুন।" /><DocFeature icon={<CreditCard />} title="ডিজিটাল রসিদ" text="দোকানের নাম ও লোগোসহ পেশাদার রসিদ পাঠান।" /><DocFeature icon={<Users />} title="কর্মচারী একাউন্ট" text="কে কতটুকু দেখবে, আপনি ঠিক করে দিন।" /><DocFeature icon={<BarChart3 />} title="লাভ-ক্ষতির রিপোর্ট" text="আজ, এই সপ্তাহ বা মাসের আসল চিত্র জানুন।" /></div></div></section>

      <section className="section ways-section"><div className="section-inner"><div className="section-tag"><Rocket size={16} /> শুরু করার দুটো রাস্তা</div><h2>বড় কোনো প্রস্তুতির দরকার নেই</h2><p className="section-lead">নিচের যেকোনো একটি পথে আজই আপনার হিসাব গুছিয়ে নেওয়া শুরু করুন।</p><div className="ways-grid"><WayCard title="নিজে নিজে — ১৫ মিনিটে" steps={["মোবাইল নাম্বার দিয়ে লগইন", "ব্যবসার নাম, ধরন ও শাখা বসান", "পুরোনো খাতার বাকিগুলো তুলে ফেলুন", "পণ্যের তালিকা যোগ করুন — ব্যস, শুরু"]} cta={<CtaLink to={goToApp} className="btn-outline-doc">ফ্রি ট্রায়াল শুরু করুন <ArrowRight size={15} /></CtaLink>} /><WayCard title="আমাদের টিম করে দিক — একই দিনে" steps={["বুকিং দিন — ফোনে বা ফর্মে", "আমাদের এক্সপার্ট আপনার ব্যবসায় আসবেন", "পণ্য, কাস্টমার, সাপ্লায়ার, প্রাথমিক হিসাব — সব সেট করে দেবেন", "আপনাকে ও আপনার লোকজনকে হাতে-কলমে শিখিয়ে যাবেন"]} cta={<Link href="/cashBoi/contact?topic=booking" className="btn-outline-doc">সেটআপ বুকিং দিন <ArrowRight size={15} /></Link>} /></div></div></section>

      <section className="setup-band"><div className="section-inner setup-inner"><div><div className="section-tag light-tag">আমরা করে দিই</div><h2>পুরো বিজনেস সেটআপের দায়িত্ব আমাদের</h2><p>পাঁচ বছরের খাতা, শত শত কাস্টমারের বাকি, গুদামের মাল — সব একদিনে গুছিয়ে দিই। আপনার কাজ শুধু ব্যবসা দেখা।</p><p style={{ marginTop: 10, fontWeight: 700 }}>আমাদের দক্ষ টিম প্রতিদিন ১০০+ ব্যবসা ক্যাশবইয়ে সেটআপ করে থাকে। আপনার ব্যবসা এখনও কেন নয়?</p></div><div className="setup-list">{['ব্যবসার প্রোফাইল ও শাখা','পুরোনো বাকির খাতা','সাপ্লায়ারের দেনা','পণ্য ও স্টক','কর্মচারী একাউন্ট','হাতে-কলমে ট্রেনিং'].map((item) => <span key={item}><Check size={15} /> {item}</span>)}</div><Link href="/cashBoi/contact?topic=booking" className="btn-white">সেটআপ বুকিং দিন <ArrowRight size={17} /></Link></div></section>

      <section className="section audience-section"><div className="section-inner"><div className="section-tag">আপনার জন্য তৈরি</div><h2>ছোট ব্যবসার বড় স্বপ্ন</h2><p className="section-lead">মুদি, ফার্মেসি, হার্ডওয়্যার, ফ্যাশন, কৃষি, পাইকারি, রেস্টুরেন্ট বা সার্ভিস ব্যবসা — ক্যাশবই আপনার সঙ্গে বড় হবে।</p><div className="audience-list">{['মুদি ও ডিপার্টমেন্টাল স্টোর','ফার্মেসি','হার্ডওয়্যার ও ইলেকট্রিক','কাপড় ও কসমেটিক্স','কৃষি, সার ও বীজ','পাইকারি ও ডিস্ট্রিবিউশন','রেস্টুরেন্ট ও হোটেল','সার্ভিস ও ঠিকাদারি'].map((item) => <span key={item}><Store size={17} /> {item}</span>)}</div></div></section>

      <section className="section control-section"><div className="section-inner split-feature"><div><div className="section-tag">দুই ডিভাইসেই এক হিসাব</div><h2>যেখানেই থাকুন, ব্যবসা থাকুক নিয়ন্ত্রণে</h2><p className="section-lead">দোকানে বসে, অফিসে, বাড়িতে — কিংবা ব্যবসার কাজে বাইরে থাকলেও।</p><div className="control-points"><p><Smartphone size={19} /> <b>মোবাইল অ্যাপ</b> — দোকানে দাঁড়িয়ে দ্রুত এন্ট্রি, বাকি দেখা, রসিদ পাঠানো। নেট ছাড়াই।</p><p><Monitor size={19} /> <b>ওয়েব ভার্সন</b> — কম্পিউটারের বড় স্ক্রিনে বিস্তারিত রিপোর্ট, স্টক আপডেট, মাস শেষের হিসাব।</p></div></div><div className="control-visual"><Smartphone size={30} /><span className="control-sync"><i />দুটোতেই একই হিসাব<i /></span><Monitor size={30} /></div></div><p className="highlight-line" style={{ maxWidth: 1120, margin: '18px auto 0', padding: '0 1.5rem' }}>দোকানে কর্মচারী মোবাইলে এন্ট্রি করছেন, আপনি বাসায় কম্পিউটারে সেটা দেখছেন — একই সময়ে।</p></section>

      <section className="section problem-section know-section"><div className="section-inner narrow-copy"><div className="section-tag">আত্মজিজ্ঞাসা</div><h2>আপনার ব্যবসা সম্পর্কে আপনি কতটা জানেন?</h2><p>একজন সফল ব্যবসায়ী শুধু জানেন না আজ কত টাকা বিক্রি হয়েছে। তিনি জানতে চান —</p><ul className="know-list"><li>কোন পণ্য বেশি বিক্রি হচ্ছে?</li><li>কোথায় বেশি খরচ হচ্ছে?</li><li>কার কাছে কত পাওনা?</li><li>কোন সাপ্লায়ারকে কত দিতে হবে?</li><li><b>ব্যবসার প্রকৃত অবস্থাটা আসলে কী?</b></li></ul><p className="highlight-line">ব্যবসায় অনুমান দিয়ে সিদ্ধান্ত নেওয়া যায় — কিন্তু তথ্য দিয়ে সঠিক সিদ্ধান্ত নেওয়া যায়। ক্যাশবই আপনার ব্যবসার গুরুত্বপূর্ণ তথ্যগুলো গুছিয়ে দেখতে সাহায্য করে।</p></div></section>

      <section className="section why-section"><div className="section-inner"><div className="section-tag">কেন ক্যাশবই?</div><h2>জটিল হিসাবকে সহজভাবে সামলানোর জন্য তৈরি</h2><div className="why-grid"><Reason icon={<Sparkles />} title="সহজ" text="বাংলায় সব, বড় লেখা, কম বাটন — জটিল হিসাবও সহজে চালানো যায়।" /><Reason icon={<Zap />} title="দ্রুত" text="দৈনন্দিন লেনদেন কয়েক সেকেন্ডেই সংরক্ষণ। কাস্টমারকে দাঁড় করিয়ে রাখতে হয় না।" /><Reason icon={<LayoutGrid />} title="গোছানো" text="ব্যবসার সব গুরুত্বপূর্ণ তথ্য এক জায়গায়। খুঁজতে হয় না, চোখের সামনেই থাকে।" /><Reason icon={<ShieldCheck />} title="নির্ভরযোগ্য" text="নেট থাকুক বা না থাকুক, অ্যাপ চলে। হিসাব থেমে থাকে না।" /><Reason icon={<Handshake />} title="সহযোগিতাপূর্ণ" text="প্রয়োজনে আমাদের দক্ষ টিম আপনার ব্যবসায় গিয়ে সেটআপ করে দেবে। একা লড়তে হবে না।" /><Reason icon={<Building2 />} title="ব্যবসাবান্ধব" text="বিদেশি সফটওয়্যারের অনুবাদ নয় — বাংলাদেশের ব্যবসার বাস্তব প্রয়োজন মাথায় রেখেই তৈরি।" /></div></div></section>

      <section className="section trust-section"><div className="section-inner narrow-copy"><div className="section-tag"><LockKeyhole size={16} /> আপনার হিসাব, শুধুই আপনার</div><h2>নিরাপত্তা নিয়ে আপস নেই</h2><div className="security-grid"><p><ShieldCheck size={19} /> অনুমতি ছাড়া আপনার হিসাব কেউ দেখতে পাবে না, কারও কাছে বিক্রি করা হয় না।</p><p><LockKeyhole size={19} /> PIN লক দিয়ে অন্যের চোখ থেকে হিসাব আড়ালে রাখুন।</p><p><Database size={19} /> নেট ছাড়া চললে ডেটা আপনার ফোনেই থাকে, বাইরে যাওয়ার দরকার পড়ে না।</p><p><HelpCircle size={19} /> সমস্যা হলে বাংলায় ফোনে কথা বলুন — রোবট নয়, মানুষ ধরবে।</p></div></div></section>

      {testimonials?.length > 0 && (
        <div className="section testimonial-section">
          <div className="section-inner">
            <div className="section-tag">তারা আছেন ক্যাশবইয়ের সঙ্গে</div>
            <h2>হিসাবের ঝামেলা কমেছে, নিয়ন্ত্রণ বেড়েছে</h2>
            <div className="testi-grid" style={{ marginTop: 24 }}>
              {testimonials.map((t) => (
                <TestimonialCard key={t.id} {...t} />
              ))}
            </div>
          </div>
        </div>
      )}

      <PricingPreview />
      <section className="section faq-preview"><div className="section-inner narrow-copy"><div className="section-tag">প্রশ্ন আছে?</div><h2>শুরু করার আগে যা জানা দরকার</h2><div className="faq-preview-grid"><FaqItem q="ট্রায়াল শেষে টাকা কেটে নেবে?" a="না। কার্ড নেওয়াই হয় না, তাই আপনাআপনি টাকা কাটার সুযোগ নেই।" /><FaqItem q="সত্যিই কি পুরো অ্যাপ নেট ছাড়াই চলে?" a="হ্যাঁ। ব্যক্তিগত ও ব্যবসার হিসাব, বিক্রি, বাকি, খরচ, স্টক এবং রিপোর্ট অফলাইনে চলে।" /><FaqItem q="ফোন হারালে হিসাব কী হবে?" a="নতুন ফোনে একই নম্বর দিয়ে লগইন করলেই আপনার হিসাব ফিরে আসবে।" /></div></div></section>
      <div className="cta-banner doc-cta"><p className="cta-eyebrow">ব্যবসা পরিচালনার জন্য আপনাকে আরও বড় হতে হবে না। বরং ব্যবসাকে গুছিয়ে নিলেই বড় হওয়ার পথটা সহজ হয়।</p><h2>আজই আপনার ব্যবসার হিসাব গুছিয়ে নিন</h2><p>{TRIAL_DAYS_BN} দিন সম্পূর্ণ ফ্রি। কার্ড লাগবে না, লুকানো খরচ নেই।</p><div className="app-badges"><CtaLink to={goToApp} className="app-badge">ফ্রি ট্রায়াল শুরু করুন <ArrowRight size={17} /></CtaLink><Link href="/cashBoi/contact?topic=booking" className="app-badge secondary-badge">বিজনেস সেটআপ বুকিং দিন</Link></div></div>
    </main>
  );
}

function CtaLink({ to, className, children }) {
  if (/^https?:\/\//i.test(to)) {
    return <a href={to} className={className} target="_blank" rel="noopener noreferrer">{children}</a>;
  }
  return <Link href={to} className={className}>{children}</Link>;
}
function Problem({ icon, title, text }) { return <div className="problem-item"><span>{icon}</span><div><h3>{title}</h3><p>{text}</p></div></div>; }
function DocFeature({ icon, title, text }) { return <article className="doc-feature"><div className="doc-feature-icon">{icon}</div><h3>{title}</h3><p>{text}</p></article>; }
function WayCard({ title, steps, cta }) { return <div className="way-card"><h3>{title}</h3><ul className="way-steps">{steps.map((s, i) => <li key={s}><b>{i + 1}</b><span>{s}</span></li>)}</ul>{cta}</div>; }
function Reason({ icon, title, text }) { return <div className="why-item"><div className="why-icon">{icon}</div><h3>{title}</h3><p>{text}</p></div>; }
function PricingPreview() { return <section className="section pricing-preview"><div className="section-inner"><div className="section-tag">দাম ও প্ল্যান</div><h2>আগে ব্যবহার করে দেখুন, তারপর সিদ্ধান্ত নিন</h2><p className="section-lead">{TRIAL_DAYS_BN} দিন সম্পূর্ণ ফ্রি। কার্ড লাগবে না, আগাম টাকা দিতে হবে না।</p><div className="pricing-cards"><div className="price-card"><span>বেসিক</span><strong>৳ ২৯৯<small>/মাস</small></strong><p>একটি দোকানের জন্য</p><Link href="/packages">বিস্তারিত দেখুন <ArrowRight size={15} /></Link></div><div className="price-card featured-price"><span>বিজনেস <i>জনপ্রিয়</i></span><strong>৳ ৫৯৯<small>/মাস</small></strong><p>বাড়ন্ত ব্যবসার জন্য</p><Link href="/packages">বিস্তারিত দেখুন <ArrowRight size={15} /></Link></div><div className="price-card"><span>এন্টারপ্রাইজ</span><strong>কথা বলে ঠিক করুন</strong><p>বড় প্রতিষ্ঠান ও ডিস্ট্রিবিউটরের জন্য</p><Link href="/cashBoi/contact">যোগাযোগ করুন <ArrowRight size={15} /></Link></div></div></div></section>; }
function FaqItem({ q, a }) { return <div className="faq-preview-item"><h3>{q}</h3><p>{a}</p></div>; }
