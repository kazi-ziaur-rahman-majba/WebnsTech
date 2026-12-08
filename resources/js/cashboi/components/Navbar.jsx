import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';

const links = [
  { to: '/cashBoi/home', label: 'হোম', end: true },
  { to: '/cashBoi/personal', label: 'পার্সোনাল' },
  { to: '/cashBoi/business', label: 'বিজনেস' },
  { to: '/cashBoi/packages', label: 'প্যাকেজ' },
  { to: '/cashBoi/blog', label: 'ব্লগ' },
  { to: '/cashBoi/contact', label: 'যোগাযোগ' },
];

export default function Navbar({ siteSettings }) {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const clientLoginUrl = siteSettings?.clientLoginUrl;

  const closeMenu = () => setMobileMenuOpen(false);

  return (
    <nav className="main-nav">
      <div className="nav-inner">
        <Link href="/cashBoi/home" className="logo" aria-label="ক্যাশবই" onClick={closeMenu}>
          <div className="logo-mark">
            <img src="/logo.jpeg" alt="" className="logo-image" />
          </div>
        </Link>

        <button
          className="nav-toggle"
          type="button"
          aria-expanded={mobileMenuOpen}
          aria-label="নেভিগেশন টগল করুন"
          onClick={() => setMobileMenuOpen((open) => !open)}
        >
          <span />
          <span />
          <span />
        </button>

        <div className={`nav-links ${mobileMenuOpen ? 'open' : ''}`}>
          {links.map((l) => (
            <Link
              key={l.to}
              href={l.to}
              end={l.end}
              className={({ isActive }) => (isActive ? 'active' : '')}
              onClick={closeMenu}
            >
              {l.label}
            </Link>
          ))}
          {clientLoginUrl && (
            <a
              href={clientLoginUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="nav-client-login"
              onClick={closeMenu}
            >
              ক্লায়েন্ট লগইন
            </a>
          )}
          <a
            href="https://play.google.com/store/apps/details?id=com.webnstech.cashboi"
            target="_blank"
            rel="noopener noreferrer"
            className="nav-cta"
            onClick={closeMenu}
          >
            ফ্রি ডাউনলোড
          </a>
        </div>
      </div>
    </nav>
  );
}
