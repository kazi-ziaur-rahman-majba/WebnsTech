export default function TestimonialCard({ rating, text, avatarInitials, avatarUrl, name, role }) {
  return (
    <div className="testi-card">
      <div className="stars">{'★'.repeat(rating)}{'☆'.repeat(Math.max(0, 5 - rating))}</div>
      <p className="testi-text">"{text}"</p>
      <div className="testi-author">
        <div className="testi-avatar">
          {avatarUrl ? (
            <img src={avatarUrl} alt={name} style={{ width: '100%', height: '100%', borderRadius: 'inherit', objectFit: 'cover' }} />
          ) : (
            avatarInitials
          )}
        </div>
        <div>
          <div className="testi-name">{name}</div>
          <div className="testi-role">{role}</div>
        </div>
      </div>
    </div>
  );
}
