export const API_BASE_URL = '/cashboi-cms';

export function subscribeApiLoading(listener) {
    if (typeof listener === 'function') listener(false);
    return () => {};
}

export function buildApiUrl(path = '') {
    if (!path) return API_BASE_URL;
    if (/^https?:\/\//i.test(path)) return path;
    return `${API_BASE_URL}${path.startsWith('/') ? '' : '/'}${path}`;
}

export function buildWsUrl(path = '') {
    return buildApiUrl(path).replace(/^http/i, 'ws');
}

async function fetchJson(path, options = {}) {
    const res = await fetch(`${API_BASE_URL}${path}`, {
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            ...(options.headers || {}),
        },
        ...options,
    });

    if (!res.ok) {
        throw new Error(`API error: ${res.status}`);
    }

    return res.json();
}

export async function withFallback(fetcher, fallback) {
    try {
        const data = await fetcher();
        return data ?? fallback;
    } catch {
        return fallback;
    }
}

export const publicApi = {
    home: () => fetchJson('/cms/api/public/home'),
    personal: () => fetchJson('/cms/api/public/personal'),
    business: () => fetchJson('/cms/api/public/business'),
    pricing: () => fetchJson('/cms/api/public/pricing'),
    blog: () => fetchJson('/cms/api/public/blog'),
    blogPost: (id) => fetchJson(`/cms/api/public/blog/${encodeURIComponent(id)}`),
    contact: () => fetchJson('/cms/api/public/contact'),
    faqs: (pageKey = 'personal') =>
        fetchJson(`/cms/api/public/faqs${pageKey ? `?pageKey=${encodeURIComponent(pageKey)}` : ''}`),
    sendContactMessage: (payload) =>
        fetchJson('/cms/api/public/contact-messages', {
            method: 'POST',
            body: JSON.stringify(payload),
        }),
    submitContact: (payload) =>
        fetchJson('/cms/api/public/contact', {
            method: 'POST',
            body: JSON.stringify(payload),
        }),
    siteSettings: () => fetchJson('/cms/api/public/site-settings'),
};
