import { useEffect, useMemo, useState } from 'react';
import { publicApi, readPublicCache } from '../api';
import { CONTENT_PAGE_MAP } from './schema';

/*
 * Page text = schema defaults, overridden field by field by what an admin saved.
 * Defaults render immediately (no empty flash); saved text replaces them when it arrives.
 */
const cache = {};
const pending = {};
const BN = '০১২৩৪৫৬৭৮৯';

function fetchPage(pageKey) {
  if (cache[pageKey]) return Promise.resolve(cache[pageKey]);
  if (!pending[pageKey]) {
    pending[pageKey] = publicApi.content(pageKey)
      .then((d) => { cache[pageKey] = d && typeof d === 'object' ? d : {}; return cache[pageKey]; })
      .catch(() => ({}))
      .finally(() => { delete pending[pageKey]; });
  }
  return pending[pageKey];
}

function merge(page, saved, prefix = '') {
  const out = {};
  (page?.blocks || []).forEach((b) => {
    const s = saved?.[prefix + b.key];
    out[b.key] = { ...b.defaults, ...(s && typeof s === 'object' ? s : {}) };
  });
  return out;
}

/** Replaces {trialDays}, {n} and other {placeholders} in a string. */
export function fill(text, vars) {
  return String(text ?? '').replace(/\{(\w+)\}/g, (m, k) => (vars[k] != null ? vars[k] : m));
}

export const toBn = (v) => String(v).replace(/[0-9]/g, (d) => BN[d]);

export function useContent(pageKey) {
  const [saved, setSaved] = useState(() => cache[pageKey] || readPublicCache(`/cms/api/public/content/${encodeURIComponent(pageKey)}`) || null);

  useEffect(() => {
    let alive = true;
    fetchPage(pageKey).then((d) => { if (alive) setSaved(d); });
    return () => { alive = false; };
  }, [pageKey]);

  return useMemo(() => {
    const page = merge(CONTENT_PAGE_MAP[pageKey], saved);
    // The API sends the shared page as "global.<block>"; on the global page itself keys are plain.
    const global = pageKey === 'global' ? page : merge(CONTENT_PAGE_MAP.global, saved, 'global.');
    const vars = { trialDays: global.general?.trialDays || '১৪' };
    const t = (text, extra) => fill(text, { ...vars, ...(extra || {}) });
    return { ...page, global, t };
  }, [pageKey, saved]);
}

/** Lets the admin editor show fresh text on the public site right after saving. */
export function clearContentCache(pageKey) {
  if (pageKey) delete cache[pageKey];
  else Object.keys(cache).forEach((k) => delete cache[k]);
}
