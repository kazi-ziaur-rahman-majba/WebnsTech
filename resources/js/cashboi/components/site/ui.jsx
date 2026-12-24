import { useCashboiPath } from '../../useCashboiPath';
import { Link } from '@inertiajs/react';
import { PLAY_STORE_URL } from '../Seo';

/** Internal paths use the router unless target="_blank"; full URLs open in a new tab. */
export function SmartLink({ to, className, target, rel, children, ...rest }) {
  const cashboiPath = useCashboiPath();
  const href = cashboiPath(to || '/');
  if (href.startsWith('#')) {
    return <a href={href} className={className} {...rest}>{children}</a>;
  }
  if (/^(https?:|mailto:|tel:)/i.test(href)) {
    const resolvedTarget = /^https?:/i.test(href) ? (target ?? '_blank') : undefined;
    return <a href={href} className={className} target={resolvedTarget} rel={resolvedTarget === '_blank' ? (rel ?? 'noopener noreferrer') : rel} {...rest}>{children}</a>;
  }
  if (target === '_blank') {
    return <a href={href} className={className} target="_blank" rel={rel ?? 'noopener noreferrer'} {...rest}>{children}</a>;
  }
  return <Link href={href} className={className} {...rest}>{children}</Link>;
}

export function SectionHead({ tag, title, lead, align = 'center', light = false }) {
  if (!tag && !title && !lead) return null;
  return (
    <div className={`ws-head ws-head--${align}${light ? ' ws-head--light' : ''}`}>
      {tag && <span className="ws-eyebrow">{tag}</span>}
      {title && <h2>{title}</h2>}
      {lead && <p>{lead}</p>}
    </div>
  );
}

export function PlayStoreIcon({ size = 22 }) {
  return (
    <svg viewBox="0 0 24 24" width={size} height={size} aria-hidden="true">
      <path fill="#34A853" d="M3.6 1.8 13.5 12 3.6 22.2c-.4-.2-.6-.6-.6-1.1V2.9c0-.5.2-.9.6-1.1Z" />
      <path fill="#FBBC04" d="m17 8.5-3.5 3.5L17 15.5l3.9-2.2c.8-.5.8-1.6 0-2.1L17 8.5Z" />
      <path fill="#4285F4" d="M13.5 12 3.6 22.2c.3.2.8.2 1.2 0L17 15.5 13.5 12Z" />
      <path fill="#EA4335" d="M3.6 1.8c.4-.2.9-.2 1.2 0L17 8.5 13.5 12 3.6 1.8Z" />
    </svg>
  );
}

/** Google Play badge-style button. */
export function PlayButton({ url, label = 'Google Play থেকে ডাউনলোড', smallText = 'ডাউনলোড করুন', mainText = 'Google Play', className = '' }) {
  return (
    <a href={url || PLAY_STORE_URL} className={`ws-play ${className}`} target="_blank" rel="noopener noreferrer" aria-label={label}>
      <PlayStoreIcon />
      <span><small>{smallText}</small><b>{mainText}</b></span>
    </a>
  );
}

/** Top banner for inner pages. */
export function PageHero({ tag, icon: BadgeIcon, title, subtitle, image, imageAlt, children }) {
  const comma = image && typeof title === 'string' ? title.indexOf(', ') : -1;
  return (
    <header className={image ? 'cb-intro cb-intro--split' : 'cb-intro'}>
      <div className="ws-container">
        <div>
          {tag && (
            <span className="ws-hero-label">
              {BadgeIcon && <BadgeIcon size={17} aria-hidden="true" />}{tag}
            </span>
          )}
          <h1>
            {comma > 0 ? <>{title.slice(0, comma + 1)} <span>{title.slice(comma + 2)}</span></> : title}
          </h1>
          {subtitle && <p>{subtitle}</p>}
          {children && <div className="cb-actions">{children}</div>}
        </div>
        {image && <img className="cb-intro-image" src={image} alt={imageAlt || ''} />}
      </div>
    </header>
  );
}

export function DownloadButton({ url }) {
  return (
    <SmartLink to={url} target="_blank" className="ws-btn ws-btn--primary">
      <PlayStoreIcon size={21} /> Google Play থেকে ডাউনলোড করুন
    </SmartLink>
  );
}

/** Closing call-to-action band. */
export function CtaBand({ eyebrow, title, text, playUrl, playSmallText, playLabel, primary, secondary }) {
  return (
    <section className="ws-cta">
      <div className="ws-container ws-cta-inner">
        <div>
          {eyebrow && <p className="ws-cta-eyebrow">{eyebrow}</p>}
          <h2>{title}</h2>
          {text && <p>{text}</p>}
        </div>
        <div className="ws-cta-actions">
          <PlayButton url={playUrl} smallText={playSmallText} mainText={playLabel} />
          {primary}
          {secondary}
        </div>
      </div>
    </section>
  );
}
