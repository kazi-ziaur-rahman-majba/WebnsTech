import { useEffect, useState } from 'react';
import { buildApiUrl } from '../api';

export default function BlogThumbnail({ post, className }) {
  const imageUrl = post.thumbnailImageUrl;
  const [imageFailed, setImageFailed] = useState(false);

  useEffect(() => {
    setImageFailed(false);
  }, [imageUrl]);

  return (
    <div className={className} style={{ background: post.thumbColor || '#EBF4FB' }}>
      {imageUrl && !imageFailed ? (
        <img
          className="blog-thumbnail-image"
          src={buildApiUrl(imageUrl)}
          alt={post.title || ''}
          onError={() => setImageFailed(true)}
        />
      ) : (
        post.emoji || '📝'
      )}
    </div>
  );
}
