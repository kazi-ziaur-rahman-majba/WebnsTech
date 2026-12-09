import { useEffect, useMemo, useState } from 'react';
import { publicApi, withFallback } from '../../cashboi/api';
import { FALLBACK_BLOG } from '../../cashboi/data/fallbackContent';
import BlogCard from '../../cashboi/components/BlogCard';
import Seo from '../../cashboi/components/Seo';

export default function Blog() {
  const [data, setData] = useState(FALLBACK_BLOG);
  const [activeCategory, setActiveCategory] = useState('সব');

  useEffect(() => {
    withFallback(() => publicApi.blog(), FALLBACK_BLOG).then(setData);
  }, []);

  const filteredPosts = useMemo(() => {
    if (!data?.posts) return [];
    if (activeCategory === 'সব') return data.posts;
    return data.posts.filter((p) => p.category?.name === activeCategory);
  }, [data, activeCategory]);

  const { hero, categories } = data;

  return (
    <div>
      <Seo
        title="ব্লগ"
        description="হিসাব-নিকাশ, ব্যবসা পরিচালনা ও আর্থিক ব্যবস্থাপনা নিয়ে ক্যাশবইয়ের ব্লগ পড়ুন।"
        path="/blog"
      />
      {hero && (
        <div className="page-hero" style={{ backgroundImage: "url('/assets/pageBanner.svg')", backgroundSize: 'cover', backgroundPosition: 'center', height: '250px' }}>
          <h1>{hero.title}</h1>
          <p>{hero.subtitle}</p>
        </div>
      )}

      <div className="section">
        <div className="section-inner">
          <div className="blog-filter-bar">
            <button
              className={`blog-filter-btn ${activeCategory === 'সব' ? 'active' : ''}`}
              onClick={() => setActiveCategory('সব')}
            >
              সব
            </button>
            {categories?.map((c) => (
              <button
                key={c.id}
                className={`blog-filter-btn ${activeCategory === c.name ? 'active' : ''}`}
                onClick={() => setActiveCategory(c.name)}
              >
                {c.name}
              </button>
            ))}
          </div>

          {filteredPosts.length === 0 ? (
            <div className="empty-state">এই ক্যাটাগরিতে এখনো কোনো পোস্ট নেই।</div>
          ) : (
            <div className="blog-grid">
              {filteredPosts.map((p) => (
                <BlogCard key={p.id} post={p} />
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
