import { useEffect, useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { Download, LogIn, Menu, X } from 'lucide-react';
import { useContent } from '../content/useContent';
import { PLAY_STORE_URL } from './Seo';

const toCashBoiPath = (url) => {
  if (!url || /^https?:/i.test(url) || url.startsWith('#') || url.startsWith('/cashBoi')) return url;
  if (url === '/') return '/cashBoi/home';
  return `/cashBoi${url.startsWith('/') ? url : '/' + url}`;
};

export default function Navbar({ siteSettings }) {
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const { navbar } = useContent('global');
  const { url: currentUrl, props } = usePage();
  const layout = props?.cashboiLayout || {};
  const clientLoginUrl = layout.clientLoginUrl ?? siteSettings?.clientLoginUrl;
  const playUrl = layout.googlePlayUrl || siteSettings?.googlePlayUrl || PLAY_STORE_URL;

  useEffect(() => { setOpen(false); }, [currentUrl]);
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  const rawLinks = layout.navLinks?.length ? layout.navLinks : (navbar.links || []);
  const links = rawLinks.filter((l) => l?.label && l?.url);

  return (
    <header className={`ws-nav${scrolled ? ' is-scrolled' : ''}`}>
      <div className="ws-container ws-nav-inner">
        <Link href="/cashBoi/home" className="ws-logo" aria-label={siteSettings?.siteNameBn || 'ক্যাশবই'}>
          <img src={layout.headerLogo || '/logo.jpeg'} alt={layout.headerLogoAlt || 'ক্যাশবই (CashBoi) লোগো'} width="120" height="40" />
        </Link>

        <button className="ws-nav-toggle" type="button" aria-expanded={open} aria-label="মেনু" onClick={() => setOpen((v) => !v)}>
          {open ? <X size={20} /> : <Menu size={20} />}
        </button>

        <div className={`ws-nav-menu${open ? ' open' : ''}`}>
          <nav aria-label="প্রধান মেনু">
            {links.map((l) => {
              if (/^https?:/i.test(l.url)) {
                return <a key={l.url + l.label} href={l.url} target="_blank" rel="noopener noreferrer">{l.label}</a>;
              }
              const targetUrl = toCashBoiPath(l.url);
              const isActive = targetUrl === '/cashBoi/home' ? currentUrl === '/cashBoi/home' || currentUrl === '/cashBoi' : currentUrl.startsWith(targetUrl);
              return <Link key={l.url + l.label} href={targetUrl} className={isActive ? 'active' : ''}>{l.label}</Link>;
            })}
          </nav>
          <div className="ws-nav-actions">
            {clientLoginUrl && (
              <a href={clientLoginUrl} target="_blank" rel="noopener noreferrer" className="ws-btn ws-btn--outline ws-btn--sm">
                <LogIn size={16} /> {layout.loginText || navbar.loginText || 'লগইন'}
              </a>
            )}
            <a href={playUrl} target="_blank" rel="noopener noreferrer" className="ws-btn ws-btn--primary ws-btn--sm">
              <Download size={16} /> {layout.ctaText || navbar.ctaText || 'ফ্রি ডাউনলোড'}
            </a>
          </div>
        </div>
      </div>
    </header>
  );
}
