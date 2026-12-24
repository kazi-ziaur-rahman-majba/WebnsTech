import { ArrowRight, CalendarCheck2, Check, Info, Monitor, NotebookPen, PieChart, PiggyBank, Play, Smartphone, Target, Wallet } from 'lucide-react';
import { SectionHead, SmartLink } from './ui';

const bulletIcons = [
  [/এন্ট্রি|আয়|আয়|লেনদেন/, NotebookPen],
  [/চার্ট|ক্যাটাগরি|রিপোর্ট/, PieChart],
  [/সঞ্চয়|সঞ্চয়|লক্ষ্য/, PiggyBank],
  [/বাজেট|মাসিক|ট্র্যাকিং/, CalendarCheck2],
  [/টার্গেট/, Target],
  [/খরচ|টাকা|ব্যয়|ব্যয়/, Wallet],
];

function getBulletIcon(text) {
  return bulletIcons.find(([pattern]) => pattern.test(text))?.[1] || Check;
}

export default function AccountsOverview({ personal, control, showSteps }) {
  const bullets = String(personal?.bullets || '').split('\n').map((item) => item.trim()).filter(Boolean);
  const demoUrl = personal?.demoVideoUrl || (showSteps && '#cashboi-start-steps');

  return (
    <>
      {personal && (
        <section className="ws-section">
          <div className="ws-container cb-split">
            <img className="cb-photo" src={personal.image || '/assets/c4.png'} width={1666} height={944}
              loading="lazy" alt={personal.imageAlt || 'ল্যাপটপে ক্যাশবইয়ের হিসাবের ড্যাশবোর্ড'} />
            <div>
              <SectionHead align="left" tag={personal.tag} title={personal.title} lead={personal.subtitle} />
              {bullets.length > 0 && (
                <ul className="cb-list cb-bullets">
                  {bullets.map((item, i) => {
                    const BulletIcon = getBulletIcon(item);
                    return (
                      <li key={i}>
                        <span className="cb-icon"><BulletIcon size={18} aria-hidden="true" /></span>
                        {item}
                      </li>
                    );
                  })}
                </ul>
              )}
              <div className="cb-actions">
                {personal.ctaText && (
                  <SmartLink to={personal.ctaUrl || '/personal'} target="_blank" className="ws-btn ws-btn--primary">
                    {personal.ctaText.replace(/\s*→\s*$/, '')} <ArrowRight size={17} />
                  </SmartLink>
                )}
                {demoUrl && (
                  <SmartLink to={demoUrl} target="_blank" className="ws-btn ws-btn--outline">
                    <Play size={15} fill="currentColor" /> {personal.demoBtnText || 'কীভাবে কাজ করে দেখুন'}
                  </SmartLink>
                )}
              </div>
            </div>
          </div>
        </section>
      )}
      {control && (
        <section className="ws-section ws-bg-slate">
          <div className="ws-container cb-split">
            <SectionHead align="left" tag={control.tag} title={control.title} lead={control.lead} />
            <div>
              <ul className="cb-list cb-devices">
                {[[Smartphone, control.mobileTitle, control.mobileText], [Monitor, control.webTitle, control.webText]].map(([Device, title, text], index) => (
                  <li key={index}>
                    <span className="cb-icon"><Device size={23} aria-hidden="true" /></span>
                    <div><strong>{title}</strong>{text}</div>
                  </li>
                ))}
              </ul>
              {control.highlight && <p className="cb-note"><Info size={18} />{control.highlight}</p>}
            </div>
          </div>
        </section>
      )}
    </>
  );
}
