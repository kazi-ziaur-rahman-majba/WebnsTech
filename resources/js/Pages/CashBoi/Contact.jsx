import { useEffect, useMemo, useState } from 'react';

import { Clock, Mail, MapPin, Phone, Send } from 'lucide-react';
import { FaFacebook, FaInstagram, FaLinkedin, FaPinterest, FaQuora, FaThreads, FaTiktok, FaWhatsapp, FaXTwitter, FaYoutube } from 'react-icons/fa6';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_CONTACT } from '../../cashboi/data/fallbackContent';
import Seo from '../../cashboi/components/Seo';
import { useContent } from '../../cashboi/content/useContent';
import { PageHero } from '../../cashboi/components/site/ui';
import '../../cashboi/blog.css';

const CONTACT_INFO_PATTERN = /^(?:[A-Za-z0-9.!#$%&'*+/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+|01[3-9]\d{8}|\+?8801[3-9]\d{8})$/;
const EMPTY_BOOKING = { businessName: '', businessType: '', area: '', branches: '', preferredTime: '' };
const isBookingSubject = (s) => /বুকিং|booking/i.test(String(s || ''));

export default function Contact() {
  const searchParams = typeof window !== 'undefined' ? new URLSearchParams(window.location.search) : new URLSearchParams();
  const [data, setData] = useState(() => cachedOr('/cms/api/public/contact', FALLBACK_CONTACT));
  const c = useContent('contact');
  const { t } = c;
  const subjects = useMemo(() => (c.form.subjects || []).filter(Boolean), [c.form.subjects]);
  const bookingSubject = subjects.find(isBookingSubject) || 'বিজনেস সেটআপ বুকিং';
  const wantsBooking = searchParams.get('topic') === 'booking';

  const [form, setForm] = useState({ name: '', contactInfo: '', subject: '', message: '' });
  const [booking, setBooking] = useState(EMPTY_BOOKING);
  const [status, setStatus] = useState(null); // null | sending | sent | error | invalid-contact

  useEffect(() => {
    withFallback(() => publicApi.contact(), FALLBACK_CONTACT).then(setData);
  }, []);

  const subject = form.subject || (wantsBooking ? bookingSubject : subjects[0] || '');
  const isBooking = isBookingSubject(subject);
  const set = (k, v) => setForm((f) => ({ ...f, [k]: v }));
  const setB = (k, v) => setBooking((b) => ({ ...b, [k]: v }));

  async function handleSubmit(e) {
    e.preventDefault();
    if (!CONTACT_INFO_PATTERN.test(form.contactInfo.trim())) {
      setStatus('invalid-contact');
      return;
    }
    setStatus('sending');
    try {
      let message = form.message;
      if (isBooking) {
        const lines = [
          booking.businessName && `ব্যবসার নাম: ${booking.businessName}`,
          booking.businessType && `ব্যবসার ধরন: ${booking.businessType}`,
          booking.area && `জেলা/এলাকা: ${booking.area}`,
          booking.branches && `শাখার সংখ্যা: ${booking.branches}`,
          booking.preferredTime && `পছন্দের তারিখ ও সময়: ${booking.preferredTime}`,
        ].filter(Boolean);
        message = [lines.join('\n'), form.message].filter(Boolean).join('\n\n');
      }
      await publicApi.sendContactMessage({ ...form, subject, message });
      setStatus('sent');
      setForm({ name: '', contactInfo: '', subject: '', message: '' });
      setBooking(EMPTY_BOOKING);
    } catch {
      setStatus('error');
    }
  }

  const { hero, siteSettings: s } = data;
  const social = [
    s?.facebookUrl && { href: s.facebookUrl, label: 'ফেসবুক পেজ', Icon: FaFacebook },
    s?.facebookGroupUrl && { href: s.facebookGroupUrl, label: 'ফেসবুক গ্রুপ', Icon: FaFacebook },
    s?.youtubeUrl && { href: s.youtubeUrl, label: 'ইউটিউব', Icon: FaYoutube },
    s?.instagramUrl && { href: s.instagramUrl, label: 'ইনস্টাগ্রাম', Icon: FaInstagram },
    s?.threadsUrl && { href: s.threadsUrl, label: 'থ্রেডস', Icon: FaThreads },
    s?.linkedinUrl && { href: s.linkedinUrl, label: 'লিঙ্কডইন', Icon: FaLinkedin },
    s?.twitterUrl && { href: s.twitterUrl, label: 'এক্স', Icon: FaXTwitter },
    s?.tiktokUrl && { href: s.tiktokUrl, label: 'টিকটক', Icon: FaTiktok },
    s?.pinterestUrl && { href: s.pinterestUrl, label: 'পিনটারেস্ট', Icon: FaPinterest },
    s?.quoraUrl && { href: s.quoraUrl, label: 'কোরা', Icon: FaQuora },
    s?.whatsappNumber && { href: `https://wa.me/${s.whatsappNumber.replace(/[^0-9]/g, '')}`, label: 'হোয়াটসঅ্যাপ', Icon: FaWhatsapp },
  ].filter(Boolean);

  return (
    <main className="ws-content cb-contact">
      <Seo title={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/contact" />
      <PageHero icon={Mail} tag="যোগাযোগ" title={hero?.title || 'আমাদের সাথে যোগাযোগ করুন'} subtitle={hero?.subtitle} />

      <section className="ws-section">
        <div className="ws-container ws-contact">
          <div className="ws-form-card">
            <span className="ws-eyebrow">{c.form.tag}</span>
            <h2>{c.form.title}</h2>
            <form className="ws-form" onSubmit={handleSubmit}>
              <div className="ws-field">
                <label htmlFor="c-name">আপনার নাম *</label>
                <input id="c-name" type="text" required placeholder="যেমন: মোহাম্মদ রাকিব" value={form.name} onChange={(e) => set('name', e.target.value)} />
              </div>
              <div className="ws-field">
                <label htmlFor="c-contact">ইমেইল বা মোবাইল নম্বর *</label>
                <input id="c-contact" type="text" required placeholder="01XXXXXXXXX বা example@email.com" value={form.contactInfo} onChange={(e) => set('contactInfo', e.target.value)} />
              </div>
              <div className="ws-field ws-field--full">
                <label htmlFor="c-subject">বিষয়</label>
                <select id="c-subject" value={subject} onChange={(e) => set('subject', e.target.value)}>
                  {subjects.map((x) => <option key={x} value={x}>{x}</option>)}
                </select>
              </div>

              {isBooking && (
                <div className="ws-booking">
                  <b>সেটআপ বুকিংয়ের তথ্য</b>
                  <div className="ws-field"><label htmlFor="b-name">ব্যবসার নাম</label><input id="b-name" type="text" placeholder="যেমন: রহমান স্টোর" value={booking.businessName} onChange={(e) => setB('businessName', e.target.value)} /></div>
                  <div className="ws-field"><label htmlFor="b-type">ব্যবসার ধরন</label><input id="b-type" type="text" placeholder="যেমন: মুদি দোকান, ফার্মেসি" value={booking.businessType} onChange={(e) => setB('businessType', e.target.value)} /></div>
                  <div className="ws-field"><label htmlFor="b-area">জেলা/এলাকা</label><input id="b-area" type="text" placeholder="যেমন: ঢাকা, মিরপুর" value={booking.area} onChange={(e) => setB('area', e.target.value)} /></div>
                  <div className="ws-field"><label htmlFor="b-br">শাখার সংখ্যা</label><input id="b-br" type="text" placeholder="যেমন: ১" value={booking.branches} onChange={(e) => setB('branches', e.target.value)} /></div>
                  <div className="ws-field ws-field--full"><label htmlFor="b-time">পছন্দের তারিখ ও সময়</label><input id="b-time" type="text" placeholder="যেমন: আগামী শুক্রবার, বিকেলে" value={booking.preferredTime} onChange={(e) => setB('preferredTime', e.target.value)} /></div>
                </div>
              )}

              <div className="ws-field ws-field--full">
                <label htmlFor="c-msg">বার্তা {isBooking ? '(ঐচ্ছিক)' : '*'}</label>
                <textarea id="c-msg" required={!isBooking} placeholder={isBooking ? 'অতিরিক্ত কিছু জানানোর থাকলে লিখুন' : 'আপনার বার্তা এখানে লিখুন...'} value={form.message} onChange={(e) => set('message', e.target.value)} />
              </div>

              {status === 'sent' && <p className="ws-alert ws-alert--ok">{c.form.success}</p>}
              {status === 'invalid-contact' && <p className="ws-alert ws-alert--err">সঠিক ইমেইল বা বাংলাদেশি মোবাইল নম্বর দিন।</p>}
              {status === 'error' && <p className="ws-alert ws-alert--err">দুঃখিত, বার্তা পাঠানো যায়নি। আবার চেষ্টা করুন।</p>}

              <div className="ws-field--full">
                <button className="ws-btn ws-btn--primary" type="submit" disabled={status === 'sending'}>
                  <Send size={17} /> {status === 'sending' ? 'পাঠানো হচ্ছে...' : isBooking ? 'বুকিং জমা দিন' : 'বার্তা পাঠান'}
                </button>
              </div>
            </form>
          </div>

          <aside className="ws-info-card">
            <span className="ws-eyebrow">{c.form.infoTag}</span>
            <h2>{c.form.infoTitle}</h2>
            <ul className="ws-info">
              {s?.phone && <li><span><Phone size={18} /></span><div><small>মোবাইল</small><a href={`tel:${s.phone.replace(/[^+0-9]/g, '')}`}>{s.phone}</a></div></li>}
              {s?.email && <li><span><Mail size={18} /></span><div><small>ইমেইল</small><a href={`mailto:${s.email}`}>{s.email}</a></div></li>}
              {s?.supportHours && <li><span><Clock size={18} /></span><div><small>সাপোর্ট সময়</small><b>{s.supportHours}</b></div></li>}
              {s?.address && <li><span><MapPin size={18} /></span><div><small>ঠিকানা</small><b>{s.address}</b></div></li>}
            </ul>
            {social.length > 0 && (
              <div className="ws-social">
                {social.map(({ href, label, Icon }) => <a key={label} href={href} target="_blank" rel="noopener noreferrer" aria-label={label} title={label}><Icon /></a>)}
              </div>
            )}
          </aside>
        </div>
      </section>
    </main>
  );
}
