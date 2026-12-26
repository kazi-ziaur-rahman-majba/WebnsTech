import { createContext, useContext, useEffect, useRef, useState } from 'react';
import { subscribeApiLoading } from '../api';

const ToastContext = createContext(null);
const LoadingContext = createContext(false);

// keep the bar visible at least this long once shown, so fast (e.g. localhost)
// requests still produce a perceptible pulse instead of a flash faster than the eye can see
const MIN_VISIBLE_MS = 400;

function notify(type, message) {
  document.dispatchEvent(new CustomEvent('app:toast', { detail: { type, message } }));
}

const notifications = {
  success: (message) => notify('success', message),
  error: (message) => notify('error', message),
};

export function ToastProvider({ children }) {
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

  return (
    <LoadingContext.Provider value={isLoading}>
      <ToastContext.Provider value={notifications}>
        {children}
        <div className={`global-progress-bar${isLoading ? ' active' : ''}`} aria-hidden="true">
          <div className="global-progress-bar-fill" />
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
