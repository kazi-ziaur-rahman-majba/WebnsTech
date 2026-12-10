import { useEffect, useState } from 'react';
import { usePage } from '@inertiajs/react';
import '../cashboi/cashboi.css';
import '../cashboi/site.css';
import Navbar from '../cashboi/components/Navbar';
import Footer from '../cashboi/components/Footer';
import ChatWidget from '../cashboi/components/ChatWidget';
import ScrollToTopButton from '../cashboi/components/ScrollToTopButton';
import { ToastProvider } from '../cashboi/components/ToastProvider';
import { publicApi, withFallback, cachedOr } from '../cashboi/api';
import { FALLBACK_SITE_SETTINGS } from '../cashboi/data/fallbackContent';
import { getOrCreateVisitorSessionId } from '../cashboi/utils/visitorSession';

export default function CashBoiLayout({ children }) {
  const [siteSettings, setSiteSettings] = useState(() => cachedOr('/cms/api/public/site-settings', FALLBACK_SITE_SETTINGS));
  const { url } = usePage();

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
      page_path: url,
      page_location: window.location.href,
      page_title: document.title,
    });
  }, [url, siteSettings]);

  useEffect(() => {
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    void getOrCreateVisitorSessionId();
  }, [url]);

  return (
    <ToastProvider>
      <div className="ws-site tw-max-w-screen-sm sm:tw-max-w-screen-sm md:tw-max-w-screen-md lg:tw-max-w-screen-lg xl:tw-max-w-screen-xl 2xl:tw-max-w-screen-2xl tw-mx-auto" lang="bn">
        <Navbar siteSettings={siteSettings} />
        {children}
        <Footer siteSettings={siteSettings} />
      </div>
      <ChatWidget />
      <ScrollToTopButton />
    </ToastProvider>
  );
}
