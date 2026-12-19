const DEFAULT_API_BASE_URL = import.meta.env.VITE_API_BASE_URL || '/cashboi-cms';
export const API_BASE_URL = DEFAULT_API_BASE_URL.replace(/\/$/, '');
const API_LOG_ENABLED = false;

function isProtectMode() {
  try {
    const env = typeof import.meta !== 'undefined' ? import.meta.env?.VITE_PROTECT_MODE : undefined;
    const stored = typeof window !== 'undefined' ? localStorage.getItem('protectMode') : null;
    if (env === '1' || env === 'true') return true;
    if (stored === '1') return true;
  } catch (e) {
    // ignore
  }
  return false;
}

const STORAGE_KEYS = {
  token: 'cashboi_admin_token',
  username: 'cashboi_admin_username',
  fullName: 'cashboi_admin_full_name',
  role: 'cashboi_admin_role',
  profilePhoto: 'cashboi_admin_profile_photo',
  expiresAt: 'cashboi_admin_expires_at',
  expiresIn: 'cashboi_admin_expires_in',
};

// Separate, independent token storage for the public Referral Dashboard mini-app
// (real Cashboi app users logging in with their phone number). Must never collide
// with the admin CMS token above.

const loadingSubscribers = new Set();
let activeApiRequests = 0;
let authExpiryTimeoutId = null;

function notifyGlobalLoading(isLoading) {
  loadingSubscribers.forEach((subscriber) => {
    try {
      subscriber(isLoading);
    } catch (error) {
      console.error('Global loading subscriber error:', error);
    }
  });
}

export function subscribeApiLoading(listener) {
  loadingSubscribers.add(listener);
  listener(activeApiRequests > 0);
  return () => loadingSubscribers.delete(listener);
}

function clearAuthSession({ redirect = false } = {}) {
  clearToken();
  if (redirect && typeof window !== 'undefined' && window.location.pathname.startsWith('/admin') && window.location.pathname !== '/admin/login') {
    window.location.href = '/admin/login';
  }
}

function scheduleTokenExpiryLogout() {
  if (typeof window === 'undefined') return;

  if (authExpiryTimeoutId) {
    window.clearTimeout(authExpiryTimeoutId);
    authExpiryTimeoutId = null;
  }

  const expiresAt = localStorage.getItem(STORAGE_KEYS.expiresAt);
  if (!expiresAt) return;

  const expiresAtMs = Date.parse(expiresAt);
  if (Number.isNaN(expiresAtMs)) return;

  const now = Date.now();
  if (now >= expiresAtMs) {
    clearAuthSession({ redirect: true });
    return;
  }

  const delayMs = expiresAtMs - now;
  authExpiryTimeoutId = window.setTimeout(() => {
    clearAuthSession({ redirect: true });
  }, delayMs);
}

export function getToken() {
  const token = localStorage.getItem(STORAGE_KEYS.token);
  const expiresAt = localStorage.getItem(STORAGE_KEYS.expiresAt);

  if (!token) return null;
  if (!expiresAt) return token;

  const expiresAtMs = Date.parse(expiresAt);
  if (Number.isNaN(expiresAtMs)) return token;

  if (Date.now() >= expiresAtMs) {
    clearAuthSession();
    return null;
  }

  return token;
}

function getStoredProfile() {
  return {
    username: localStorage.getItem(STORAGE_KEYS.username) || '',
    userFullName: localStorage.getItem(STORAGE_KEYS.fullName) || '',
    userRole: localStorage.getItem(STORAGE_KEYS.role) || '',
    profilePhoto: localStorage.getItem(STORAGE_KEYS.profilePhoto) || '',
    expiresAt: localStorage.getItem(STORAGE_KEYS.expiresAt) || '',
    expiresIn: localStorage.getItem(STORAGE_KEYS.expiresIn) || '',
  };
}

function logApi(event, details) {
  if (!API_LOG_ENABLED) return;
  if (isProtectMode()) return; // don't log when protect mode is enabled
  const prefix = '[API]';
  if (typeof console !== 'undefined') {
    console.groupCollapsed(`${prefix} ${event}`);
    console.log(details);
    console.groupEnd();
  }
}

function buildAuthHeaders(extraHeaders = {}) {
  const token = getToken();
  // If cookie-based auth is enabled, do not send Authorization header from JS
  try {
    const useCookieAuth = (typeof import.meta !== 'undefined' && (import.meta.env?.VITE_USE_COOKIE_AUTH === '1' || import.meta.env?.VITE_USE_COOKIE_AUTH === 'true'))
      || (typeof window !== 'undefined' && localStorage.getItem('useCookieAuth') === '1');
    if (useCookieAuth) {
      return { ...extraHeaders };
    }
  } catch (e) {
    // ignore and fall back to token header
  }

  return {
    ...extraHeaders,
    ...(token ? { Authorization: `Bearer ${token}` } : {}),
  };
}

export function buildApiUrl(path) {
  if (!path) return API_BASE_URL;
  if (/^https?:\/\//i.test(path)) return path;

  const normalizedPath = path.startsWith('/') ? path : `/${path}`;
  if (!API_BASE_URL) return normalizedPath;

  const normalizedBase = API_BASE_URL.replace(/\/$/, '');
  if (normalizedPath.startsWith(`${normalizedBase}/`) || normalizedPath === normalizedBase) {
    return normalizedPath;
  }

  return `${normalizedBase}${normalizedPath}`;
}

export function buildWsUrl(path) {
  const httpUrl = buildApiUrl(path);
  if (/^https:\/\//i.test(httpUrl)) return httpUrl.replace(/^https:/i, 'wss:');
  if (/^http:\/\//i.test(httpUrl)) return httpUrl.replace(/^http:/i, 'ws:');
  const scheme = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
  return `${scheme}//${window.location.host}${httpUrl}`;
}

// Builds a rejected-request Error from a parsed response body, attaching
// `.errorCode` and `.status` (when the backend sends a structured
// {errorCode, message} body) so callers can branch on specific error codes
// instead of only string-matching the message.
function buildHttpError(res, parsedResponse, contentType) {
  let message = `অনুরোধ ব্যর্থ হয়েছে (${res.status})`;
  let errorCode;
  if (contentType.includes('application/json')) {
    try {
      const data = typeof parsedResponse === 'string' ? JSON.parse(parsedResponse) : parsedResponse;
      message = (data && data.message) || data || message;
      if (data && typeof data === 'object' && data.errorCode) {
        errorCode = data.errorCode;
      }
    } catch (_) {}
  } else if (parsedResponse) {
    message = parsedResponse;
  }
  const error = new Error(typeof message === 'string' ? message : JSON.stringify(message));
  error.status = res.status;
  if (errorCode) error.errorCode = errorCode;
  return error;
}

// Tries the API call first; on any failure (network error, 404, 500, etc.)
// or an empty/null response, returns the given static fallback instead of throwing.
export async function withFallback(apiCallFn, fallbackData) {
  try {
    const result = await apiCallFn();
    return result === null || result === undefined ? fallbackData : result;
  } catch (error) {
    logApi('Fallback to static content', { error: error?.message || error });
    return fallbackData;
  }
}

/*
 * Offline cache for the public website: every successful public GET is kept in localStorage, and when the
 * API is unreachable, times out or answers 5xx, the last good copy is returned instead, so the site keeps
 * showing real content while the backend is down. Admin calls are never cached.
 */
const PUBLIC_CACHE_PREFIX = 'cb_public_cache:';
const PUBLIC_TIMEOUT_MS = 12000;
const isCacheablePublic = (method, path) => method === 'GET' && path.startsWith('/cms/api/public/');

export function readPublicCache(path) {
  try {
    const raw = localStorage.getItem(PUBLIC_CACHE_PREFIX + path);
    return raw ? JSON.parse(raw).data : undefined;
  } catch {
    return undefined;
  }
}

/** Starting state for a public page: the last saved API copy if there is one, else the static fallback. */
export function cachedOr(path, fallback) {
  const v = readPublicCache(path);
  return v === undefined || v === null ? fallback : v;
}

function writePublicCache(path, data) {
  if (data === null || data === undefined) return;
  const value = JSON.stringify({ at: Date.now(), data });
  try {
    localStorage.setItem(PUBLIC_CACHE_PREFIX + path, value);
  } catch {
    // Storage full: drop older public copies once and retry; if it still does not fit, skip caching.
    try {
      Object.keys(localStorage).filter((k) => k.startsWith(PUBLIC_CACHE_PREFIX) && k !== PUBLIC_CACHE_PREFIX + path).forEach((k) => localStorage.removeItem(k));
      localStorage.setItem(PUBLIC_CACHE_PREFIX + path, value);
    } catch { /* ignore */ }
  }
}

export async function request(path, options = {}) {
  const method = (options.method || 'GET').toUpperCase();
  if (isCacheablePublic(method, path) && !options.signal) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), PUBLIC_TIMEOUT_MS);
    try {
      const data = await requestInner(path, { ...options, signal: controller.signal });
      writePublicCache(path, data);
      return data;
    } catch (error) {
      const cached = readPublicCache(path);
      const serverDown = !error?.status || error.status >= 500;
      if (serverDown && cached !== undefined) {
        logApi('Served from offline cache', { path, error: error?.message || error });
        return cached;
      }
      throw error;
    } finally {
      clearTimeout(timer);
    }
  }
  return requestInner(path, options);
}

async function requestInner(path, options = {}) {
  const method = (options.method || 'GET').toUpperCase();
  const headers = buildAuthHeaders({ 'Content-Type': 'application/json', ...(options.headers || {}) });
  const authProfile = getStoredProfile();
  const userName = authProfile.userFullName || authProfile.username;
  const token = getToken();
  if (userName && path.startsWith('/cms/api/admin')) {
    headers['X-User'] = userName;
  }

  const url = buildApiUrl(path);
  const bodyPreview = options.body ? (typeof options.body === 'string' ? options.body.slice(0, 500) : options.body) : undefined;

  logApi('Request', { method, url, headers: { ...headers, Authorization: token ? 'Bearer ***' : undefined }, body: bodyPreview });

  let res;
  try {
    activeApiRequests += 1;
    notifyGlobalLoading(true);
    const useCookieAuth = (typeof import.meta !== 'undefined' && (import.meta.env?.VITE_USE_COOKIE_AUTH === '1' || import.meta.env?.VITE_USE_COOKIE_AUTH === 'true'))
      || (typeof window !== 'undefined' && localStorage.getItem('useCookieAuth') === '1');
    const fetchOptions = { ...options, headers };
    if (useCookieAuth) fetchOptions.credentials = 'include';
    res = await fetch(url, fetchOptions);
  } catch (error) {
    logApi('Network Error', { method, url, error });
    throw error;
  } finally {
    activeApiRequests = Math.max(0, activeApiRequests - 1);
    notifyGlobalLoading(activeApiRequests > 0);
  }

  if (res.status === 401) {
    localStorage.removeItem('cashboi_admin_token');
    if (window.location.pathname.startsWith('/admin') && window.location.pathname !== '/admin/login') {
      window.location.href = '/admin/login';
    }
  }

  const contentType = res.headers.get('content-type') || '';
  const responseText = contentType.includes('application/json') ? await res.clone().text() : await res.text();

  let parsedResponse;
  try {
    parsedResponse = contentType.includes('application/json') ? JSON.parse(responseText) : responseText;
  } catch (_) {
    parsedResponse = responseText;
  }

  logApi('Response', { method, url, status: res.status, contentType, body: parsedResponse });

  if (!res.ok) {
    throw buildHttpError(res, parsedResponse, contentType);
  }

  if (res.status === 204) return null;
  if (contentType.includes('application/json')) return parsedResponse;
  return parsedResponse;
}

async function requestFormData(path, options = {}) {
  const method = (options.method || 'GET').toUpperCase();
  const headers = buildAuthHeaders({ ...(options.headers || {}) });
  const authProfile = getStoredProfile();
  const userName = authProfile.userFullName || authProfile.username;
  const token = getToken();
  if (userName && path.startsWith('/cms/api/admin')) {
    headers['X-User'] = userName;
  }

  // Don't set Content-Type for FormData - let browser handle it
  delete headers['Content-Type'];

  const url = buildApiUrl(path);

  logApi('Request (FormData)', { method, url, headers: { ...headers, Authorization: token ? 'Bearer ***' : undefined }, body: 'FormData object' });

  let res;
  try {
    activeApiRequests += 1;
    notifyGlobalLoading(true);
    const useCookieAuth = (typeof import.meta !== 'undefined' && (import.meta.env?.VITE_USE_COOKIE_AUTH === '1' || import.meta.env?.VITE_USE_COOKIE_AUTH === 'true'))
      || (typeof window !== 'undefined' && localStorage.getItem('useCookieAuth') === '1');
    const fetchOptions = { ...options, headers };
    if (useCookieAuth) fetchOptions.credentials = 'include';
    res = await fetch(url, fetchOptions);
  } catch (error) {
    logApi('Network Error', { method, url, error });
    throw error;
  } finally {
    activeApiRequests = Math.max(0, activeApiRequests - 1);
    notifyGlobalLoading(activeApiRequests > 0);
  }

  if (res.status === 401) {
    localStorage.removeItem('cashboi_admin_token');
    if (window.location.pathname.startsWith('/admin') && window.location.pathname !== '/admin/login') {
      window.location.href = '/admin/login';
    }
  }

  const contentType = res.headers.get('content-type') || '';
  const responseText = contentType.includes('application/json') ? await res.clone().text() : await res.text();

  let parsedResponse;
  try {
    parsedResponse = contentType.includes('application/json') ? JSON.parse(responseText) : responseText;
  } catch (_) {
    parsedResponse = responseText;
  }

  logApi('Response (FormData)', { method, url, status: res.status, contentType, body: parsedResponse });

  if (!res.ok) {
    throw buildHttpError(res, parsedResponse, contentType);
  }

  if (res.status === 204) return null;
  if (contentType.includes('application/json')) return parsedResponse;
  return parsedResponse;
}

// ---------- Public ----------
export const publicApi = {
  siteSettings: () => request('/cms/api/public/site-settings'),
  home: () => request('/cms/api/public/home'),
  content: (pageKey) => request(`/cms/api/public/content/${encodeURIComponent(pageKey)}`),
  personal: () => request('/cms/api/public/personal'),
  business: () => request('/cms/api/public/business'),
  blog: () => request('/cms/api/public/blog'),
  blogPost: (id) => request(`/cms/api/public/blog/${id}`),
  contact: () => request('/cms/api/public/contact'),
  faqs: (pageKey = 'personal') => request(`/cms/api/public/faqs${pageKey ? `?pageKey=${encodeURIComponent(pageKey)}` : ''}`),
  supportCenter: () => request('/cms/api/public/support-center'),
  privacyPolicy: () => request('/cms/api/public/site-settings').then((data) => ({ privacyPolicyBn: data.privacyPolicyBn, privacyPolicyEn: data.privacyPolicyEn })),
  refundPolicy: () => request('/cms/api/public/site-settings').then((data) => ({ refundPolicyBn: data.refundPolicyBn, refundPolicyEn: data.refundPolicyEn })),
  referralTerms: () => request('/cms/api/public/site-settings').then((data) => ({ referralTermsBn: data.referralTermsBn, referralTermsEn: data.referralTermsEn })),
  sendContactMessage: (payload) =>
    request('/cms/api/public/contact-messages', { method: 'POST', body: JSON.stringify(payload) }),
  sendOtp: (payload) =>
    request('/cms/api/public/otp/send', { method: 'POST', body: JSON.stringify(payload) }),
  checkAppUserByMobile: (mobile) =>
    request(`/cms/api/public/app-user/exists?mobile=${encodeURIComponent(mobile)}`),
  logVisit: (payload) =>
    request('/cms/api/public/site-visits', { method: 'POST', body: JSON.stringify(payload) }),
  pricing: (type) => request(`/cms/api/public/pricing?type=${encodeURIComponent(type)}`),
  // Free-trial activation, used by the public /trial/request page. Same endpoint the
  // admin panel calls (adminApi.trial.request) -- it is permitAll in SecurityConfig, so
  // no token is attached here. The backend rejects a second trial with 409, which is
  // what stops this public route from being used to farm trials.
  trial: {
    request: (payload) =>
      request('/cms/api/trial/request', { method: 'POST', body: JSON.stringify(payload) }),
  },
  // Admin-created custom subscription order, opened from a shared link. Read-only by design:
  // the amount and package are never posted back, initiate() re-reads them server-side.
  customOrder: {
    get: (ref) => request(`/cms/api/public/custom-orders/${encodeURIComponent(ref)}`),
    initiatePayment: (ref) =>
      request(`/cms/api/public/custom-orders/${encodeURIComponent(ref)}/initiate-payment`, { method: 'POST' }),
  },
  chat: {
    start: (payload) => request('/cms/api/public/chat/start', { method: 'POST', body: JSON.stringify(payload) }),
    sendMessage: (conversationId, visitorToken, message) =>
      request(`/cms/api/public/chat/${conversationId}/messages`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
        body: JSON.stringify({ message }),
      }),
    poll: (conversationId, visitorToken, afterId = 0) =>
      request(`/cms/api/public/chat/${conversationId}/messages?afterId=${encodeURIComponent(afterId)}`, {
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    requestAgent: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/request-agent`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    transferToBot: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/transfer-to-bot`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    startTicket: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/ticket-draft/start`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    confirmTicket: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/ticket-draft/confirm`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    cancelTicket: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/ticket-draft/cancel`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    declineAgent: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/decline-agent`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
    rate: (conversationId, visitorToken, rating, comment) =>
      request(`/cms/api/public/chat/${conversationId}/rate`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
        body: JSON.stringify({ rating, comment }),
      }),
    close: (conversationId, visitorToken) =>
      request(`/cms/api/public/chat/${conversationId}/close`, {
        method: 'POST',
        headers: { 'X-Visitor-Token': visitorToken },
      }),
  },
  featureRequests: {
    list: ({ status = '', sort = 'newest', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (sort) params.set('sort', sort);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/public/feature-requests${query}`);
    },
    get: (id) => request(`/cms/api/public/feature-requests/${id}`),
    create: (payload) => request('/cms/api/public/feature-requests', { method: 'POST', body: JSON.stringify(payload) }),
    listComments: (id, { page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/public/feature-requests/${id}/comments${query}`);
    },
    addComment: (id, payload) =>
      request(`/cms/api/public/feature-requests/${id}/comments`, { method: 'POST', body: JSON.stringify(payload) }),
    vote: (id, userId) =>
      request(`/cms/api/public/feature-requests/${id}/vote${userId ? `?userId=${encodeURIComponent(userId)}` : ''}`, { method: 'POST' }),
  },
};

// ---------- Auth ----------
export const authApi = {
  login: (username, password) =>
    request('/cms/api/auth/login', { method: 'POST', body: JSON.stringify({ username, password }) }),
  getProfile: () => request('/cms/api/auth/profile'),
  updateProfile: (payload) => request('/cms/api/auth/profile', { method: 'PUT', body: JSON.stringify(payload) }),
  changePassword: (currentPassword, newPassword) =>
    request('/cms/api/auth/change-password', {
      method: 'POST',
      body: JSON.stringify({ currentPassword, newPassword }),
    }),
};

// ---------- Admin (generic CRUD helper) ----------
export function adminCrud(resourcePath) {
  return {
    list: (query = '') => request(`/cms/api/admin/${resourcePath}${query}`),
    create: (payload) => request(`/cms/api/admin/${resourcePath}`, { method: 'POST', body: JSON.stringify(payload) }),
    update: (id, payload) => request(`/cms/api/admin/${resourcePath}/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    remove: (id) => request(`/cms/api/admin/${resourcePath}/${id}`, { method: 'DELETE' }),
    createWithFile: (formData) => requestFormData(`/cms/api/admin/${resourcePath}`, { method: 'POST', body: formData }),
    updateWithFile: (id, formData) => requestFormData(`/cms/api/admin/${resourcePath}/${id}`, { method: 'PUT', body: formData }),
  };
}

/** Builds a `?a=b&c=d` string, dropping empty/0 values so URLs stay readable. */
function qs(params) {
  const search = new URLSearchParams();
  Object.entries(params).forEach(([key, value]) => {
    if (value !== '' && value !== null && value !== undefined && value !== false && value !== 0) {
      search.set(key, String(value));
    }
  });
  const query = search.toString();
  return query ? `?${query}` : '';
}

export const adminApi = {
  siteSettings: {
    get: () => request('/cms/api/admin/site-settings'),
    update: (payload) => request('/cms/api/admin/site-settings', { method: 'PUT', body: JSON.stringify(payload) }),
  },
  heroes: {
    list: () => request('/cms/api/admin/heroes'),
    get: (pageKey) => request(`/cms/api/admin/heroes/${pageKey}`),
    save: (pageKey, payload) => request(`/cms/api/admin/heroes/${pageKey}`, { method: 'PUT', body: JSON.stringify(payload) }),
  },
  stats: adminCrud('stats'),
  features: adminCrud('features'),
  homePersonalSections: {
    list: (query = '') => request(`/cms/api/admin/home-personal-sections${query}`),
    create: (payload) => request('/cms/api/admin/home-personal-sections', { method: 'POST', body: JSON.stringify(payload) }),
    update: (id, payload) => request(`/cms/api/admin/home-personal-sections/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    remove: (id) => request(`/cms/api/admin/home-personal-sections/${id}`, { method: 'DELETE' }),
  },
  steps: adminCrud('steps'),
  testimonials: adminCrud('testimonials'),
  businessTypes: adminCrud('business-types'),
  contentBlocks: {
    list: (pageKey) => request(`/cms/api/admin/content-blocks${pageKey ? `?pageKey=${encodeURIComponent(pageKey)}` : ''}`),
    save: (pageKey, blockKey, content) => request(`/cms/api/admin/content-blocks/${pageKey}/${blockKey}`, { method: 'PUT', body: JSON.stringify(content) }),
    reset: (pageKey, blockKey) => request(`/cms/api/admin/content-blocks/${pageKey}/${blockKey}`, { method: 'DELETE' }),
  },
  heroSlides: {
    ...adminCrud('hero-slides'),
    reorder: (ids) => request('/cms/api/admin/hero-slides/reorder', { method: 'PUT', body: JSON.stringify(ids) }),
  },
  faqs: adminCrud('faqs'),
  chatBotKnowledge: adminCrud('chat-bot-knowledge'),
  blogCategories: {
    list: () => request('/cms/api/admin/blog/categories'),
    create: (payload) => request('/cms/api/admin/blog/categories', { method: 'POST', body: JSON.stringify(payload) }),
    remove: (id) => request(`/cms/api/admin/blog/categories/${id}`, { method: 'DELETE' }),
  },
  blogPosts: {
    list: () => request('/cms/api/admin/blog/posts'),
    create: (payload) => request('/cms/api/admin/blog/posts', { method: 'POST', body: JSON.stringify(payload) }),
    createWithFile: (formData) => requestFormData('/cms/api/admin/blog/posts', { method: 'POST', body: formData }),
    update: (id, payload) => request(`/cms/api/admin/blog/posts/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    updateWithFile: (id, formData) => requestFormData(`/cms/api/admin/blog/posts/${id}`, { method: 'PUT', body: formData }),
    remove: (id) => request(`/cms/api/admin/blog/posts/${id}`, { method: 'DELETE' }),
  },
  appVersions: adminCrud('app-versions'),
  // Mobile-app menu + report catalogs and per-user grants (shared tables: app_menu_user, report_menu, app_menu_grant, report_grant).
  appMenuAdmin: {
    listMenus: () => request('/cms/api/admin/app-menu/menus'),
    createMenu: (payload) => request('/cms/api/admin/app-menu/menus', { method: 'POST', body: JSON.stringify(payload) }),
    updateMenu: (id, payload) => request(`/cms/api/admin/app-menu/menus/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    deleteMenu: (id) => request(`/cms/api/admin/app-menu/menus/${id}`, { method: 'DELETE' }),
    listReports: () => request('/cms/api/admin/app-menu/reports'),
    createReport: (payload) => request('/cms/api/admin/app-menu/reports', { method: 'POST', body: JSON.stringify(payload) }),
    updateReport: (id, payload) => request(`/cms/api/admin/app-menu/reports/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    deleteReport: (id) => request(`/cms/api/admin/app-menu/reports/${id}`, { method: 'DELETE' }),
    uploadIcon: (file) => {
      const fd = new FormData();
      fd.append('file', file);
      return requestFormData('/cms/api/admin/app-menu/icon', { method: 'POST', body: fd });
    },
    lookupUser: (userId) => request(`/cms/api/admin/app-menu/user-lookup?userId=${encodeURIComponent(userId)}`),
    searchUsers: (q, limit = 15) => request(`/cms/api/admin/app-menu/user-search?q=${encodeURIComponent(q)}&limit=${limit}`),
    listMenuGrants: (userId) => request(`/cms/api/admin/app-menu/menu-grants?userId=${encodeURIComponent(userId)}`),
    grantMenu: (userId, menuId) => request('/cms/api/admin/app-menu/menu-grants', { method: 'POST', body: JSON.stringify({ userId, menuId }) }),
    revokeMenuGrant: (id) => request(`/cms/api/admin/app-menu/menu-grants/${id}`, { method: 'DELETE' }),
    listReportGrants: (userId) => request(`/cms/api/admin/app-menu/report-grants?userId=${encodeURIComponent(userId)}`),
    grantReport: (userId, reportMenuId) => request('/cms/api/admin/app-menu/report-grants', { method: 'POST', body: JSON.stringify({ userId, reportMenuId }) }),
    revokeReportGrant: (id) => request(`/cms/api/admin/app-menu/report-grants/${id}`, { method: 'DELETE' }),
  },
  bankNameList: adminCrud('bank-name-list'),
  mfsNameList: adminCrud('mfs-name-list'),
  divisions: adminCrud('divisions'),
  districts: adminCrud('districts'),
  upazilas: adminCrud('upazilas'),
  categories: {
    ...adminCrud('categories'),
    page: ({ q = '', phone = '', type = '', status = '', page = 0, size = 25 } = {}) => {
      const qs = new URLSearchParams({ page: String(page), size: String(size) });
      if (q) qs.set('q', q);
      if (phone) qs.set('phone', phone);
      if (type) qs.set('type', type);
      if (status) qs.set('status', status);
      return request(`/cms/api/admin/categories/page?${qs.toString()}`);
    },
  },
  productCategories: adminCrud('product-categories'),
  subscriptionPlans: adminCrud('subscription-plans'),
  smsBundle: {
    list: () => request('/cms/api/admin/sms-bundle'),
    get: (id) => request(`/cms/api/admin/sms-bundle/${id}`),
    create: (payload) => request('/cms/api/admin/sms-bundle', { method: 'POST', body: JSON.stringify(payload) }),
    update: (id, payload) => request(`/cms/api/admin/sms-bundle/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    // Deactivates rather than deletes - purchases reference the bundle row.
    deactivate: (id) => request(`/cms/api/admin/sms-bundle/${id}`, { method: 'DELETE' }),
    salesSummary: () => request('/cms/api/admin/sms-bundle/sales-summary'),
    purchases: ({ status = '', q = '', page = 0, size = 25 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (q) params.set('q', q);
      params.set('page', String(page));
      params.set('size', String(size));
      return request(`/cms/api/admin/sms-bundle/purchases?${params.toString()}`);
    },
    // Lives under /public because the app uses the same endpoint; there is no admin-side
    // duplicate of it. Reads the live wallet from sms_purchase, not a sum of purchases.
    balance: ({ userId, phoneNumber, historySize = 20 } = {}) => {
      const params = new URLSearchParams();
      if (userId) params.set('userId', String(userId));
      if (phoneNumber) params.set('phoneNumber', String(phoneNumber));
      params.set('historySize', String(historySize));
      return request(`/cms/api/public/sms-bundle/balance?${params.toString()}`);
    },
  },
  customOrders: {
    list: ({ status = '', q = '', page = 0, size = 10 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (q) params.set('q', q);
      params.set('page', String(page));
      params.set('size', String(size));
      return request(`/cms/api/admin/custom-orders?${params.toString()}`);
    },
    get: (id) => request(`/cms/api/admin/custom-orders/${id}`),
    // Features an admin can tick for a package. orderId marks what that order already selected.
    featureCatalog: ({ packageId, orderId } = {}) => {
      const params = new URLSearchParams();
      params.set('packageId', String(packageId));
      if (orderId != null) params.set('orderId', String(orderId));
      return request(`/cms/api/admin/custom-orders/feature-catalog?${params.toString()}`);
    },
    // The org's LIVE entitlements, opened from an order row. Unlike the order form these apply
    // immediately and work on a PAID order.
    permissions: (id) => request(`/cms/api/admin/custom-orders/${id}/permissions`),
    savePermissions: (id, features) =>
      request(`/cms/api/admin/custom-orders/${id}/permissions`, {
        method: 'PUT',
        body: JSON.stringify({ features }),
      }),
    create: (payload) => request('/cms/api/admin/custom-orders', { method: 'POST', body: JSON.stringify(payload) }),
    update: (id, payload) => request(`/cms/api/admin/custom-orders/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    cancel: (id) => request(`/cms/api/admin/custom-orders/${id}/cancel`, { method: 'POST' }),
    remove: (id) => request(`/cms/api/admin/custom-orders/${id}`, { method: 'DELETE' }),
  },
  pricing: {
    packages: {
      list: (type) => request(`/cms/api/admin/pricing/packages?type=${encodeURIComponent(type)}`),
      create: (payload) => request('/cms/api/admin/pricing/packages', { method: 'POST', body: JSON.stringify(payload) }),
      update: (id, payload) => request(`/cms/api/admin/pricing/packages/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
      remove: (id) => request(`/cms/api/admin/pricing/packages/${id}`, { method: 'DELETE' }),
    },
    // One package with its prices and features, saved together in one transaction.
    bundles: {
      list: () => request('/cms/api/admin/pricing/bundles'),
      create: (payload) => request('/cms/api/admin/pricing/bundles', { method: 'POST', body: JSON.stringify(payload) }),
      update: (id, payload) => request(`/cms/api/admin/pricing/bundles/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    },
    features: {
      list: (packageId) => request(`/cms/api/admin/pricing/packages/${packageId}/features`),
      create: (packageId, payload) => request(`/cms/api/admin/pricing/packages/${packageId}/features`, { method: 'PUT', body: JSON.stringify(payload) }),
      update: (packageId, payload) => request(`/cms/api/admin/pricing/packages/${packageId}/features`, { method: 'PUT', body: JSON.stringify(payload) }),
      remove: (id) => request(`/cms/api/admin/pricing/features/${id}`, { method: 'DELETE' }),
    },
  },
  helpInfo: {
    list: () => request('/cms/api/get-help-info'),
    getActive: () => request('/cms/api/help-info/active'),
    search: ({ screenName, businessCode, status } = {}) => {
      const params = new URLSearchParams();
      if (screenName) params.set('screenName', screenName);
      if (businessCode) params.set('businessCode', businessCode);
      if (status) params.set('status', status);
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/help-info/search${query}`);
    },
    getById: (id) => request(`/cms/api/help-info/${id}`),
    create: (payload) => request('/cms/api/help-info', { method: 'POST', body: JSON.stringify(payload) }),
    createWithFile: (formData) => requestFormData('/cms/api/help-info', { method: 'POST', body: formData }),
    update: (id, payload) => request(`/cms/api/help-info/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    updateWithFile: (id, formData) => requestFormData(`/cms/api/help-info/${id}`, { method: 'PUT', body: formData }),
    changeStatus: (id, status) => request(`/cms/api/help-info/${id}/status?status=${encodeURIComponent(status)}`, { method: 'PATCH' }),
    remove: (id) => request(`/cms/api/help-info/${id}`, { method: 'DELETE' }),
  },
  notifications: {
    compose: (payload) => request('/cms/api/notifications/compose', { method: 'POST', body: JSON.stringify(payload) }),
    sendToTopic: (payload) => request('/cms/api/notifications/send-topic', { method: 'POST', body: JSON.stringify(payload) }),
    sendToDevice: (payload) => request('/cms/api/notifications/send', { method: 'POST', body: JSON.stringify(payload) }),
    sendToMultiple: (payload) => request('/cms/api/notifications/send-multiple', { method: 'POST', body: JSON.stringify(payload) }),
    validateToken: (payload) => request('/cms/api/notifications/validate-token', { method: 'POST', body: JSON.stringify(payload) }),
    queue: (payload) => request('/cms/api/notifications/queue', { method: 'POST', body: JSON.stringify(payload) }),
    history: ({ status = '', targetType = '', campaignId = '', title = '', page = 0, size = 10 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (title) params.set('title', title);
      if (targetType) params.set('targetType', targetType);
      if (campaignId) params.set('campaignId', campaignId);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/notifications/history${query}`);
    },
    stats: () => request('/cms/api/admin/notifications/stats'),
    clearHistory: (status = '', title = '') => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (title) params.set('title', title);
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/notifications/history${query}`, { method: 'DELETE' });
    },
    titles: () => request('/cms/api/admin/notifications/titles'),
    clearSchedulerLogs: (status = '') => request(`/cms/api/admin/notifications/scheduler-logs${status ? `?status=${encodeURIComponent(status)}` : ''}`, { method: 'DELETE' }),
    templates: () => request('/cms/api/admin/notifications/templates'),
    audienceCount: (payload) => request('/cms/api/admin/notifications/audience-count', { method: 'POST', body: JSON.stringify(payload) }),
    schedulerLogs: ({ status = '', page = 0, size = 10 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/notifications/scheduler-logs${query}`);
    },
  },
  supportTickets: {
    list: ({ status = '', priority = '', category = '', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (priority) params.set('priority', priority);
      if (category) params.set('category', category);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/support-tickets${query}`);
    },
    get: (id) => request(`/cms/api/admin/support-tickets/${id}`),
    agents: () => request('/cms/api/admin/support-tickets/agents'),
    assign: (id, payload) => request(`/cms/api/admin/support-tickets/${id}/assign`, { method: 'POST', body: JSON.stringify(payload) }),
    updateAssignment: (assignmentId, payload) => request(`/cms/api/admin/support-tickets/assignments/${assignmentId}`, { method: 'PUT', body: JSON.stringify(payload) }),
    updateStatus: (id, payload) => request(`/cms/api/admin/support-tickets/${id}/status`, { method: 'PUT', body: JSON.stringify(payload) }),
  },
  featureRequests: {
    list: ({ status = '', q = '', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (q) params.set('q', q);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/feature-requests${query}`);
    },
    get: (id) => request(`/cms/api/admin/feature-requests/${id}`),
    updateStatus: (id, payload) => request(`/cms/api/admin/feature-requests/${id}/status`, { method: 'PUT', body: JSON.stringify(payload) }),
    remove: (id) => request(`/cms/api/admin/feature-requests/${id}`, { method: 'DELETE' }),
    comments: (id) => request(`/cms/api/admin/feature-requests/${id}/comments`),
    reply: (id, payload) => request(`/cms/api/admin/feature-requests/${id}/comments`, { method: 'POST', body: JSON.stringify(payload) }),
    removeComment: (commentId) => request(`/cms/api/admin/feature-requests/comments/${commentId}`, { method: 'DELETE' }),
  },
  sms: {
    stats: (provider) => request(`/cms/api/admin/sms/stats${provider ? `?provider=${encodeURIComponent(provider)}` : ''}`),
    activity: (days = 30) => request(`/cms/api/admin/sms/activity?days=${days}`),
    senders: ({ days = 30, q = '', page = 0, size = 10 } = {}) => {
      const qs = new URLSearchParams({ days: String(days), page: String(page), size: String(size) });
      if (q) qs.set('q', q);
      return request(`/cms/api/admin/sms/senders?${qs.toString()}`);
    },
    logs: ({ status = '', type = '', q = '', sender = '', page = 0, size = 20 } = {}) => {
      const qs = new URLSearchParams({ page: String(page), size: String(size) });
      if (sender) qs.set('sender', sender);
      if (status) qs.set('status', status);
      if (type) qs.set('type', type);
      if (q) qs.set('q', q);
      return request(`/cms/api/admin/sms/logs?${qs.toString()}`);
    },
  },
  appUsers: {
    accountTypes: () => request('/cms/api/admin/app-users/account-types'),
    search: (q = '', page = 0, size = 20) =>
      request(`/cms/api/admin/app-users/search?q=${encodeURIComponent(q)}&page=${page}&size=${size}`),
  },
  forceLogoutCommands: {
    list: ({ status = '', userId = '', q = '', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (userId) params.set('userId', String(userId));
      if (q) params.set('q', q);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/force-logout-commands${query}`);
    },
    create: (payload) => request('/cms/api/admin/force-logout-commands', { method: 'POST', body: JSON.stringify(payload) }),
    createBatch: (payload) => request('/cms/api/admin/force-logout-commands/batch', { method: 'POST', body: JSON.stringify(payload) }),
    getBatch: (id) => request(`/cms/api/admin/force-logout-commands/batch/${id}`),
  },
  notices: {
    list: ({ noticeType = '', status = '', q = '', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (noticeType) params.set('noticeType', noticeType);
      if (status) params.set('status', status);
      if (q) params.set('q', q);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/notices${query}`);
    },
    get: (id) => request(`/cms/api/admin/notices/${id}`),
    create: (payload) => request('/cms/api/admin/notices', { method: 'POST', body: JSON.stringify(payload) }),
    createWithFile: (formData) => requestFormData('/cms/api/admin/notices', { method: 'POST', body: formData }),
    update: (id, payload) => request(`/cms/api/admin/notices/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    updateWithFile: (id, formData) => requestFormData(`/cms/api/admin/notices/${id}`, { method: 'PUT', body: formData }),
    publish: (id) => request(`/cms/api/admin/notices/${id}/publish`, { method: 'POST' }),
    remove: (id) => request(`/cms/api/admin/notices/${id}`, { method: 'DELETE' }),
    readers: (id, { q = '', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (q) params.set('q', q);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/notices/${id}/readers${query}`);
    },
  },
  chat: {
    list: ({
      status = '', fromDate = '', toDate = '', agentId = '', rating = '', q = '',
      accountType = '', packageType = '', page = 0, size = 20,
    } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (fromDate) params.set('fromDate', fromDate);
      if (toDate) params.set('toDate', toDate);
      if (agentId !== '' && agentId != null) params.set('agentId', String(agentId));
      if (rating !== '' && rating != null) params.set('rating', String(rating));
      if (q) params.set('q', q);
      if (accountType) params.set('accountType', accountType);
      if (packageType) params.set('packageType', packageType);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/chat/conversations${query}`);
    },
    waitingCount: () => request('/cms/api/admin/chat/conversations/waiting-count'),
    statusCounts: ({ fromDate = '', toDate = '' } = {}) => {
      const params = new URLSearchParams();
      if (fromDate) params.set('fromDate', fromDate);
      if (toDate) params.set('toDate', toDate);
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/chat/conversations/status-counts${query}`);
    },
    dashboard: () => request('/cms/api/admin/chat/dashboard'),
    agentPhotos: () => request('/cms/api/admin/chat/agent-photos'),
    insightsReport: ({ fromDate, toDate }) => {
      const params = new URLSearchParams({ fromDate, toDate });
      return request(`/cms/api/admin/chat/insights-report?${params.toString()}`);
    },
    performanceReport: ({ fromDate, toDate }) => {
      const params = new URLSearchParams({ fromDate, toDate });
      return request(`/cms/api/admin/chat/performance-report?${params.toString()}`);
    },
    messages: (id, afterId = 0) => request(`/cms/api/admin/chat/conversations/${id}/messages?afterId=${encodeURIComponent(afterId)}`),
    claim: (id) => request(`/cms/api/admin/chat/conversations/${id}/claim`, { method: 'POST' }),
    transferToBot: (id) => request(`/cms/api/admin/chat/conversations/${id}/transfer-to-bot`, { method: 'POST' }),
    startTicket: (id) => request(`/cms/api/admin/chat/conversations/${id}/ticket-draft/start`, { method: 'POST' }),
    confirmTicket: (id) => request(`/cms/api/admin/chat/conversations/${id}/ticket-draft/confirm`, { method: 'POST' }),
    cancelTicket: (id) => request(`/cms/api/admin/chat/conversations/${id}/ticket-draft/cancel`, { method: 'POST' }),
    reply: (id, message) => request(`/cms/api/admin/chat/conversations/${id}/messages`, { method: 'POST', body: JSON.stringify({ message }) }),
    close: (id) => request(`/cms/api/admin/chat/conversations/${id}/close`, { method: 'POST' }),
  },
  whatsapp: {
    list: ({ status = '', page = 0, size = 20 } = {}) => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/whatsapp/conversations${query}`);
    },
    statusCounts: () => request('/cms/api/admin/whatsapp/conversations/status-counts'),
    messages: (id, afterId = 0) => request(`/cms/api/admin/whatsapp/conversations/${id}/messages?afterId=${encodeURIComponent(afterId)}`),
    reply: (id, message) => request(`/cms/api/admin/whatsapp/conversations/${id}/messages`, { method: 'POST', body: JSON.stringify({ message }) }),
    close: (id) => request(`/cms/api/admin/whatsapp/conversations/${id}/close`, { method: 'POST' }),
    reopen: (id) => request(`/cms/api/admin/whatsapp/conversations/${id}/reopen`, { method: 'POST' }),
    config: {
      get: () => request('/cms/api/admin/whatsapp/config'),
      update: (data) => request('/cms/api/admin/whatsapp/config', { method: 'PUT', body: JSON.stringify(data) }),
    },
  },
  epsTransactions: {
    // list(page, size, extraHeadersOrToken)
    // - extraHeadersOrToken: optional string token or object of extra headers
    list: (page = 0, size = 2000, extraHeadersOrToken) => {
      const queryPath = `/cms/api/payment/eps-transactions?page=${page}&size=${size}`;
      if (!extraHeadersOrToken) return request(queryPath);
      const headers = typeof extraHeadersOrToken === 'string'
        ? { Authorization: `Bearer ${extraHeadersOrToken}` }
        : extraHeadersOrToken;
      return request(queryPath, { headers });
    },
    search: ({ from = '', to = '', status = '', q = '', customerType = '', paymentType = '', paymentSource = '', page = 0, size = 10, firstOnly = false, accountType = '', paymentFor = '', cardType = '', purchaseKind = '', sort = '' } = {}) => {
      const params = new URLSearchParams();
      if (firstOnly) params.set('firstOnly', 'true');
      if (accountType) params.set('accountType', accountType);
      if (paymentFor) params.set('paymentFor', paymentFor);
      if (cardType) params.set('cardType', cardType);
      if (purchaseKind) params.set('purchaseKind', purchaseKind);
      if (sort) params.set('sort', sort);
      if (from) params.set('from', from);
      if (to) params.set('to', to);
      if (status) params.set('status', status);
      if (q) params.set('q', q);
      if (customerType) params.set('customerType', customerType);
      if (paymentType) params.set('paymentType', paymentType);
      if (paymentSource) params.set('paymentSource', paymentSource);
      params.set('page', String(page));
      params.set('size', String(size));
      return request(`/cms/api/payment/eps-transactions/search?${params.toString()}`);
    },
    // Dropdown values (account type, payment for, card type) from all EPS history.
    filterOptions: ({ firstOnly = false } = {}) => request(`/cms/api/payment/eps-transactions/filter-options${firstOnly ? '?firstOnly=true' : ''}`),
    reconcile: (merchantTransactionIds) => request('/cms/api/admin/eps-reconciliation', {
      method: 'POST',
      body: JSON.stringify({ merchantTransactionIds }),
    }),
    // Replays the EPS success callback (same as /payment/callback). The backend re-verifies the
    // transaction live with EPS before provisioning, and skips payments already provisioned.
    replayCallback: ({ merchantTransactionId, epsTransactionId = '' }) => request('/cms/api/paymentcallback/process', {
      method: 'POST',
      body: JSON.stringify({
        Status: 'Success',
        MerchantTransactionId: merchantTransactionId,
        EPSTransactionId: epsTransactionId,
        ErrorCode: '',
        ErrorMessage: '',
      }),
    }),
  },
  epsLedger: {
    get: () => request('/cms/api/admin/eps-ledger'),
    refundableTransactions: () => request('/cms/api/admin/eps-ledger/refundable-transactions'),
    createTransfer: (data) => request('/cms/api/admin/eps-ledger/transfers', { method: 'POST', body: JSON.stringify(data) }),
    createRefund: (data) => request('/cms/api/admin/eps-ledger/refunds', { method: 'POST', body: JSON.stringify(data) }),
  },
  epsAnalytics: {
    live: ({ from = '', to = '', granularity = '', firstOnly = false } = {}) => {
      const params = new URLSearchParams();
      if (from) params.set('from', from);
      if (to) params.set('to', to);
      if (granularity) params.set('granularity', granularity);
      if (firstOnly) params.set('firstOnly', 'true');
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/payment/eps-analytics/live${query}`);
    },
    insights: ({ from = '', to = '', limit = 10, firstOnly = false } = {}) => {
      const params = new URLSearchParams();
      if (from) params.set('from', from);
      if (to) params.set('to', to);
      if (limit) params.set('limit', String(limit));
      if (firstOnly) params.set('firstOnly', 'true');
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/payment/eps-analytics/insights${query}`);
    },
  },
  contactMessages: {
    list: ({ page = 0, size = 50, status = '', q = '' } = {}) => {
      const qs = new URLSearchParams({ page: String(page), size: String(size) });
      if (status) qs.set('status', status);
      if (q) qs.set('q', q);
      return request(`/cms/api/admin/contact-messages?${qs.toString()}`);
    },
    stats: () => request('/cms/api/admin/contact-messages/stats'),
    markRead: (id) => request(`/cms/api/admin/contact-messages/${id}/read`, { method: 'PATCH' }),
    markUnread: (id) => request(`/cms/api/admin/contact-messages/${id}/unread`, { method: 'PATCH' }),
    markAllRead: () => request('/cms/api/admin/contact-messages/read-all', { method: 'PATCH' }),
    remove: (id) => request(`/cms/api/admin/contact-messages/${id}`, { method: 'DELETE' }),
  },
  feedback: {
    list: () => request('/cms/api/user-feedback'),
    markRead: (id) => request(`/cms/api/admin/feedback/${id}/read`, { method: 'PATCH' }),
    forUser: (userId) => request(`/cms/api/user-feedback-by-user?userId=${encodeURIComponent(userId)}`),
    save: (payload) => request('/cms/api/user-feedback', { method: 'POST', body: JSON.stringify(payload) }),
    existsForUsers: (userIds) => {
      const ids = [...new Set((userIds || []).filter((id) => id !== null && id !== undefined && id !== ''))];
      if (ids.length === 0) return Promise.resolve([]);
      const params = new URLSearchParams();
      params.set('userIds', ids.join(','));
      return request(`/cms/api/user-feedback/exists?${params.toString()}`);
    },
    latestDatesForUsers: (userIds) => {
      const ids = [...new Set((userIds || []).filter((id) => id !== null && id !== undefined && id !== ''))];
      if (ids.length === 0) return Promise.resolve([]);
      const params = new URLSearchParams();
      params.set('userIds', ids.join(','));
      return request(`/cms/api/user-feedback/latest-dates?${params.toString()}`);
    },
  },
  monitor: {
    ping: () => request('/cms/api/monitor/ping'),
    health: () => request('/cms/api/monitor/health'),
    server: () => request('/cms/api/monitor/server'),
    db: () => request('/cms/api/monitor/db'),
    insights: () => request('/cms/api/monitor/insights'),
    dbAdvice: () => request('/cms/api/monitor/db-advice'),
    tomcatLogs: () => request('/cms/api/monitor/tomcat-logs'),
    tomcatTail: ({ dir, file, lines = 300, grep = '' }) => request(`/cms/api/monitor/tomcat-logs/tail?dir=${dir}&file=${encodeURIComponent(file)}&lines=${lines}${grep ? `&grep=${encodeURIComponent(grep)}` : ''}`),
  },
  users: {
    list: (status = '', page = 0, size = 10, role = '') => {
      const params = new URLSearchParams();
      if (status) params.set('status', status);
      if (role) params.set('role', role);
      if (page) params.set('page', String(page));
      if (size) params.set('size', String(size));
      const query = params.toString() ? `?${params.toString()}` : '';
      return request(`/cms/api/admin/users${query}`);
    },
    create: (payload) => request('/cms/api/admin/users', { method: 'POST', body: JSON.stringify(payload) }),
    update: (id, payload) => request(`/cms/api/admin/users/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    toggleActive: (id) => request(`/cms/api/admin/users/${id}/toggle-active`, { method: 'POST' }),
    resetPassword: (id, newPassword) => request(`/cms/api/admin/users/${id}/reset-password`, {
      method: 'POST',
      body: JSON.stringify({ newPassword }),
    }),
  },
  // Call-center pages. The server decides what the logged-in admin may see (agents: only their own rows).
  roles: {
    list: () => request('/cms/api/admin/roles'),
    create: (body) => request('/cms/api/admin/roles', { method: 'POST', body: JSON.stringify(body) }),
    update: (code, body) => request(`/cms/api/admin/roles/${encodeURIComponent(code)}`, { method: 'PUT', body: JSON.stringify(body) }),
    remove: (code) => request(`/cms/api/admin/roles/${encodeURIComponent(code)}`, { method: 'DELETE' }),
  },
  callCenter: {
    meta: () => request('/cms/api/call-center/meta'),
    callLogs: (params = {}) => request(`/cms/api/call-center/call-logs?${callCenterQuery(params)}`),
    followups: (params = {}) => request(`/cms/api/call-center/follow-ups?${callCenterQuery(params)}`),
    dashboard: (params = {}) => request(`/cms/api/call-center/dashboard?${callCenterQuery(params)}`),
    callTrend: (params = {}) => request(`/cms/api/call-center/call-trend?${callCenterQuery(params)}`),
    closeFollowup: (id) => request(`/cms/api/crm-followups/${id}/close`, { method: 'PATCH' }),
    quickComments: (all = false) => request(`/cms/api/call-center/quick-comments${all ? '?all=true' : ''}`),
    createQuickComment: (body) => request('/cms/api/call-center/quick-comments', { method: 'POST', body: JSON.stringify(body) }),
    updateQuickComment: (id, body) => request(`/cms/api/call-center/quick-comments/${id}`, { method: 'PUT', body: JSON.stringify(body) }),
  },
  userProfiles: {
    list: (options = {}) => request('/cms/api/get-users', options),
    /** Server-side search, filters, sort and paging, plus stats and filter options. */
    page: (params = {}) => {
      const qs = new URLSearchParams(Object.entries(params).filter(([, v]) => v !== undefined && v !== null && v !== '' && v !== 'all'));
      return request(`/cms/api/get-users/page?${qs.toString()}`);
    },
    getById: (id) => request(`/cms/api/get-users/id/${id}`),
    getByPhone: (phoneNumber) => request(`/cms/api/get-users/phone/${encodeURIComponent(phoneNumber)}`),
    getRecordCounts: (id) => request(`/cms/api/get-users/id/${id}/record-counts`),
    getSubscriptions: (id) => request(`/cms/api/get-users/id/${id}/subscriptions`),
    getSummaryReport: (phoneNumber) => request(`/cms/api/get-users/summary/${encodeURIComponent(phoneNumber)}`),
    update: (id, payload) => request(`/cms/api/update-user/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
  },
  trial: {
    request: (payload) => request('/cms/api/trial/request', {
      method: 'POST',
      body: JSON.stringify(payload),
    }),
    funnel: (options = {}) => request('/cms/api/trial/funnel', options),
  },
  siteVisits: {
    list: (page = 0, size = 20) => request(`/cms/api/admin/site-visits?page=${page}&size=${size}`),
    summary: () => request('/cms/api/admin/site-visits/summary'),
  },
  referral: {
    referrals: {
      list: ({ status = '', referrerId = '', page = 0, size = 20 } = {}) => {
        const params = new URLSearchParams();
        if (status) params.set('status', status);
        if (referrerId) params.set('referrerId', String(referrerId));
        if (page) params.set('page', String(page));
        if (size) params.set('size', String(size));
        const query = params.toString() ? `?${params.toString()}` : '';
        return request(`/cms/api/admin/referral/referrals${query}`);
      },
      ledger: (userId, { page = 0, size = 20 } = {}) => {
        const params = new URLSearchParams();
        if (page) params.set('page', String(page));
        if (size) params.set('size', String(size));
        const query = params.toString() ? `?${params.toString()}` : '';
        return request(`/cms/api/admin/referral/referrals/${userId}/ledger${query}`);
      },
      setStatus: (id, status) =>
        request(`/cms/api/admin/referral/referrals/${id}/status`, { method: 'PUT', body: JSON.stringify({ status }) }),
    },
    commissions: {
      list: ({ referrerId = '', status = '', page = 0, size = 20 } = {}) => {
        const params = new URLSearchParams();
        if (referrerId) params.set('referrerId', String(referrerId));
        if (status) params.set('status', status);
        if (page) params.set('page', String(page));
        if (size) params.set('size', String(size));
        const query = params.toString() ? `?${params.toString()}` : '';
        return request(`/cms/api/admin/referral/commissions${query}`);
      },
      reverse: (id) => request(`/cms/api/admin/referral/commissions/${id}/reverse`, { method: 'POST' }),
    },
    withdrawals: {
      list: ({ status = '', page = 0, size = 20 } = {}) => {
        const params = new URLSearchParams();
        if (status) params.set('status', status);
        if (page) params.set('page', String(page));
        if (size) params.set('size', String(size));
        const query = params.toString() ? `?${params.toString()}` : '';
        return request(`/cms/api/admin/referral/withdrawals${query}`);
      },
      approve: (id) => request(`/cms/api/admin/referral/withdrawals/${id}/approve`, { method: 'POST' }),
      reject: (id, reason) => request(`/cms/api/admin/referral/withdrawals/${id}/reject`, { method: 'POST', body: JSON.stringify({ reason }) }),
      markPaid: (id, disbursementRef) => request(`/cms/api/admin/referral/withdrawals/${id}/mark-paid`, { method: 'POST', body: JSON.stringify({ disbursementRef }) }),
      markFailed: (id, reason) => request(`/cms/api/admin/referral/withdrawals/${id}/mark-failed`, { method: 'POST', body: JSON.stringify({ reason }) }),
    },
    dashboard: {
      summary: () => request('/cms/api/admin/referral/dashboard/summary'),
      partners: ({ tier = '', search = '', page = 0, size = 20 } = {}) =>
        request(`/cms/api/admin/referral/dashboard/partners${qs({ tier, search, page, size })}`),
      referredUsers: ({ referrerId = '', status = '', search = '', purchasedOnly = false, page = 0, size = 20 } = {}) =>
        request(`/cms/api/admin/referral/dashboard/referred-users${qs({ referrerId, status, search, purchasedOnly: purchasedOnly || '', page, size })}`),
      partnerPurchases: (userId, { page = 0, size = 20 } = {}) =>
        request(`/cms/api/admin/referral/dashboard/partners/${userId}/purchases${qs({ page, size })}`),
    },
    partners: {
      setTier: (userId, tier) =>
        request(`/cms/api/admin/referral/partners/${userId}/tier`, { method: 'PUT', body: JSON.stringify({ tier }) }),
    },
    tierPolicy: {
      list: () => request('/cms/api/admin/referral/tier-policy'),
      update: (tier, { firstSalePct, renewalPct }) =>
        request(`/cms/api/admin/referral/tier-policy/${tier}`, { method: 'PUT', body: JSON.stringify({ firstSalePct, renewalPct }) }),
    },
    packagePolicy: {
      list: () => request('/cms/api/admin/referral/package-policy'),
      update: (id, payload) =>
        request(`/cms/api/admin/referral/package-policy/${id}`, { method: 'PUT', body: JSON.stringify(payload) }),
    },
    config: {
      get: () => request('/cms/api/admin/referral/config'),
      update: (key, value) => request('/cms/api/admin/referral/config', { method: 'PUT', body: JSON.stringify({ key, value }) }),
    },
  },
};

export function setToken(token, expiresAt = '', expiresIn = '') {
  localStorage.setItem(STORAGE_KEYS.token, token);
  if (expiresAt) {
    localStorage.setItem(STORAGE_KEYS.expiresAt, expiresAt);
  } else {
    localStorage.removeItem(STORAGE_KEYS.expiresAt);
  }
  if (expiresIn) {
    localStorage.setItem(STORAGE_KEYS.expiresIn, String(expiresIn));
  } else {
    localStorage.removeItem(STORAGE_KEYS.expiresIn);
  }
  scheduleTokenExpiryLogout();
}

export function setAuthProfile(profile = {}) {
  const safeProfile = profile || {};
  localStorage.setItem(STORAGE_KEYS.username, safeProfile.username || '');
  localStorage.setItem(STORAGE_KEYS.fullName, safeProfile.userFullName || safeProfile.fullName || '');
  localStorage.setItem(STORAGE_KEYS.role, safeProfile.userRole || safeProfile.role || '');
  localStorage.setItem(STORAGE_KEYS.profilePhoto, safeProfile.profilePhoto || safeProfile.userPhoto || safeProfile.userProfilePhoto || safeProfile.avatar || '');
  if (safeProfile.expiresAt) {
    localStorage.setItem(STORAGE_KEYS.expiresAt, safeProfile.expiresAt);
  }
  if (safeProfile.expiresIn) {
    localStorage.setItem(STORAGE_KEYS.expiresIn, String(safeProfile.expiresIn));
  }
}

function callCenterQuery(params) {
  const search = new URLSearchParams();
  Object.entries(params).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== '') search.set(key, String(value));
  });
  return search.toString();
}

// Set at login when the password is a default one (username#123); the admin panel then forces a change.
const MUST_CHANGE_PASSWORD_KEY = 'cashboi_must_change_password';
export function setMustChangePassword(flag) {
  if (flag) localStorage.setItem(MUST_CHANGE_PASSWORD_KEY, '1');
  else localStorage.removeItem(MUST_CHANGE_PASSWORD_KEY);
}
export function mustChangePassword() {
  return localStorage.getItem(MUST_CHANGE_PASSWORD_KEY) === '1';
}

export function getAuthProfile() {
  return getStoredProfile();
}

export function clearToken() {
  if (authExpiryTimeoutId) {
    clearTimeout(authExpiryTimeoutId);
    authExpiryTimeoutId = null;
  }
  localStorage.removeItem(STORAGE_KEYS.token);
  localStorage.removeItem(MUST_CHANGE_PASSWORD_KEY);
  localStorage.removeItem(STORAGE_KEYS.username);
  localStorage.removeItem(STORAGE_KEYS.fullName);
  localStorage.removeItem(STORAGE_KEYS.role);
  localStorage.removeItem(STORAGE_KEYS.profilePhoto);
  localStorage.removeItem(STORAGE_KEYS.expiresAt);
  localStorage.removeItem(STORAGE_KEYS.expiresIn);
}

export const monitorApi = adminApi.monitor;

export function isLoggedIn() {
  return !!getToken();
}

if (typeof window !== 'undefined') {
  scheduleTokenExpiryLogout();
}
