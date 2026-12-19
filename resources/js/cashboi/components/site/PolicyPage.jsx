import { useEffect, useState } from 'react';
import { publicApi, withFallback } from '../../api';
import { FALLBACK_SITE_SETTINGS } from '../../data/fallbackContent';
import Seo from '../Seo';
import { PageHero } from './ui';

/** Privacy, refund and referral terms share one layout; the text is HTML from site settings. */
export default function PolicyPage({ field, title, description, path, tag = 'আইনি তথ্য' }) {
  const fallback = FALLBACK_SITE_SETTINGS[`${field}Bn`] || FALLBACK_SITE_SETTINGS[`${field}En`] || '';
  const [html, setHtml] = useState(fallback);

  useEffect(() => {
    withFallback(() => publicApi.siteSettings(), FALLBACK_SITE_SETTINGS)
      .then((s) => setHtml(s?.[`${field}Bn`] || s?.[`${field}En`] || fallback));
  }, [field, fallback]);

  return (
    <>
      <Seo title={title} description={description} path={path} />
      <PageHero tag={tag} title={title} />
      <section className="ws-section ws-section--alt">
        <div className="ws-container">
          <div className="ws-policy">
            {html ? <div dangerouslySetInnerHTML={{ __html: html }} /> : <p>এই পেজের বিষয়বস্তু এখনও যোগ করা হয়নি।</p>}
          </div>
        </div>
      </section>
    </>
  );
}
