import { Link } from '@inertiajs/react';

export default function Footer({ siteSettings }) {
  const year = new Date().getFullYear();
  return (
    <footer>
      <div className="footer-inner">
        <div className="footer-pay-row">
          <div className="pay-inner">
            <span className="pay-label">পেমেন্ট গেটওয়ে</span>
            <img src="/eps/Footer-Desktop-Light-Version.png" alt="payment gateways" className="pay-banner desktop" />
            <img src="/eps/Checkout-Page-Pay_with_EPS.png" alt="payment gateways" className="pay-banner mobile" />
          </div>
        </div>

        <div className="footer-grid">
          <div className="footer-brand">
            <div style={{ display: 'flex', alignItems: 'center', gap: 10, marginBottom: 10 }}>
              <img
                src="/cash-boi-logo.png"
                alt="ক্যাশবই"
                style={{ width: 38, height: 38, objectFit: 'contain', borderRadius: 10, display: 'block' }}
              />
              <span style={{ color: '#fff', fontSize: 18, fontWeight: 700 }}>{siteSettings?.siteNameBn || 'ক্যাশবই'}</span>
            </div>
            <p>{siteSettings?.footerAboutBn}</p>
          </div>
          <div>
            <h4>প্রোডাক্ট</h4>
            <ul>
              <li><Link href="/cashBoi/business">ফিচার</Link></li>
              <li><Link href="/packages">দাম ও প্ল্যান</Link></li>
              <li>
                <a href={siteSettings?.googlePlayUrl || '#'} target="_blank" rel="noopener noreferrer">ডাউনলোড</a>
              </li>
              {siteSettings?.clientLoginUrl && (
                <li><a href={siteSettings.clientLoginUrl} target="_blank" rel="noopener noreferrer">ওয়েব লগইন</a></li>
              )}
            </ul>
          </div>
          <div>
            <h4>সার্ভিস</h4>
            <ul>
              <li><Link href="/contact?topic=booking">বিজনেস সেটআপ</Link></li>
              <li><Link href="/support-center">সাপোর্ট</Link></li>
              <li><Link href="/faq">সচরাচর জিজ্ঞাসা</Link></li>
              <li><Link href="/feature-requests">ফিচার অনুরোধ</Link></li>
              <li><Link href="/cashBoi/contact">যোগাযোগ</Link></li>
            </ul>
          </div>
          <div>
            <h4>কোম্পানি</h4>
            <ul>
              <li><Link href="/cashBoi/home">হোম</Link></li>
              <li><Link href="/cashBoi/personal">পার্সোনাল</Link></li>
              <li><Link href="/cashBoi/blog">ব্লগ</Link></li>
            </ul>
          </div>
          <div>
            <h4>আইনি</h4>
            <ul>
              <li><Link href="/privacy-policy">প্রাইভেসি পলিসি</Link></li>
              <li><Link href="/refund-policy">রিফান্ড নীতি</Link></li>
              <li><Link href="/referral-terms">রিসেলার শর্তাবলী</Link></li>
            </ul>
          </div>
        </div>

        <div className="footer-bottom">
          <span>© {year} WEBNS Technology Ltd. সর্বস্বত্ব সংরক্ষিত।</span>
        </div>
      </div>
    </footer>
  );
}
