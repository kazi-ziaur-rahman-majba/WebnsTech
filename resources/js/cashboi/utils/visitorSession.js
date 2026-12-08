const VISITOR_SESSION_KEY = 'cb_visitor_session';

// Shared across every page (including standalone ones outside PublicLayout, like the
// subscribe/payment funnel) so a visitor's site-visit log entries all carry the same session id.
export function getOrCreateVisitorSessionId() {
  try {
    let id = sessionStorage.getItem(VISITOR_SESSION_KEY);
    if (!id) {
      id = window.crypto?.randomUUID?.() || `${Date.now()}-${Math.random().toString(16).slice(2)}`;
      sessionStorage.setItem(VISITOR_SESSION_KEY, id);
    }
    return id;
  } catch {
    return '';
  }
}
