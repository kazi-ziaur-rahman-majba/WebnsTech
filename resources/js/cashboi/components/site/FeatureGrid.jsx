import { Icon, ICONS } from '../../content/icons';

const FEATURE_ICONS = {
  '🧾': 'Receipt', '📒': 'FileText', '📦': 'Package', '🔔': 'BellRing', '💳': 'CreditCard',
  '👥': 'Users', '📊': 'BarChart3', '💰': 'Wallet', '🤝': 'Handshake', '🏦': 'PiggyBank',
};

export default function FeatureGrid({ features }) {
  return (
    <div className="cb-grid">
      {features.map((f, idx) => (
        <article className="cb-card" key={f.id ?? idx}>
          <span className={`cb-icon cb-icon--${f.iconColor || 'navy'}`}>
            {f.iconImage || FEATURE_ICONS[f.icon] || ICONS[f.icon]
              ? <Icon name={FEATURE_ICONS[f.icon] || f.icon} image={f.iconImage} size={25} />
              : f.icon}
          </span>
          <h3>{String(f.title || '').trim()}</h3>
          <p>{f.description}</p>
        </article>
      ))}
    </div>
  );
}
