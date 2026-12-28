import { usePage } from '@inertiajs/react';
import { Mail, MapPin, Phone } from 'lucide-react';
import { FaFacebook, FaInstagram, FaLinkedin, FaTiktok, FaWhatsapp, FaXTwitter, FaYoutube } from 'react-icons/fa6';
import { toBn, useContent } from '../content/useContent';
import { toTelHref } from '../utils/phone';
import { SmartLink } from './site/ui';
import { PLAY_STORE_URL } from './Seo';

export function socialLinks(s) {
  if (!s) return [];
  return [
    s.facebookUrl && { href: s.facebookUrl, label: 'Facebook', Icon: FaFacebook },
    s.youtubeUrl && { href: s.youtubeUrl, label: 'YouTube', Icon: FaYoutube },
    s.instagramUrl && { href: s.instagramUrl, label: 'Instagram', Icon: FaInstagram },
    s.linkedinUrl && { href: s.linkedinUrl, label: 'LinkedIn', Icon: FaLinkedin },
    s.twitterUrl && { href: s.twitterUrl, label: 'X', Icon: FaXTwitter },
    s.tiktokUrl && { href: s.tiktokUrl, label: 'TikTok', Icon: FaTiktok },
    s.whatsappNumber && { href: `https://wa.me/${s.whatsappNumber.replace(/[^0-9]/g, '')}`, label: 'WhatsApp', Icon: FaWhatsapp },
  ].filter(Boolean);
}

export default function Footer({ siteSettings: s }) {
  const { footer, t } = useContent('global');
  const { props } = usePage();
  const layout = props?.cashboiLayout || {};
  const merged = { ...(s || {}), ...layout };
  const year = new Date().getFullYear();
  const playUrl = merged.googlePlayUrl || PLAY_STORE_URL;

  const groups = [];
  const rawFooterLinks = layout.footerLinks?.length ? layout.footerLinks : (footer.links || []);
  rawFooterLinks.forEach((l) => {
    if (!l?.label || !l?.url) return;
    const name = l.group || 'লিংক';
    let g = groups.find((x) => x.name === name);
    if (!g) { g = { name, links: [] }; groups.push(g); }
    g.links.push(l);
  });

  return (
    <footer className="ws-footer">
      <div className="ws-container">

        <div className="ws-footer-grid">
          <div className="ws-footer-brand">
            <img src={layout.footerLogo || '/logo.jpeg'} alt={layout.footerLogoAlt || 'ক্যাশবই (CashBoi)'} width="132" height="44" loading="lazy" />
            {merged.footerAboutBn && <p>{merged.footerAboutBn}</p>}
            <ul className="ws-footer-contact">
              {merged.phone && (
                <li>
                  <Phone size={15} />
                  <a href={toTelHref(merged.phone)}>
                    <span className="ws-phone-number">{toBn(merged.phone)}</span>
                  </a>
                </li>
              )}
              {merged.email && <li><Mail size={15} /> <a href={`mailto:${merged.email}`}>{merged.email}</a></li>}
              {merged.address && <li><MapPin size={15} /> <span>{merged.address}</span></li>}
            </ul>
            <div className="ws-social">
              {socialLinks(merged).map(({ href, label, Icon }) => (
                <a key={label} href={href} target="_blank" rel="noopener noreferrer" aria-label={label} title={label}><Icon /></a>
              ))}
            </div>
          </div>
          {groups.map((g) => (
            <div key={g.name}>
              <h4>{g.name}</h4>
              <ul className="ws-footer-links">
                {g.links.map((l) => <li key={l.url + l.label}><SmartLink to={l.url}>{l.label}</SmartLink></li>)}
              </ul>
            </div>
          ))}
        </div>

        <div className="ws-pay">
          <span>{layout.paymentLabel || 'পেমেন্ট'}</span>
          <img src={layout.paymentDesktopImage || '/eps/Footer-Desktop-Light-Version.png'} alt="EPS পেমেন্ট গেটওয়ে — বিকাশ, নগদ, রকেট ও কার্ড" className="desktop" />
          <img src={layout.paymentMobileImage || '/eps/Checkout-Page-Pay_with_EPS.png'} alt="EPS পেমেন্ট গেটওয়ে" className="mobile" />
        </div>

        <div className="ws-footer-bottom">
          <span>© {year} {layout.copyright || t(footer.copyright)}</span>
          <span>ওয়েবফন্ট — <a href="https://lipighor.com/" target="_blank" rel="noopener noreferrer">lipighor.com</a></span>
          <span>CashBoi — Accounting, Inventory, POS &amp; Money Manager App · <a href={playUrl} target="_blank" rel="noopener noreferrer">Google Play</a></span>
        </div>
      </div>
    </footer>
  );
}
