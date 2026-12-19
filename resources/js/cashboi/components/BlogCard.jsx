import { useCashboiPath } from '../useCashboiPath';
import { Link } from '@inertiajs/react';
import { CalendarDays, Clock } from 'lucide-react';
import BlogThumbnail from './BlogThumbnail';

export function formatBnDate(d) {
  if (!d) return '';
  const x = new Date(d);
  if (Number.isNaN(x.getTime())) return d;
  return x.toLocaleDateString('bn-BD', { day: 'numeric', month: 'long', year: 'numeric' });
}

export function excerptOf(text, max = 160) {
  const first = String(text || '').split(/\n{2,}/).map((p) => p.trim()).find(Boolean) || '';
  return first.length > max ? `${first.slice(0, max - 1).trim()}…` : first;
}

export default function BlogCard({ post, featured = false }) {
  const cashboiPath = useCashboiPath();
  return (
    <Link href={cashboiPath(`/blog/${post.id}`)} className={`ws-post ws-reveal${featured ? ' ws-post--featured' : ''}`}>
      <BlogThumbnail post={post} className="ws-post-thumb" />
      <div className="ws-post-body">
        {post.category?.name && <span className="ws-post-tag">{post.category.name}</span>}
        <h3>{post.title}</h3>
        {featured && <p className="ws-post-excerpt">{excerptOf(post.content, 220)}</p>}
        <div className="ws-post-meta">
          {post.publishedDate && <span><CalendarDays size={14} /> {formatBnDate(post.publishedDate)}</span>}
          {post.readingMinutes ? <span><Clock size={14} /> {post.readingMinutes} মিনিট পড়া</span> : null}
        </div>
      </div>
    </Link>
  );
}
