import { useCashboiPath } from '../useCashboiPath';
import { useEffect, useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { Download, LogIn, Menu, X } from 'lucide-react';
import { useContent } from '../content/useContent';
import { PLAY_STORE_URL } from './Seo';

function menuPath(url) {
  return url.split(/[?#]/)[0].replace(/\/pricing$/, '/packages');
}

export default function Navbar({ siteSettings, scrolled: scrolledProp }) {
  const cashboiPath = useCashboiPath();
  const [open, setOpen] = useState(false);
  const [internalScrolled, setInternalScrolled] = useState(false);
  const { navbar } = useContent('global');
  const { url: currentUrl, props } = usePage();
  const activePath = menuPath(currentUrl);
  const layout = props?.cashboiLayout || {};
  const clientLoginUrl = layout.clientLoginUrl ?? siteSettings?.clientLoginUrl;
  const playUrl = layout.googlePlayUrl || siteSettings?.googlePlayUrl || PLAY_STORE_URL;

  const scrolled = scrolledProp !== undefined ? scrolledProp : internalScrolled;

  useEffect(() => { setOpen(false); }, [currentUrl]);
  useEffect(() => {
    if (scrolledProp !== undefined) return undefined;
    const onScroll = () => setInternalScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, [scrolledProp]);

  const rawLinks = layout.navLinks?.length ? layout.navLinks : (navbar.links || []);
  const links = rawLinks.filter((l) => l?.label && l?.url);

  return (
    <header className={`ws-nav${scrolled ? ' is-scrolled' : ''}`}>
      <div className="ws-container ws-nav-inner">
        <Link href={cashboiPath('/home')} className="ws-logo" aria-label={siteSettings?.siteNameBn || 'ক্যাশবই'}>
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
              const targetUrl = cashboiPath(l.url);
              const targetPath = menuPath(targetUrl);
              const isActive = activePath === targetPath || activePath.startsWith(targetPath + '/');
              return <Link key={l.url + l.label} href={targetUrl} className={isActive ? 'active' : ''} aria-current={isActive ? 'page' : undefined}>{l.label}</Link>;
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
