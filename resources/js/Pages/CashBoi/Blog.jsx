import { useCashboiPath } from '../../cashboi/useCashboiPath';
import { useMemo, useState } from 'react';
import { Link } from '@inertiajs/react';
import { ArrowRight, BookOpen, Search } from 'lucide-react';
import { PageHero, SmartLink } from '../../cashboi/components/site/ui';
import '../../cashboi/blog.css';
import Seo, { JsonLd, SITE_URL } from '../../cashboi/components/Seo';

export default function Blog({ blogs = [], categories = [] }) {
  const cashboiPath = useCashboiPath();
  const [selectedCategory, setSelectedCategory] = useState('all');
  const [searchQuery, setSearchQuery] = useState('');

  const filteredBlogs = useMemo(() => {
    return blogs.filter((blog) => {
      const matchesCategory =
        selectedCategory === 'all' ||
        blog.category?.slug === selectedCategory;
      const q = searchQuery.trim().toLowerCase();
      const matchesSearch =
        !q ||
        blog.title?.toLowerCase().includes(q) ||
        blog.short_description?.toLowerCase().includes(q);
      return matchesCategory && matchesSearch;
    });
  }, [blogs, selectedCategory, searchQuery]);

  const truncateText = (text, maxLen) => {
    if (!text) return '';
    const plain = text.replace(/<[^>]+>/g, '');
    return plain.length >= maxLen ? `${plain.slice(0, maxLen)}...` : plain;
  };

  const formatDate = (dateStr) => {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    if (Number.isNaN(date.getTime())) return '';
    return date.toLocaleDateString('bn-BD', {
      month: 'short',
      day: '2-digit',
      year: 'numeric',
    });
  };

  const getImageUrl = (img) => {
    if (!img) return '/assets/cashboi%20web%20blog-03.svg';
    return img.startsWith('http') ? img : `/${img.replace(/^\/+/, '')}`;
  };

  const listLd = blogs.length
    ? {
        '@context': 'https://schema.org',
        '@type': 'Blog',
        name: 'CashBoi Blog',
        url: SITE_URL + cashboiPath(`/blog`),
        blogPost: blogs.slice(0, 20).map((b) => ({
          '@type': 'BlogPosting',
          headline: b.title,
          url: SITE_URL + cashboiPath(`/blog/${b.slug}`),
          datePublished: b.published_at || b.created_at,
        })),
      }
    : null;

  return (
    <main className="ws-content cb-blog">
      <Seo
        title="Blog | CashBoi"
        description="CashBoi Blog - Tips, guides, and updates for personal and business accounting."
        keywords={['CashBoi', 'Blog', 'Accounting']}
        path={cashboiPath('/blog')}
      />
      <JsonLd id="cashboi-blog-list" data={listLd} />

      <PageHero tag="ক্যাশবই ব্লগ" icon={BookOpen} title="ব্যবসা ও ব্যক্তিগত হিসাবের টিপস">
        <SmartLink to="/home">হোম</SmartLink><span aria-hidden="true">/</span>ব্লগ
      </PageHero>
      <section className="ws-section cb-blog-section">
        <div className="ws-container">
          {blogs.length === 0 ? (
            <p className="cb-blog-empty">এখনো কোনো লেখা প্রকাশিত হয়নি।</p>
          ) : (
            <>
              <div className="cb-blog-toolbar">
                <div className="cb-blog-cats">
                  <button
                    type="button"
                    onClick={() => setSelectedCategory('all')}
                    className="cb-blog-cat-btn" aria-pressed={selectedCategory === 'all'}
                  >
                    সব
                  </button>
                  {categories.map((cat) => (
                    <button
                      key={cat.id}
                      type="button"
                      onClick={() => setSelectedCategory(cat.slug)}
                      className="cb-blog-cat-btn" aria-pressed={selectedCategory === cat.slug}
                    >
                      {cat.name}
                    </button>
                  ))}
                </div>

                <label className="cb-blog-search">
                  <Search size={18} aria-hidden="true" />
                  <input type="search" placeholder="ব্লগ খুঁজুন" aria-label="ব্লগ খুঁজুন"
                    value={searchQuery} onChange={(e) => setSearchQuery(e.target.value)} />
                </label>
              </div>

              {filteredBlogs.length === 0 ? (
                <div className="cb-blog-empty">কোনো লেখা খুঁজে পাওয়া যায়নি।</div>
              ) : (
                <div className="cb-blog-grid">
                  {filteredBlogs.map((blog) => (
                    <article key={blog.id} className="cb-blog-card">
                      <Link href={cashboiPath(`/blog/${blog.slug}`)} className="cb-blog-card-img">
                        <img loading="lazy" src={getImageUrl(blog.image)} alt={blog.alt || blog.title} />
                      </Link>
                      <div className="cb-blog-card-body">
                        <div className="cb-blog-meta">
                          {(blog.published_at || blog.created_at) && (
                            <span className="cb-blog-date">
                              {formatDate(blog.published_at || blog.created_at)}
                            </span>
                          )}
                          {(blog.published_at || blog.created_at) && (
                            <span aria-hidden="true">•</span>
                          )}
                          <span className="cb-blog-author">
                            {blog.author || 'ক্যাশবই টিম'}
                          </span>
                        </div>

                        <h2 className="cb-blog-title">
                          <Link href={cashboiPath(`/blog/${blog.slug}`)}>
                            {blog.title?.length >= 85 ? `${blog.title.slice(0, 82)}...` : blog.title}
                          </Link>
                        </h2>

                        <p className="cb-blog-excerpt">
                          {truncateText(blog.short_description || blog.description, 115)}
                        </p>

                        <div>
                          <a href={cashboiPath(`/blog/${blog.slug}`)} target="_blank" rel="noopener noreferrer" className="cb-blog-readmore">
                            আরও পড়ুন <ArrowRight size={17} aria-hidden="true" />
                          </a>
                        </div>
                      </div>
                    </article>
                  ))}
                </div>
              )}
            </>
          )}
        </div>
      </section>
    </main>
  );
}
