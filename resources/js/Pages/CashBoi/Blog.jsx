import { useEffect, useMemo, useState } from 'react';
import { publicApi, withFallback, cachedOr } from '../../cashboi/api';
import { FALLBACK_BLOG } from '../../cashboi/data/fallbackContent';
import BlogCard from '../../cashboi/components/BlogCard';
import Seo, { JsonLd, SITE_URL } from '../../cashboi/components/Seo';
import { useContent } from '../../cashboi/content/useContent';
import { PageHero } from '../../cashboi/components/site/ui';

export default function Blog() {
  const [data, setData] = useState(() => cachedOr('/cms/api/public/blog', FALLBACK_BLOG));
  const [active, setActive] = useState('all');
  const c = useContent('blog');
  const { t } = c;

  useEffect(() => {
    withFallback(() => publicApi.blog(), FALLBACK_BLOG).then(setData);
  }, []);

  const { hero, categories, posts = [] } = data;
  const filtered = useMemo(() => (active === 'all' ? posts : posts.filter((p) => String(p.category?.id) === active)), [posts, active]);
  const usedCats = (categories || []).filter((cat) => posts.some((p) => p.category?.id === cat.id));

  const listLd = posts.length ? {
    '@context': 'https://schema.org',
    '@type': 'Blog',
    name: 'ক্যাশবই ব্লগ',
    url: `${SITE_URL}/blog`,
    blogPost: posts.slice(0, 20).map((p) => ({ '@type': 'BlogPosting', headline: p.title, url: `${SITE_URL}/blog/${p.id}`, datePublished: p.publishedDate })),
  } : null;

  return (
    <>
      <Seo title={t(c.seo.title)} description={t(c.seo.description)} keywords={c.seo.keywords || []} path="/blog" />
      <JsonLd id="blog-list" data={listLd} />
      <PageHero tag="ব্লগ" title={hero?.title || 'ক্যাশবই ব্লগ'} subtitle={hero?.subtitle} />

      <section className="ws-section">
        <div className="ws-container">
          {usedCats.length > 0 && (
            <div className="ws-filter" role="tablist">
              <button type="button" className={active === 'all' ? 'on' : ''} onClick={() => setActive('all')}>{c.list.allLabel}</button>
              {usedCats.map((cat) => (
                <button key={cat.id} type="button" className={active === String(cat.id) ? 'on' : ''} onClick={() => setActive(String(cat.id))}>{cat.name}</button>
              ))}
            </div>
          )}

          {filtered.length === 0 ? (
            <div className="ws-empty">{c.list.empty}</div>
          ) : (
            <div className="ws-grid ws-grid--3">
              {filtered.map((p, i) => <BlogCard key={p.id} post={p} featured={i === 0 && active === 'all' && filtered.length > 2} />)}
            </div>
          )}
        </div>
      </section>
    </>
  );
}
