import { Link } from '@inertiajs/react';
import BlogThumbnail from './BlogThumbnail';

export default function BlogCard({ post }) {
  return (
    <Link href={`/cashBoi/blog/${post.id}`} className="blog-card">
      <BlogThumbnail post={post} className="blog-thumb" />
      <div className="blog-body">
        <div className="blog-tag">{post.category?.name || ''}</div>
        <div className="blog-title">{post.title}</div>
        <div className="blog-meta">
          {post.publishedDate} · {post.readingMinutes} মিনিট পড়া
        </div>
      </div>
    </Link>
  );
}
