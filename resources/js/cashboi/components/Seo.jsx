import { useEffect } from 'react';

export const SITE_NAME = 'ক্যাশবই (CashBoi)';
export const SITE_URL = 'https://cashboi.stepserp.com';
export const PLAY_STORE_URL = 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi';
export const DEFAULT_OG_IMAGE = `${SITE_URL}/28b6ae34-6d0d-47b9-adbf-b1bc8ec18eb6.png`;

/** Search terms people use for this kind of app, in Bangla and English. Pages add their own in front. */
export const BASE_KEYWORDS = [
  'CashBoi', 'ক্যাশবই', 'হিসাব অ্যাপ', 'হিসাব রাখার অ্যাপ', 'বাকির খাতা', 'দোকানের হিসাব', 'ব্যবসার হিসাব',
  'accounting app Bangladesh', 'inventory management', 'POS software', 'money manager', 'personal finance', 'expense tracker',
];

function upsertMeta(attr, key, content) {
  let el = document.querySelector(`meta[${attr}="${key}"]`);
  if (!content) {
    el?.remove();
    return;
  }
  if (!el) {
    el = document.createElement('meta');
    el.setAttribute(attr, key);
    document.head.appendChild(el);
  }
  el.setAttribute('content', content);
}

function upsertLink(rel, href, extra = {}) {
  if (!href) return;
  const selector = extra.hreflang ? `link[rel="${rel}"][hreflang="${extra.hreflang}"]` : `link[rel="${rel}"]:not([hreflang])`;
  let el = document.querySelector(selector);
  if (!el) {
    el = document.createElement('link');
    el.setAttribute('rel', rel);
    Object.entries(extra).forEach(([k, v]) => el.setAttribute(k, v));
    document.head.appendChild(el);
  }
  el.setAttribute('href', href);
}

/**
 * Sets per-page title, description, keywords, canonical, robots, Open Graph and Twitter tags
 * by mutating <head> (no helmet dependency), plus a breadcrumb JSON-LD for inner pages.
 * Render once near the top of a public page.
 */
export default function Seo({ title, rawTitle, description, path = '', image, type = 'website', keywords = [], noindex = false }) {
  const keywordKey = keywords.join('|');
  useEffect(() => {
    const fullTitle = rawTitle || (title ? `${title} | ${SITE_NAME}` : SITE_NAME);
    const url = `${SITE_URL}${path || '/'}`;
    const ogImage = image || DEFAULT_OG_IMAGE;
    const allKeywords = [...new Set([...keywords, ...BASE_KEYWORDS])].join(', ');

    document.title = fullTitle;
    upsertMeta('name', 'description', description);
    upsertMeta('name', 'keywords', allKeywords);
    upsertMeta('name', 'robots', noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1');
    upsertLink('canonical', url);
    upsertLink('alternate', url, { hreflang: 'bn-BD' });
    upsertLink('alternate', url, { hreflang: 'x-default' });

    upsertMeta('property', 'og:title', fullTitle);
    upsertMeta('property', 'og:description', description);
    upsertMeta('property', 'og:url', url);
    upsertMeta('property', 'og:type', type);
    upsertMeta('property', 'og:site_name', SITE_NAME);
    upsertMeta('property', 'og:image', ogImage);
    upsertMeta('property', 'og:image:alt', title || 'CashBoi ক্যাশবই হিসাব অ্যাপ');
    upsertMeta('property', 'og:locale', 'bn_BD');

    upsertMeta('name', 'twitter:card', 'summary_large_image');
    upsertMeta('name', 'twitter:site', '@cashboibd');
    upsertMeta('name', 'twitter:title', fullTitle);
    upsertMeta('name', 'twitter:description', description);
    upsertMeta('name', 'twitter:image', ogImage);

    // Breadcrumb for inner pages: Home › Page
    const id = 'jsonld-breadcrumb';
    document.getElementById(id)?.remove();
    if (path && path !== '/' && title && !noindex) {
      const el = document.createElement('script');
      el.id = id;
      el.type = 'application/ld+json';
      el.textContent = JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'হোম', item: `${SITE_URL}/` },
          { '@type': 'ListItem', position: 2, name: title, item: url },
        ],
      });
      document.head.appendChild(el);
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [title, rawTitle, description, path, image, type, keywordKey, noindex]);

  return null;
}

/** Injects (or replaces) a page-scoped JSON-LD <script> block. Pass null/undefined data to skip. */
export function JsonLd({ id, data }) {
  useEffect(() => {
    if (!data) return undefined;
    const scriptId = `jsonld-${id}`;
    let el = document.getElementById(scriptId);
    if (!el) {
      el = document.createElement('script');
      el.id = scriptId;
      el.type = 'application/ld+json';
      document.head.appendChild(el);
    }
    el.textContent = JSON.stringify(data);
    return () => {
      el?.remove();
    };
  }, [id, data]);

  return null;
}
