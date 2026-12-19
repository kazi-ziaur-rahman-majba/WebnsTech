import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';
import { publicApi, withFallback } from '../api';
import { getFallbackBlogPost } from '../data/fallbackContent';
import BlogCard from '../components/BlogCard';
import BlogThumbnail from '../components/BlogThumbnail';
import Seo from '../components/Seo';

function excerpt(text, maxLength = 160) {
  if (!text) return undefined;
  const trimmed = text.trim();
  return trimmed.length > maxLength ? `${trimmed.slice(0, maxLength - 1).trim()}…` : trimmed;
}

export default function BlogPost() {
  const { id } = useParams();
  const [data, setData] = useState(() => getFallbackBlogPost(id));

  useEffect(() => {
    setData(getFallbackBlogPost(id));
    withFallback(() => publicApi.blogPost(id), getFallbackBlogPost(id)).then(setData);
  }, [id]);

  const { post, relatedPosts } = data;
  const paragraphs = (post.content || '').split(/\n{2,}/).map((p) => p.trim()).filter(Boolean);

  return (
    <div className="blog-post-page">
      <Seo
        title={post.title}
        description={excerpt(paragraphs[0])}
        path={`/blog/${id}`}
        type="article"
      />
      <div className="section-inner blog-post-inner">
        <Link to="/blog" className="blog-post-back"><ArrowLeft size={16} /> সব ব্লগ পোস্ট</Link>

        <div className="blog-post-header">
          {post.category?.name && <div className="blog-tag">{post.category.name}</div>}
          <h1>{post.title}</h1>
          <div className="blog-meta">{post.publishedDate} · {post.readingMinutes} মিনিট পড়া</div>
        </div>

        <BlogThumbnail post={post} className="blog-post-thumb" />

        <div className="blog-post-content">
          {paragraphs.length > 0
            ? paragraphs.map((p, i) => <p key={i}>{p}</p>)
            : <p>এই পোস্টের কন্টেন্ট এখনও যোগ করা হয়নি।</p>}
        </div>

        {relatedPosts?.length > 0 && (
          <div className="blog-post-related">
            <h2>আরও পড়ুন</h2>
            <div className="blog-grid">
              {relatedPosts.map((p) => (
                <BlogCard key={p.id} post={p} />
              ))}
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
