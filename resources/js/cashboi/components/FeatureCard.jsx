export default function FeatureCard({ icon, iconColor = 'navy', title, description }) {
  return (
    <div className="feat-card">
      <div className={`feat-icon ${iconColor}`}>{icon}</div>
      <h3>{title}</h3>
      <p>{description}</p>
    </div>
  );
}
