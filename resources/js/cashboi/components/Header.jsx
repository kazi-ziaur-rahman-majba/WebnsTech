import { useEffect, useState } from 'react';
import { usePage } from '@inertiajs/react';
import {
  FaEnvelope,
  FaFacebookF,
  FaInstagram,
  FaLinkedinIn,
  FaPhone,
  FaPinterestP,
  FaQuora,
  FaTiktok,
  FaWhatsapp,
  FaXTwitter,
  FaYoutube,
} from 'react-icons/fa6';
import Navbar from './Navbar';

function toTelHref(raw) {
  const bnToEn = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
  const normalized = String(raw || '').replace(/[০-৯]/g, (d) => bnToEn[d] ?? d);
  return `tel:${normalized.replace(/[^0-9+]/g, '')}`;
}

export default function Header({ siteSettings }) {
  const [scrolled, setScrolled] = useState(false);
  const { props } = usePage();
  const layout = props?.cashboiLayout || {};

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  const showTopBar = layout.showTopBar !== false;
  const topBarPhone = layout.topBarPhone ?? layout.phone ?? '';
  const topBarEmail = layout.topBarEmail ?? layout.email ?? '';
  const whatsappClean = String(layout.whatsappNumber || '').replace(/[^0-9]/g, '');

  const socialItems = [
    { key: 'linkedinUrl', url: layout.linkedinUrl, title: 'LinkedIn', cls: 'cb-social-linkedin', Icon: FaLinkedinIn },
    { key: 'facebookUrl', url: layout.facebookUrl, title: 'Facebook', cls: 'cb-social-facebook', Icon: FaFacebookF },
    { key: 'youtubeUrl', url: layout.youtubeUrl, title: 'YouTube', cls: 'cb-social-youtube', Icon: FaYoutube },
    { key: 'instagramUrl', url: layout.instagramUrl, title: 'Instagram', cls: 'cb-social-instagram', Icon: FaInstagram },
    { key: 'pinterestUrl', url: layout.pinterestUrl, title: 'Pinterest', cls: 'cb-social-pinterest', Icon: FaPinterestP },
    { key: 'twitterUrl', url: layout.twitterUrl, title: 'X (Twitter)', cls: 'cb-social-twitter', Icon: FaXTwitter },
    { key: 'quoraUrl', url: layout.quoraUrl, title: 'Quora', cls: 'cb-social-quora', Icon: FaQuora },
    { key: 'tiktokUrl', url: layout.tiktokUrl, title: 'TikTok', cls: 'cb-social-tiktok', Icon: FaTiktok },
    { key: 'whatsappNumber', url: whatsappClean ? `https://wa.me/${whatsappClean}` : '', title: 'WhatsApp', cls: 'cb-social-whatsapp', Icon: FaWhatsapp },
  ].filter((item) => item.url && String(item.url).trim() !== '');

  const hasTopBarContent = showTopBar && (topBarPhone || topBarEmail || socialItems.length > 0);

  return (
    <div className={`ws-header-wrap${scrolled ? ' is-scrolled' : ''}`}>
      {hasTopBarContent && (
        <div className="ws-topbar">
          <div className="ws-container ws-topbar-inner">
            <div className="ws-topbar-contact">
              {topBarPhone && (
                <a href={toTelHref(topBarPhone)} className="ws-topbar-link">
                  <span className="ws-topbar-icon-badge" aria-hidden="true">
                    <FaPhone />
                  </span>
                  <span>{topBarPhone}</span>
                </a>
              )}
              {topBarEmail && (
                <a href={`mailto:${topBarEmail}`} className="ws-topbar-link">
                  <span className="ws-topbar-icon-badge" aria-hidden="true">
                    <FaEnvelope />
                  </span>
                  <span>{topBarEmail}</span>
                </a>
              )}
            </div>
            {socialItems.length > 0 && (
              <div className="ws-topbar-social">
                {socialItems.map(({ key, url, title, cls, Icon }) => (
                  <a
                    key={key}
                    href={url}
                    target="_blank"
                    rel="noopener noreferrer"
                    className={`ws-topbar-social-circle ${cls}`}
                    title={title}
                    aria-label={title}
                  >
                    <Icon aria-hidden="true" />
                  </a>
                ))}
              </div>
            )}
          </div>
        </div>
      )}

      <Navbar siteSettings={siteSettings} scrolled={scrolled} />
    </div>
  );
}
