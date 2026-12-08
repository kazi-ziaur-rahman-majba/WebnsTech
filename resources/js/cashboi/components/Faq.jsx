import { useState } from 'react';

export default function Faq({ items }) {
  const [openId, setOpenId] = useState(null);

  if (!items || items.length === 0) return null;

  return (
    <div className="faq-list">
      <div style={{ fontWeight: 600, color: 'var(--navy)', fontSize: 15, marginBottom: 12 }}>সচরাচর জিজ্ঞাসা</div>
      {items.map((item) => (
        <div className="faq-item" key={item.id}>
          <button className="faq-q" onClick={() => setOpenId(openId === item.id ? null : item.id)}>
            {item.question} <span>{openId === item.id ? '−' : '+'}</span>
          </button>
          <div className={`faq-a ${openId === item.id ? 'open' : ''}`}>{item.answer}</div>
        </div>
      ))}
    </div>
  );
}
