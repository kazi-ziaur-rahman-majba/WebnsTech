import { useEffect, useState } from 'react';

import {
  FaFacebook, FaInstagram, FaThreads, FaLinkedin, FaXTwitter,
  FaYoutube, FaTiktok, FaPinterest, FaQuora, FaWhatsapp,
} from 'react-icons/fa6';
import { publicApi, withFallback } from '../../cashboi/api';
import { FALLBACK_CONTACT } from '../../cashboi/data/fallbackContent';
import Seo from '../../cashboi/components/Seo';

const BOOKING_SUBJECT = 'বিজনেস সেটআপ বুকিং';
const SUBJECTS = ['সাধারণ জিজ্ঞাসা', BOOKING_SUBJECT, 'প্রযুক্তিগত সমস্যা', 'ফিচার অনুরোধ', 'সহযোগিতা', 'অন্যান্য'];
const CONTACT_INFO_PATTERN = /^(?:[A-Za-z0-9.!#$%&'*+/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+|01[3-9]\d{8}|\+?8801[3-9]\d{8})$/;
const EMPTY_BOOKING = { businessName: '', businessType: '', area: '', branches: '', preferredTime: '' };

export default function Contact() {
  const searchParams = new URLSearchParams(typeof window !== 'undefined' ? window.location.search : '');
  const [data, setData] = useState(FALLBACK_CONTACT);
  const [form, setForm] = useState({
    name: '', contactInfo: '',
    subject: searchParams.get('topic') === 'booking' ? BOOKING_SUBJECT : SUBJECTS[0],
    message: '',
  });
  const [booking, setBooking] = useState(EMPTY_BOOKING);
  const [status, setStatus] = useState(null); // null | 'sending' | 'sent' | 'error'

  useEffect(() => {
    withFallback(() => publicApi.contact(), FALLBACK_CONTACT).then(setData);
  }, []);

  const isBooking = form.subject === BOOKING_SUBJECT;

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
      await publicApi.sendContactMessage({ ...form, message });
      setStatus('sent');
      setForm({ name: '', contactInfo: '', subject: SUBJECTS[0], message: '' });
      setBooking(EMPTY_BOOKING);
    } catch (err) {
      setStatus('error');
    }
  }

  const { hero, siteSettings } = data;

  return (
    <div className="page-contact">
      <Seo
        title="যোগাযোগ"
        description="ক্যাশবই সম্পর্কে প্রশ্ন বা ব্যবসা সেটআপ বুকিং করতে আমাদের সাথে যোগাযোগ করুন।"
        path="/contact"
      />
      {hero && (
        <div className="page-hero" style={{ background: 'linear-gradient(135deg,var(--navy) 0%,var(--teal) 100%)' }}>
          <h1>{hero.title}</h1>
          <p>{hero.subtitle}</p>
        </div>
      )}

      <div className="section">
        <div className="section-inner">
          <div className="contact-grid">
            <div className="contact-panel">
              <div className="section-tag">বার্তা পাঠান</div>
              <h2 style={{ marginBottom: 20 }}>আমাদের লিখুন</h2>
              <form className="contact-form" onSubmit={handleSubmit}>
                <div>
                  <label>আপনার নাম *</label>
                  <input
                    type="text" required placeholder="যেমন: মোহাম্মদ রাকিব"
                    value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })}
                  />
                </div>
                <div>
                  <label>ইমেইল বা মোবাইল নম্বর *</label>
                  <input
                    type="text" required pattern={CONTACT_INFO_PATTERN.source} title="সঠিক ইমেইল বা বাংলাদেশি মোবাইল নম্বর দিন" placeholder="example@email.com বা 01XXXXXXXXX"
                    value={form.contactInfo} onChange={(e) => setForm({ ...form, contactInfo: e.target.value })}
                  />
                </div>
                <div>
                  <label>বিষয়</label>
                  <select value={form.subject} onChange={(e) => setForm({ ...form, subject: e.target.value })}>
                    {SUBJECTS.map((s) => <option key={s} value={s}>{s}</option>)}
                  </select>
                </div>
                {isBooking && (
                  <>
                    <div>
                      <label>ব্যবসার নাম</label>
                      <input
                        type="text" placeholder="যেমন: রহমান স্টোর"
                        value={booking.businessName} onChange={(e) => setBooking({ ...booking, businessName: e.target.value })}
                      />
                    </div>
                    <div>
                      <label>ব্যবসার ধরন</label>
                      <input
                        type="text" placeholder="যেমন: মুদি দোকান, ফার্মেসি, পাইকারি"
                        value={booking.businessType} onChange={(e) => setBooking({ ...booking, businessType: e.target.value })}
                      />
                    </div>
                    <div>
                      <label>জেলা/এলাকা</label>
                      <input
                        type="text" placeholder="যেমন: ঢাকা, মিরপুর"
                        value={booking.area} onChange={(e) => setBooking({ ...booking, area: e.target.value })}
                      />
                    </div>
                    <div>
                      <label>শাখার সংখ্যা</label>
                      <input
                        type="text" placeholder="যেমন: ১"
                        value={booking.branches} onChange={(e) => setBooking({ ...booking, branches: e.target.value })}
                      />
                    </div>
                    <div>
                      <label>পছন্দের তারিখ ও সময়</label>
                      <input
                        type="text" placeholder="যেমন: আগামী শুক্রবার, বিকেলে"
                        value={booking.preferredTime} onChange={(e) => setBooking({ ...booking, preferredTime: e.target.value })}
                      />
                    </div>
                  </>
                )}
                <div>
                  <label>বার্তা {isBooking ? '' : '*'}</label>
                  <textarea
                    required={!isBooking} placeholder={isBooking ? 'অতিরিক্ত কিছু জানানোর থাকলে লিখুন (ঐচ্ছিক)' : 'আপনার বার্তা এখানে লিখুন...'}
                    value={form.message} onChange={(e) => setForm({ ...form, message: e.target.value })}
                  />
                </div>
                <button className="form-submit" type="submit" disabled={status === 'sending'}>
                  {status === 'sending' ? 'পাঠানো হচ্ছে...' : isBooking ? 'বুকিং জমা দিন →' : 'বার্তা পাঠান →'}
                </button>
                {status === 'sent' && <p style={{ color: '#0D7C8F', fontSize: 13 }}>আপনার বার্তা পাঠানো হয়েছে। ধন্যবাদ!</p>}
                {status === 'invalid-contact' && <p className="error-text">সঠিক ইমেইল বা বাংলাদেশি মোবাইল নম্বর দিন।</p>}
                {status === 'error' && <p className="error-text">দুঃখিত, বার্তা পাঠানো যায়নি। আবার চেষ্টা করুন।</p>}
              </form>
            </div>
            <div className="contact-panel">
              <div className="section-tag">যোগাযোগের তথ্য</div>
              <h2 style={{ marginBottom: 20 }}>সরাসরি কথা বলুন</h2>
              <div className="contact-info">
                <div className="info-item">
                  <div className="info-icon">📍</div>
                  <div><div className="info-label">ঠিকানা</div><div className="info-val">{siteSettings?.address}</div></div>
                </div>
                <div className="info-item">
                  <div className="info-icon">📧</div>
                  <div><div className="info-label">ইমেইল</div><div className="info-val">{siteSettings?.email}</div></div>
                </div>
                <div className="info-item">
                  <div className="info-icon">📱</div>
                  <div><div className="info-label">মোবাইল</div><div className="info-val">{siteSettings?.phone}</div></div>
                </div>
                <div className="info-item">
                  <div className="info-icon">⏰</div>
                  <div><div className="info-label">সাপোর্ট সময়</div><div className="info-val">{siteSettings?.supportHours}</div></div>
                </div>
                <div className="info-item">
                  <div className="info-icon">💬</div>
                  <div>
                    <div className="info-label">সামাজিক মাধ্যম</div>
                    <div className="social-links">
                      {siteSettings?.facebookUrl && (
                        <a href={siteSettings.facebookUrl} target="_blank" rel="noopener noreferrer" className="social-chip facebook">
                          <FaFacebook /> ফেসবুক পেজ
                        </a>
                      )}
                      {siteSettings?.facebookGroupUrl && (
                        <a href={siteSettings.facebookGroupUrl} target="_blank" rel="noopener noreferrer" className="social-chip facebook">
                          <FaFacebook /> ফেসবুক গ্রুপ
                        </a>
                      )}
                      {siteSettings?.instagramUrl && (
                        <a href={siteSettings.instagramUrl} target="_blank" rel="noopener noreferrer" className="social-chip instagram">
                          <FaInstagram /> ইনস্টাগ্রাম
                        </a>
                      )}
                      {siteSettings?.threadsUrl && (
                        <a href={siteSettings.threadsUrl} target="_blank" rel="noopener noreferrer" className="social-chip threads">
                          <FaThreads /> থ্রেডস
                        </a>
                      )}
                      {siteSettings?.linkedinUrl && (
                        <a href={siteSettings.linkedinUrl} target="_blank" rel="noopener noreferrer" className="social-chip linkedin">
                          <FaLinkedin /> লিঙ্কডইন
                        </a>
                      )}
                      {siteSettings?.twitterUrl && (
                        <a href={siteSettings.twitterUrl} target="_blank" rel="noopener noreferrer" className="social-chip x-twitter">
                          <FaXTwitter /> এক্স (X)
                        </a>
                      )}
                      {siteSettings?.youtubeUrl && (
                        <a href={siteSettings.youtubeUrl} target="_blank" rel="noopener noreferrer" className="social-chip youtube">
                          <FaYoutube /> ইউটিউব
                        </a>
                      )}
                      {siteSettings?.tiktokUrl && (
                        <a href={siteSettings.tiktokUrl} target="_blank" rel="noopener noreferrer" className="social-chip tiktok">
                          <FaTiktok /> টিকটক
                        </a>
                      )}
                      {siteSettings?.pinterestUrl && (
                        <a href={siteSettings.pinterestUrl} target="_blank" rel="noopener noreferrer" className="social-chip pinterest">
                          <FaPinterest /> পিনটারেস্ট
                        </a>
                      )}
                      {siteSettings?.quoraUrl && (
                        <a href={siteSettings.quoraUrl} target="_blank" rel="noopener noreferrer" className="social-chip quora">
                          <FaQuora /> কোরা
                        </a>
                      )}
                      {siteSettings?.whatsappNumber && (
                        <a
                          href={`https://wa.me/${siteSettings.whatsappNumber.replace(/[^0-9]/g, '')}`}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="social-chip whatsapp"
                        >
                          <FaWhatsapp /> হোয়াটসঅ্যাপ
                        </a>
                      )}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
