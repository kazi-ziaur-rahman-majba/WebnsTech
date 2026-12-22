import { useCashboiPath } from '../../cashboi/useCashboiPath';
import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { CalendarDays, Clock, FolderOpen, Link2, User } from 'lucide-react';
import { FaArrowLeft, FaFacebook, FaLinkedin, FaWhatsapp } from 'react-icons/fa6';
import Seo, { JsonLd, SITE_URL, PLAY_STORE_URL, DEFAULT_OG_IMAGE } from '../../cashboi/components/Seo';
import { PlayButton } from '../../cashboi/components/site/ui';

export default function BlogPost({ blog, relatedBlogs = [] }) {
  const cashboiPath = useCashboiPath();
  const [copied, setCopied] = useState(false);

  if (!blog) {
    return (
      <section style={{ backgroundColor: '#f5f6f8', padding: '64px 16px', textAlign: 'center' }}>
        <div style={{ maxWidth: '600px', margin: '0 auto', background: '#fff', padding: '32px', borderRadius: '8px' }}>
          Blog post not found.
        </div>
      </section>
    );
  }

  const url = SITE_URL + cashboiPath(`/blog/${blog.slug}`);
  const getImageUrl = (img) => {
    if (!img) return DEFAULT_OG_IMAGE;
    return img.startsWith('http') ? img : `/${img.replace(/^\/+/, '')}`;
  };
  const image = getImageUrl(blog.image);
  const share = encodeURIComponent(url);

  const formatDate = (dateStr) => {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    if (Number.isNaN(date.getTime())) return '';
    return date.toLocaleDateString('en-US', {
      day: '2-digit',
      month: 'long',
      year: 'numeric',
    });
  };

  const articleLd = {
    '@context': 'https://schema.org',
    '@type': 'BlogPosting',
    headline: blog.title,
    description: blog.meta_description || blog.short_description || '',
    datePublished: blog.published_at || blog.created_at,
    image,
    mainEntityOfPage: url,
    author: { '@type': 'Person', name: blog.author || 'CashBoi Team' },
    publisher: { '@id': `${SITE_URL}/#organization` },
  };

  async function copyLink() {
    try {
      await navigator.clipboard.writeText(url);
      setCopied(true);
      setTimeout(() => setCopied(false), 1800);
    } catch {
      /* ignore */
    }
  }

  return (
    <>
      <Seo
        title={blog.meta_title || `${blog.title} | CashBoi Blog`}
        description={blog.meta_description || blog.short_description || ''}
        path={cashboiPath(`/blog/${blog.slug}`)}
        type="article"
        image={image}
        keywords={[blog.category?.name].filter(Boolean)}
      />
      <JsonLd id="article" data={articleLd} />

      <style>{`
        .cb-detail-hero-banner {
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
        .cb-detail-hero-banner nav {
          background: transparent !important;
          border: none !important;
          box-shadow: none !important;
        }
        .cb-detail-hero-title {
          color: #111827;
          font-size: 26px;
          font-weight: 700;
          margin: 0 0 8px 0;
          line-height: 1.3;
        }
        .cb-detail-section {
          background-color: #f5f6f8;
          width: 100vw;
          margin-left: calc(50% - 50vw);
          padding: 48px 0;
        }
        .cb-detail-container {
          width: 100%;
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 20px;
        }
        .cb-detail-grid {
          display: grid;
          grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
          gap: 24px;
          align-items: start;
        }
        @media (max-width: 991.98px) {
          .cb-detail-grid {
            grid-template-columns: 1fr;
          }
        }
        @media (max-width: 639.98px) {
          .cb-detail-hero-title {
            font-size: 20px;
          }
          .cb-detail-hero-banner {
            height: 160px;
            padding: 24px 0;
          }
          .cb-detail-section {
            padding: 32px 0;
          }
        }
        .cb-detail-card {
          background: #ffffff;
          border-radius: 8px;
          padding: 28px;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .cb-detail-featured-img {
          width: 100%;
          max-height: 420px;
          object-fit: cover;
          border-radius: 6px;
          margin-bottom: 20px;
          display: block;
        }
        .cb-detail-meta-row {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
          margin-bottom: 16px;
          padding-bottom: 14px;
          border-bottom: 1px solid #f1f5f9;
        }
        .cb-detail-meta-items {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 16px;
          font-size: 13.5px;
          color: #4b5563;
        }
        .cb-detail-meta-item {
          display: inline-flex;
          align-items: center;
          gap: 6px;
        }
        .cb-detail-social {
          display: flex;
          align-items: center;
          gap: 10px;
        }
        .cb-detail-social a,
        .cb-detail-social button {
          color: #4b5563;
          font-size: 17px;
          background: transparent;
          border: none;
          cursor: pointer;
          padding: 4px;
          display: inline-flex;
          align-items: center;
          transition: color 0.2s ease;
        }
        .cb-detail-social a:hover,
        .cb-detail-social button:hover {
          color: #009eff;
        }
        .cb-detail-main-title {
          font-size: 26px;
          font-weight: 700;
          color: #111827;
          line-height: 1.35;
          margin: 0 0 20px 0;
        }
        .cb-detail-body {
          font-size: 16px;
          line-height: 1.8;
          color: #374151;
        }
        .cb-detail-body p {
          margin-bottom: 16px;
        }
        .cb-detail-share-footer {
          margin-top: 32px;
          padding-top: 20px;
          border-top: 1px solid #e5e7eb;
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 14px;
          margin-bottom: 24px;
        }
        .cb-sidebar-card {
          background: #ffffff;
          border-radius: 8px;
          padding: 22px;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
          margin-bottom: 20px;
        }
        .cb-sidebar-title {
          font-size: 18px;
          font-weight: 700;
          color: #111827;
          margin: 0 0 16px 0;
          padding-bottom: 10px;
          border-bottom: 2px solid #009eff;
          display: inline-block;
        }
        .cb-recent-item {
          display: flex;
          gap: 12px;
          align-items: center;
          text-decoration: none;
          padding: 10px 0;
          border-bottom: 1px solid #f1f5f9;
        }
        .cb-recent-item:last-child {
          border-bottom: none;
          padding-bottom: 0;
        }
        .cb-recent-thumb {
          width: 72px;
          height: 54px;
          border-radius: 4px;
          object-fit: cover;
          flex-shrink: 0;
          background: #e5e7eb;
        }
        .cb-recent-title {
          font-size: 14px;
          font-weight: 600;
          color: #111827;
          line-height: 1.35;
          margin-bottom: 4px;
        }
        .cb-recent-item:hover .cb-recent-title {
          color: #009eff;
        }
        .cb-recent-date {
          font-size: 12px;
          color: #009eff;
          font-weight: 500;
        }
        .ws-article-cta .ws-play,
        .ws-article-cta .ws-play small,
        .ws-article-cta .ws-play b {
          color: #ffffff !important;
        }
      `}</style>

      {/* Top Breadcrumb Banner */}
      <section className="cb-detail-hero-banner">
        <div className="cb-detail-container" style={{ textAlign: 'center', position: 'relative', zIndex: 2 }}>
          <h1 className="cb-detail-hero-title">{blog.title}</h1>
          <nav aria-label="breadcrumb">
            <div style={{ display: 'flex', justifyContent: 'center', alignItems: 'center', gap: '8px', fontSize: '14px', fontWeight: 500, flexWrap: 'wrap' }}>
              <Link href={cashboiPath('/home')} style={{ color: 'rgba(255, 255, 255, 0.92)', textDecoration: 'none' }}>
                Home
              </Link>
              <span style={{ color: 'rgba(255, 255, 255, 0.85)', fontSize: '13px' }}>::</span>
              <Link href={cashboiPath('/blog')} style={{ color: 'rgba(255, 255, 255, 0.92)', textDecoration: 'none' }}>
                Blog
              </Link>
              <span style={{ color: 'rgba(255, 255, 255, 0.85)', fontSize: '13px' }}>::</span>
              <span style={{ color: '#ffffff', fontWeight: 700 }}>{blog.title}</span>
            </div>
          </nav>
        </div>
      </section>

      <section className="cb-detail-section">
        <div className="cb-detail-container">
          <div className="cb-detail-grid">
            {/* Left Column: Main Blog Content */}
            <article className="cb-detail-card">
              {blog.image && (
                <img
                  src={getImageUrl(blog.image)}
                  alt={blog.alt || blog.title}
                  className="cb-detail-featured-img"
                />
              )}

              <div className="cb-detail-meta-row">
                <div className="cb-detail-meta-items">
                  {blog.category?.name && (
                    <span className="cb-detail-meta-item">
                      <FolderOpen size={15} color="#009eff" />
                      {blog.category.name}
                    </span>
                  )}
                  {(blog.published_at || blog.created_at) && (
                    <span className="cb-detail-meta-item">
                      <CalendarDays size={15} color="#009eff" />
                      {formatDate(blog.published_at || blog.created_at)}
                    </span>
                  )}
                  <span className="cb-detail-meta-item">
                    <User size={15} color="#009eff" />
                    {blog.author || 'CashBoi Team'}
                  </span>
                  {blog.reading_minutes ? (
                    <span className="cb-detail-meta-item">
                      <Clock size={15} color="#009eff" />
                      {blog.reading_minutes} min read
                    </span>
                  ) : null}
                </div>

                <div className="cb-detail-social">
                  <a href={`https://www.facebook.com/sharer/sharer.php?u=${share}`} target="_blank" rel="noopener noreferrer" aria-label="Facebook"><FaFacebook /></a>
                  <a href={`https://wa.me/?text=${share}`} target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><FaWhatsapp /></a>
                  <a href={`https://www.linkedin.com/sharing/share-offsite/?url=${share}`} target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><FaLinkedin /></a>
                  <button type="button" onClick={copyLink} aria-label="Copy link" title="Copy URL">
                    <Link2 size={17} />
                  </button>
                </div>
              </div>

              <h1 className="cb-detail-main-title">{blog.title}</h1>

              <div
                className="cb-detail-body"
                dangerouslySetInnerHTML={{
                  __html: blog.description || blog.short_description || '<p>No content available.</p>',
                }}
              />

              <div className="cb-detail-share-footer">
                <span style={{ fontWeight: 700, color: '#111827', fontSize: '17px' }}>Share:</span>
                <div className="cb-detail-social">
                  <a href={`https://www.facebook.com/sharer/sharer.php?u=${share}`} target="_blank" rel="noopener noreferrer" aria-label="Facebook"><FaFacebook /></a>
                  <a href={`https://wa.me/?text=${share}`} target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><FaWhatsapp /></a>
                  <a href={`https://www.linkedin.com/sharing/share-offsite/?url=${share}`} target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><FaLinkedin /></a>
                  <button type="button" onClick={copyLink} aria-label="Copy link" title="Copy URL">
                    <Link2 size={17} />
                  </button>
                  {copied && <small style={{ color: '#009eff', fontWeight: 600 }}>URL Copied!</small>}
                </div>
              </div>

              <div className="ws-article-cta">
                <div>
                  <b>ক্যাশবই দিয়ে আপনার হিসাব আজই গুছিয়ে নিন</b>
                  <span>ব্যবসা ও ব্যক্তিগত হিসাব — এক অ্যাপে, সম্পূর্ণ ফ্রি।</span>
                </div>
                <PlayButton url={PLAY_STORE_URL} />
              </div>
            </article>

            {/* Right Column: Sidebar */}
            <aside>
              <div className="cb-sidebar-card">
                <h3 className="cb-sidebar-title">Recent Posts</h3>
                {relatedBlogs.length === 0 ? (
                  <p style={{ color: '#6b7280', fontSize: '14px', margin: 0 }}>No other posts available.</p>
                ) : (
                  <div>
                    {relatedBlogs.map((item) => (
                      <Link key={item.id} href={cashboiPath(`/blog/${item.slug}`)} className="cb-recent-item">
                        <img
                          src={item.image ? getImageUrl(item.image) : '/assets/cashboi%20web%20blog-01.svg'}
                          alt={item.alt || item.title}
                          className="cb-recent-thumb"
                        />
                        <div>
                          <div className="cb-recent-title">{item.title}</div>
                          <div className="cb-recent-date">{formatDate(item.published_at || item.created_at)}</div>
                        </div>
                      </Link>
                    ))}
                  </div>
                )}
              </div>

              <Link
                href={cashboiPath('/blog')}
                style={{
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'center',
                  gap: '8px',
                  background: '#009eff',
                  color: '#ffffff',
                  padding: '12px 20px',
                  borderRadius: '6px',
                  fontWeight: 600,
                  textDecoration: 'none',
                }}
              >
                <FaArrowLeft size={14} /> Back to All Blogs
              </Link>
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
