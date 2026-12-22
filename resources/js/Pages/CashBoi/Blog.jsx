import { useCashboiPath } from '../../cashboi/useCashboiPath';
import { useMemo, useState } from 'react';
import { Link } from '@inertiajs/react';
import { FaArrowRight } from 'react-icons/fa6';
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
    return date.toLocaleDateString('en-US', {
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
    <>
      <Seo
        title="Blog | CashBoi"
        description="CashBoi Blog - Tips, guides, and updates for personal and business accounting."
        keywords={['CashBoi', 'Blog', 'Accounting']}
        path={cashboiPath('/blog')}
      />
      <JsonLd id="cashboi-blog-list" data={listLd} />

      <style>{`
        .cb-blog-hero-banner {
          background-image: url('/assets/cashboi%20web%20blog-03.svg');
          background-size: cover;
          background-position: center;
          height: 250px;
          width: 100vw;
          margin-left: calc(50% - 50vw);
          display: flex;
          align-items: center;
          position: relative;
          overflow: hidden;
        }
        .cb-blog-hero-banner nav {
          background: transparent !important;
          border: none !important;
          box-shadow: none !important;
        }
        .cb-blog-hero-title {
          color: #111827;
          font-size: 28px;
          font-weight: 700;
          margin: 0 0 8px 0;
        }
        .cb-blog-section {
          background-color: #f5f6f8;
          min-height: 60vh;
          width: 100vw;
          margin-left: calc(50% - 50vw);
          padding: 48px 0;
        }
        .cb-blog-container {
          width: 100%;
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 20px;
        }
        .cb-blog-toolbar {
          display: flex;
          flex-wrap: nowrap;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
          margin-bottom: 24px;
        }
        .cb-blog-cats {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 8px;
          flex: 1;
          min-width: 0;
        }
        .cb-blog-cat-btn {
          border: none;
          border-radius: 999px;
          padding: 8px 14px;
          font-size: 13.5px;
          font-weight: 600;
          cursor: pointer;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
          transition: all 0.2s ease;
          background-color: #ffffff;
          color: #374151;
          line-height: 1.25;
          white-space: nowrap;
        }
        .cb-blog-cat-btn:hover {
          background-color: #e0f2fe;
          color: #009eff;
        }
        .cb-blog-cat-btn.active {
          background-color: #009eff;
          color: #ffffff;
        }
        .cb-blog-search {
          width: 240px;
          flex-shrink: 0;
          border: 1.5px solid #009eff;
          border-radius: 999px;
          padding: 8px 16px;
          font-size: 14px;
          color: #111827;
          background-color: #ffffff;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
          outline: none;
          transition: border-color 0.2s ease;
        }
        .cb-blog-search:focus {
          border-color: #009eff;
        }
        @media (max-width: 991.98px) {
          .cb-blog-toolbar {
            flex-wrap: wrap;
          }
          .cb-blog-search {
            width: 100%;
          }
        }
        .cb-blog-search::placeholder {
          color: #9ca3af;
        }
        .cb-blog-grid {
          display: grid;
          grid-template-columns: repeat(3, minmax(0, 1fr));
          gap: 24px;
        }
        @media (max-width: 991.98px) {
          .cb-blog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
          }
        }
        @media (max-width: 639.98px) {
          .cb-blog-grid {
            grid-template-columns: 1fr;
          }
          .cb-blog-hero-title {
            font-size: 20px;
          }
          .cb-blog-hero-banner {
            height: 140px;
            padding: 32px 0;
          }
          .cb-blog-section {
            padding: 32px 0;
          }
        }
        .cb-blog-card {
          background: #ffffff;
          border-radius: 6px;
          overflow: hidden;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
          display: flex;
          flex-direction: column;
          transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .cb-blog-card:hover {
          transform: translateY(-3px);
          box-shadow: 0 8px 20px rgba(0, 0, 0, 0.09);
        }
        .cb-blog-card-img {
          display: block;
          height: 215px;
          overflow: hidden;
          background-color: #e5e7eb;
        }
        .cb-blog-card-img img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
        .cb-blog-card-body {
          padding: 16px;
          display: flex;
          flex-direction: column;
          flex: 1;
        }
        .cb-blog-meta {
          font-size: 12px;
          margin-bottom: 6px;
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 6px;
        }
        .cb-blog-date {
          color: #009eff;
          font-weight: 600;
        }
        .cb-blog-author {
          color: #6b7280;
        }
        .cb-blog-title {
          font-size: 17px;
          font-weight: 700;
          line-height: 1.35;
          color: #111827;
          margin: 0 0 8px 0;
        }
        .cb-blog-title a {
          color: #111827;
          text-decoration: none;
        }
        .cb-blog-title a:hover {
          color: #009eff;
        }
        .cb-blog-excerpt {
          font-size: 13.5px;
          line-height: 1.5;
          color: #6b7280;
          margin: 0 0 14px 0;
          flex: 1;
        }
        .cb-blog-readmore {
          font-size: 12px;
          font-weight: 700;
          text-transform: uppercase;
          letter-spacing: 0.04em;
          color: #009eff;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 4px;
        }
        .cb-blog-empty {
          background: #ffffff;
          border-radius: 6px;
          padding: 40px 24px;
          text-align: center;
          color: #6b7280;
          box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }
      `}</style>

      {/* Top Breadcrumb Banner */}
      <section className="cb-blog-hero-banner">
        <div className="cb-blog-container" style={{ textAlign: 'center', position: 'relative', zIndex: 2 }}>
          <h1 className="cb-blog-hero-title">Our Blog</h1>
          <nav aria-label="breadcrumb">
            <div style={{ display: 'flex', justifyContent: 'center', alignItems: 'center', gap: '8px', fontSize: '14px', fontWeight: 500 }}>
              <Link href={cashboiPath('/home')} style={{ color: 'rgba(255, 255, 255, 0.92)', textDecoration: 'none' }}>
                Home
              </Link>
              <span style={{ color: 'rgba(255, 255, 255, 0.85)', fontSize: '13px' }}>::</span>
              <span style={{ color: '#ffffff', fontWeight: 700 }}>Blog</span>
            </div>
          </nav>
        </div>
      </section>

      {/* Main Content */}
      <section className="cb-blog-section">
        <div className="cb-blog-container">
          {blogs.length === 0 ? (
            <div className="cb-blog-empty">
              <p style={{ fontSize: '20px', fontWeight: 600, color: '#111827', marginBottom: '6px' }}>
                No Blogs are Available Right Now
              </p>
              <p style={{ margin: 0 }}>Currently no Blogs are available.</p>
            </div>
          ) : (
            <>
              <div className="cb-blog-toolbar">
                <div className="cb-blog-cats">
                  <button
                    type="button"
                    onClick={() => setSelectedCategory('all')}
                    className={`cb-blog-cat-btn ${selectedCategory === 'all' ? 'active' : ''}`}
                  >
                    All
                  </button>
                  {categories.map((cat) => (
                    <button
                      key={cat.id}
                      type="button"
                      onClick={() => setSelectedCategory(cat.slug)}
                      className={`cb-blog-cat-btn ${selectedCategory === cat.slug ? 'active' : ''}`}
                    >
                      {cat.name}
                    </button>
                  ))}
                </div>

                <input
                  type="text"
                  className="cb-blog-search"
                  placeholder="Search blogs..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                />
              </div>

              {filteredBlogs.length === 0 ? (
                <div className="cb-blog-empty">No matching blogs found.</div>
              ) : (
                <div className="cb-blog-grid">
                  {filteredBlogs.map((blog) => (
                    <article key={blog.id} className="cb-blog-card">
                      <Link href={cashboiPath(`/blog/${blog.slug}`)} className="cb-blog-card-img">
                        <img src={getImageUrl(blog.image)} alt={blog.alt || blog.title} />
                      </Link>
                      <div className="cb-blog-card-body">
                        <div className="cb-blog-meta">
                          {(blog.published_at || blog.created_at) && (
                            <span className="cb-blog-date">
                              {formatDate(blog.published_at || blog.created_at)}
                            </span>
                          )}
                          {(blog.published_at || blog.created_at) && (
                            <span style={{ color: '#9ca3af' }}>•</span>
                          )}
                          <span className="cb-blog-author">
                            By {blog.author || 'CashBoi Team'}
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
                          <Link href={cashboiPath(`/blog/${blog.slug}`)} className="cb-blog-readmore" style={{ display: 'inline-flex', alignItems: 'center', gap: '6px' }}>
                            Read More <FaArrowRight size={12} aria-hidden="true" />
                          </Link>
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
    </>
  );
}
