import { useCashboiPath } from '../../cashboi/useCashboiPath';
import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { CalendarDays, Clock, FolderOpen, Link2, User } from 'lucide-react';
import { FaArrowLeft, FaFacebook, FaLinkedin, FaWhatsapp } from 'react-icons/fa6';
import Seo, { JsonLd, SITE_URL, PLAY_STORE_URL, DEFAULT_OG_IMAGE } from '../../cashboi/components/Seo';
import '../../cashboi/blog.css';
import { PageHero, PlayButton, SmartLink } from '../../cashboi/components/site/ui';

export default function BlogPost({ blog, relatedBlogs = [] }) {
  const cashboiPath = useCashboiPath();
  const [copied, setCopied] = useState(false);

  if (!blog) {
    return (
      <main className="ws-content">
        <PageHero title="লেখাটি খুঁজে পাওয়া যায়নি">
          <SmartLink to="/blog" target="_blank" className="ws-btn ws-btn--outline">ব্লগে ফিরুন</SmartLink>
        </PageHero>
      </main>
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
    return date.toLocaleDateString('bn-BD', {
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
    author: { '@type': 'Person', name: blog.author || 'ক্যাশবই টিম' },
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
    <main className="ws-content cb-blog">
      <Seo
        title={blog.meta_title || `${blog.title} | CashBoi Blog`}
        description={blog.meta_description || blog.short_description || ''}
        path={cashboiPath(`/blog/${blog.slug}`)}
        type="article"
        image={image}
        keywords={[blog.category?.name].filter(Boolean)}
      />
      <JsonLd id="article" data={articleLd} />

      <PageHero tag={blog.category?.name || 'ক্যাশবই ব্লগ'} icon={FolderOpen} title={blog.title}>
        <SmartLink to="/home">হোম</SmartLink><span aria-hidden="true">/</span>
        <SmartLink to="/blog">ব্লগ</SmartLink>
      </PageHero>
      <section className="ws-section ws-bg-slate">
        <div className="ws-container">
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

              <div className="cb-detail-meta-items">
                {(blog.published_at || blog.created_at) && (
                  <span className="cb-detail-meta-item">
                    <CalendarDays size={15} color="#009eff" />
                    {formatDate(blog.published_at || blog.created_at)}
                  </span>
                )}
                <span className="cb-detail-meta-item">
                  <User size={15} color="#009eff" />
                  {blog.author || 'ক্যাশবই টিম'}
                </span>
                {blog.reading_minutes ? (
                  <span className="cb-detail-meta-item">
                    <Clock size={15} color="#009eff" />
                    {blog.reading_minutes} মিনিটের লেখা
                  </span>
                ) : null}
              </div>

              <div
                className="cb-detail-body"
                dangerouslySetInnerHTML={{
                  __html: blog.description || blog.short_description || '<p>লেখা পাওয়া যায়নি।</p>',
                }}
              />

              <div className="cb-detail-share-footer">
                <strong>শেয়ার করুন</strong>
                <div className="cb-detail-social">
                  <a href={`https://www.facebook.com/sharer/sharer.php?u=${share}`} target="_blank" rel="noopener noreferrer" aria-label="Facebook"><FaFacebook /></a>
                  <a href={`https://wa.me/?text=${share}`} target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><FaWhatsapp /></a>
                  <a href={`https://www.linkedin.com/sharing/share-offsite/?url=${share}`} target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><FaLinkedin /></a>
                  <button type="button" onClick={copyLink} aria-label="লিংক কপি করুন" title="লিংক কপি করুন">
                    <Link2 size={17} />
                  </button>
                  {copied && <small role="status">লিংক কপি হয়েছে</small>}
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
                <h3 className="cb-sidebar-title">সাম্প্রতিক লেখা</h3>
                {relatedBlogs.length === 0 ? (
                  <p>আর কোনো লেখা নেই।</p>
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

              <a
                href={cashboiPath('/blog')}
                target="_blank"
                rel="noopener noreferrer"
                className="ws-btn ws-btn--outline"
              >
                <FaArrowLeft size={14} /> সব লেখা দেখুন
              </a>
            </aside>
          </div>
        </div>
      </section>
    </main>
  );
}
