import { createContext, useCallback, useContext, useEffect, useMemo, useRef, useState } from 'react';
import { subscribeApiLoading } from '../api';

const ToastContext = createContext(null);
const LoadingContext = createContext(false);

// keep the bar visible at least this long once shown, so fast (e.g. localhost)
// requests still produce a perceptible pulse instead of a flash faster than the eye can see
const MIN_VISIBLE_MS = 400;

export function ToastProvider({ children }) {
  const [toasts, setToasts] = useState([]);
  const [isLoading, setIsLoading] = useState(false);
  const shownAtRef = useRef(null);
  const hideTimeoutRef = useRef(null);

  useEffect(() => {
    const unsubscribe = subscribeApiLoading((loading) => {
      if (hideTimeoutRef.current) {
        clearTimeout(hideTimeoutRef.current);
        hideTimeoutRef.current = null;
      }
      if (loading) {
        if (!shownAtRef.current) shownAtRef.current = Date.now();
        setIsLoading(true);
        return;
      }
      const elapsed = shownAtRef.current ? Date.now() - shownAtRef.current : MIN_VISIBLE_MS;
      const remaining = Math.max(0, MIN_VISIBLE_MS - elapsed);
      hideTimeoutRef.current = setTimeout(() => {
        setIsLoading(false);
        shownAtRef.current = null;
      }, remaining);
    });
    return () => {
      unsubscribe();
      if (hideTimeoutRef.current) clearTimeout(hideTimeoutRef.current);
    };
  }, []);

  const removeToast = useCallback((id) => {
    setToasts((prev) => prev.filter((toast) => toast.id !== id));
  }, []);

  const addToast = useCallback((type, message) => {
    const id = `${Date.now()}-${Math.random().toString(36).slice(2)}`;
    setToasts((prev) => [...prev, { id, type, message }]);
    window.setTimeout(() => removeToast(id), 3200);
  }, [removeToast]);

  const value = useMemo(() => ({
    success: (message) => addToast('success', message),
    error: (message) => addToast('error', message),
  }), [addToast]);

  return (
    <LoadingContext.Provider value={isLoading}>
      <ToastContext.Provider value={value}>
        {children}
        <div className={`global-progress-bar${isLoading ? ' active' : ''}`} aria-hidden="true">
          <div className="global-progress-bar-fill" />
        </div>
        <div className="toast-container" aria-live="polite" aria-atomic="true">
          {toasts.map((toast) => (
            <div key={toast.id} className={`toast toast-${toast.type}`}>
              <div className="toast-icon" aria-hidden="true">
                {toast.type === 'success' ? '✓' : '!'}
              </div>
              <div className="toast-body">
                <div className="toast-title">{toast.type === 'success' ? 'সফল' : 'ত্রুটি'}</div>
                <div className="toast-message">{toast.message}</div>
              </div>
              <button type="button" className="toast-close" onClick={() => removeToast(toast.id)} aria-label="Close notification">
                ×
              </button>
            </div>
          ))}
        </div>
      </ToastContext.Provider>
    </LoadingContext.Provider>
  );
}

export function useToast() {
  const context = useContext(ToastContext);
  if (!context) {
    throw new Error('useToast must be used within a ToastProvider');
  }
  return context;
}
