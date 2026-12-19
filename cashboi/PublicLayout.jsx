import { useEffect, useState } from 'react';
import { Outlet, useLocation } from 'react-router-dom';
import Navbar from './components/Navbar';
import Footer from './components/Footer';
import ChatWidget from './components/ChatWidget';
import ScrollToTopButton from './components/ScrollToTopButton';
import { publicApi, withFallback } from './api';
import { FALLBACK_SITE_SETTINGS } from './data/fallbackContent';
import { getOrCreateVisitorSessionId } from './utils/visitorSession';

export default function PublicLayout() {
  const [siteSettings, setSiteSettings] = useState(FALLBACK_SITE_SETTINGS);
  const location = useLocation();

  useEffect(() => {
    withFallback(() => publicApi.siteSettings(), FALLBACK_SITE_SETTINGS).then(setSiteSettings);
  }, []);

  useEffect(() => {
    if (!siteSettings?.googleSiteVerification) return;
    let tag = document.querySelector('meta[name="google-site-verification"]');
    if (!tag) {
      tag = document.createElement('meta');
      tag.setAttribute('name', 'google-site-verification');
      document.head.appendChild(tag);
    }
    tag.setAttribute('content', siteSettings.googleSiteVerification);
  }, [siteSettings]);

  useEffect(() => {
    const gaId = siteSettings?.googleAnalyticsId;
    if (!gaId || document.querySelector('script[data-ga-loader]')) return;

    const script = document.createElement('script');
    script.async = true;
    script.dataset.gaLoader = gaId;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${gaId}`;
    document.head.appendChild(script);

    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    // Page views are sent manually below so SPA route changes are tracked too.
    window.gtag('config', gaId, { send_page_view: false });
  }, [siteSettings]);

  useEffect(() => {
    if (!siteSettings?.googleAnalyticsId || typeof window.gtag !== 'function') return;
    window.gtag('event', 'page_view', {
      page_path: location.pathname + location.search,
      page_location: window.location.href,
      page_title: document.title,
    });
  }, [location.pathname, location.search, siteSettings]);

  useEffect(() => {
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    publicApi
      .logVisit({
        path: location.pathname,
        referrer: document.referrer || '',
        sessionId: getOrCreateVisitorSessionId(),
      })
      .catch(() => {});
  }, [location.pathname]);

  return (
    <>
      <Navbar siteSettings={siteSettings} />
      <Outlet />
      <Footer siteSettings={siteSettings} />
      <ChatWidget />
      <ScrollToTopButton />
    </>
  );
}
