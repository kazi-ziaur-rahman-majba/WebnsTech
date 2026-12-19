// Loads Google reCAPTCHA v3 and fetches a token, gated on VITE_RECAPTCHA_SITE_KEY being set.
// Mirrors the backend's RecaptchaService, which likewise no-ops (with a warning) until
// recaptcha.secret-key is configured — so the feature request board works end-to-end before
// a real reCAPTCHA v3 site is provisioned at https://www.google.com/recaptcha/admin.
let scriptLoadPromise = null;

function siteKey() {
  return typeof import.meta !== 'undefined' ? import.meta.env?.VITE_RECAPTCHA_SITE_KEY : undefined;
}

function loadScript(key) {
  if (scriptLoadPromise) return scriptLoadPromise;
  scriptLoadPromise = new Promise((resolve, reject) => {
    if (window.grecaptcha) {
      resolve(window.grecaptcha);
      return;
    }
    const script = document.createElement('script');
    script.src = `https://www.google.com/recaptcha/api.js?render=${key}`;
    script.async = true;
    script.onload = () => resolve(window.grecaptcha);
    script.onerror = () => reject(new Error('reCAPTCHA script failed to load'));
    document.head.appendChild(script);
  });
  return scriptLoadPromise;
}

/** Returns a fresh reCAPTCHA v3 token for the given action, or null if no site key is configured. */
export async function getRecaptchaToken(action) {
  const key = siteKey();
  if (!key) return null;
  try {
    const grecaptcha = await loadScript(key);
    return await new Promise((resolve) => {
      grecaptcha.ready(() => {
        grecaptcha.execute(key, { action }).then(resolve).catch(() => resolve(null));
      });
    });
  } catch {
    return null;
  }
}
