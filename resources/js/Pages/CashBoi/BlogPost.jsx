import { useEffect, useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { ArrowLeft, CalendarDays, Clock, Link2 } from 'lucide-react';
import { FaFacebook, FaLinkedin, FaWhatsapp } from 'react-icons/fa6';
import { publicApi, withFallback } from '../../cashboi/api';
import { getFallbackBlogPost } from '../../cashboi/data/fallbackContent';
import BlogCard, { excerptOf, formatBnDate } from '../../cashboi/components/BlogCard';
import BlogThumbnail from '../../cashboi/components/BlogThumbnail';
import Seo, { JsonLd, SITE_URL, PLAY_STORE_URL, DEFAULT_OG_IMAGE } from '../../cashboi/components/Seo';
import { PlayButton } from '../../cashboi/components/site/ui';

export default function BlogPost() {
  const { props } = usePage();
  const id = props?.id || (typeof window !== 'undefined' ? window.location.pathname.split('/').filter(Boolean).pop() : '');
  const [data, setData] = useState(() => getFallbackBlogPost(id));
  const [copied, setCopied] = useState(false);

  useEffect(() => {
    setData(getFallbackBlogPost(id));
    withFallback(() => publicApi.blogPost(id), getFallbackBlogPost(id)).then(setData);
  }, [id]);

  const { post, relatedPosts } = data;
  const paragraphs = (post.content || '').split(/\n{2,}/).map((p) => p.trim()).filter(Boolean);
  const url = `${SITE_URL}/blog/${id}`;
  const image = post.thumbnailImageUrl && /^https?:/.test(post.thumbnailImageUrl) ? post.thumbnailImageUrl : DEFAULT_OG_IMAGE;
  const share = encodeURIComponent(url);

  const articleLd = {
    '@context': 'https://schema.org',
    '@type': 'BlogPosting',
    headline: post.title,
    description: excerptOf(post.content),
    datePublished: post.publishedDate,
    image,
    mainEntityOfPage: url,
    inLanguage: 'bn-BD',
    author: { '@type': 'Organization', name: 'CashBoi (ক্যাশবই)' },
    publisher: { '@id': `${SITE_URL}/#organization` },
  };

  async function copyLink() {
    try { await navigator.clipboard.writeText(url); setCopied(true); setTimeout(() => setCopied(false), 1800); } catch { /* ignore */ }
  }

  return (
    <>
      <Seo title={post.title} description={excerptOf(post.content)} path={`/blog/${id}`} type="article" image={image} keywords={[post.category?.name].filter(Boolean)} />
      <JsonLd id="article" data={post.title ? articleLd : null} />

      <section className="ws-section">
        <div className="ws-container">
          <article className="ws-article">
            <Link href="/blog" className="ws-back"><ArrowLeft size={16} /> সব ব্লগ পোস্ট</Link>
            {post.category?.name && <span className="ws-post-tag">{post.category.name}</span>}
            <h1>{post.title}</h1>
            <div className="ws-article-meta">
              {post.publishedDate && <span><CalendarDays size={15} /> {formatBnDate(post.publishedDate)}</span>}
              {post.readingMinutes ? <span><Clock size={15} /> {post.readingMinutes} মিনিট পড়া</span> : null}
            </div>
            <BlogThumbnail post={post} className="ws-article-thumb" />
            <div className="ws-article-body">
              {paragraphs.length ? paragraphs.map((p, i) => <p key={i}>{p}</p>) : <p>এই পোস্টের কন্টেন্ট এখনও যোগ করা হয়নি।</p>}
            </div>

            <div className="ws-share">
              শেয়ার করুন:
              <a href={`https://www.facebook.com/sharer/sharer.php?u=${share}`} target="_blank" rel="noopener noreferrer" aria-label="Facebook"><FaFacebook /></a>
              <a href={`https://wa.me/?text=${share}`} target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><FaWhatsapp /></a>
              <a href={`https://www.linkedin.com/sharing/share-offsite/?url=${share}`} target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><FaLinkedin /></a>
              <a href={url} onClick={(e) => { e.preventDefault(); copyLink(); }} aria-label="লিংক কপি"><Link2 size={17} /></a>
              {copied && <small style={{ color: 'var(--ws-green)' }}>লিংক কপি হয়েছে</small>}
            </div>

            <div className="ws-article-cta">
              <div>
                <b>ক্যাশবই দিয়ে আপনার হিসাব আজই গুছিয়ে নিন</b>
                <span>ব্যবসা ও ব্যক্তিগত হিসাব — এক অ্যাপে, সম্পূর্ণ ফ্রি।</span>
              </div>
              <PlayButton url={PLAY_STORE_URL} />
            </div>
          </article>
        </div>
      </section>

      {relatedPosts?.length > 0 && (
        <section className="ws-section ws-section--alt">
          <div className="ws-container">
            <div className="ws-head ws-head--center"><h2>আরও পড়ুন</h2></div>
            <div className="ws-grid ws-grid--3">
              {relatedPosts.slice(0, 3).map((p) => <BlogCard key={p.id} post={p} />)}
            </div>
          </div>
        </section>
      )}
    </>
  );
}
