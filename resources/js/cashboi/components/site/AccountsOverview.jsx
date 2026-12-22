import { useCashboiPath } from '../../useCashboiPath';
import { ArrowRight, CalendarCheck2, Check, Info, Monitor, NotebookPen, PieChart, PiggyBank, Play, Smartphone, Target, Wallet } from 'lucide-react';
import { SmartLink } from './ui';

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

function OverviewHeading({ tag, title, accentWords, description, twoLine = false }) {
  const words = String(title || '').trim().split(/\s+/);
  const accent = <span className={`nocolor ${twoLine ? 'tw-text-[#009eff]' : 'tw-text-[#009eff]'}`}>{words.slice(-accentWords).join(' ')}</span>;
  return (
    <>
      {tag && (
        <p className="tw-m-0 tw-flex tw-items-center tw-gap-2 tw-text-sm tw-font-bold tw-text-[#009eff] lg:tw-text-[15px]">
          {tag}<span aria-hidden="true" className="tw-h-px tw-w-12 tw-bg-[#009eff]" />
        </p>
      )}
      <h2 className="tw-mb-2 tw-mt-1 tw-text-[clamp(22px,2.6vw,29px)] tw-font-bold tw-leading-[1.22] tw-text-[#0a203e]">
        {twoLine && words.length > accentWords + 1 ? (
          <>
            {words.slice(0, -(accentWords + 1)).join(' ')}
            <br />
            {words.at(-(accentWords + 1))} {accent}
          </>
        ) : <>{words.slice(0, -accentWords).join(' ')} {accent}</>}
      </h2>
      {description && <p className="tw-m-0 tw-text-[15px] tw-leading-relaxed tw-text-slate-700">{description}</p>}
    </>
  );
}

export default function AccountsOverview({ personal, control }) {
  const cashboiPath = useCashboiPath();
  const bullets = String(personal?.bullets || '').split('\n').map((item) => item.trim()).filter(Boolean);
  const midpoint = Math.ceil(bullets.length / 2);
  const personalUrl = cashboiPath(personal?.ctaUrl || '/personal');

  return (
    <div className="tw-bg-white tw-text-left">
      {personal && (
        <section className="ws-bg-sky tw-bg-[#F2F8FF] tw-py-6 lg:tw-py-8">
          <div className="ws-container tw-grid tw-items-center tw-gap-5 md:tw-grid-cols-[minmax(0,0.48fr)_minmax(0,0.52fr)] md:tw-gap-7 lg:tw-grid-cols-[minmax(0,0.5fr)_minmax(0,0.5fr)] lg:tw-gap-10">
            <img src={personal.image || '/assets/c4.png'} width={1666} height={944} loading="lazy" alt="ল্যাপটপে ক্যাশবইয়ের হিসাবের ড্যাশবোর্ড" className="tw-block tw-h-auto tw-w-full tw-justify-self-start tw-rounded-xl tw-shadow-[0_6px_22px_rgba(23,72,110,0.12)]" />
            <div className="tw-min-w-0">
            <OverviewHeading tag={personal.tag} title={personal.title} accentWords={2} twoLine description={personal.subtitle} />
            {bullets.length > 0 && (
              <div className="tw-mt-4 tw-grid tw-gap-2.5 sm:tw-grid-cols-2 sm:tw-gap-4">
                {[bullets.slice(0, midpoint), bullets.slice(midpoint)].filter((group) => group.length).map((group, index) => (
                  <ul key={index} className={`tw-m-0 tw-grid tw-list-none tw-content-start tw-gap-3 tw-p-0 ${index === 1 ? 'tw-border-0 tw-border-solid tw-border-sky-200/80 sm:tw-border-l sm:tw-pl-4' : ''}`}>
                    {group.map((item, i) => {
                      const BulletIcon = getBulletIcon(item);
                      return (
                        <li key={i} className="tw-flex tw-items-center tw-gap-3 tw-text-[15px] tw-font-medium tw-leading-snug tw-text-slate-700">
                          <span className="tw-grid tw-h-8 tw-w-8 tw-shrink-0 tw-place-items-center tw-rounded-lg tw-border tw-border-solid tw-border-sky-200/90 tw-bg-white tw-text-[#009eff] tw-shadow-[0_4px_12px_-4px_rgba(0,48,108,0.18)]">
                            <BulletIcon size={17} strokeWidth={2.2} aria-hidden="true" />
                          </span>
                          {item}
                        </li>
                      );
                    })}
                  </ul>
                ))}
              </div>
            )}
            <div className="tw-mt-5 tw-flex tw-flex-wrap tw-gap-2.5 tw-text-sm">
              {personal.ctaText && (
                <SmartLink to={personalUrl} className="tw-inline-flex tw-items-center tw-gap-2 tw-rounded-lg tw-bg-[#00306C] tw-px-4 tw-py-2.5 tw-font-bold !tw-text-white hover:tw-bg-[#009eff]">
                  {personal.ctaText.replace(/\s*→\s*$/, '')}<ArrowRight size={17} aria-hidden="true" />
                </SmartLink>
              )}
              <SmartLink to={personal.demoVideoUrl || '#cashboi-start-steps'} className="tw-inline-flex tw-items-center tw-gap-2 tw-rounded-lg tw-border tw-border-solid tw-border-[#00306C]/30 tw-bg-white tw-px-4 tw-py-2.5 tw-font-bold !tw-text-[#00306C] hover:tw-border-[#009eff] hover:tw-bg-[#009eff]/10">
                <span className="tw-grid tw-h-5 tw-w-5 tw-place-items-center tw-rounded-full tw-bg-[#00306C] tw-text-white"><Play size={11} fill="currentColor" aria-hidden="true" /></span>
                কিভাবে কাজ করে দেখুন
              </SmartLink>
            </div>
          </div>
          </div>
        </section>
      )}
      <div className="ws-container tw-py-4">
        <section className="tw-grid tw-gap-5 tw-pt-8 lg:tw-grid-cols-[minmax(22rem,35%)_minmax(0,1fr)] lg:tw-items-center lg:tw-gap-6 lg:tw-pt-10">
        <div className="tw-min-w-0 [&>p:last-child]:tw-leading-snug min-[520px]:[&>p:last-child]:tw-whitespace-pre-line">
          <OverviewHeading tag={control.tag} title={control.title} accentWords={1} twoLine description={control.lead?.replace(/\s+(থাকলেও।)$/, '\n$1')} />
        </div>
        <div className="tw-grid tw-gap-2.5 tw-border-0 tw-border-solid tw-border-sky-200 lg:tw-border-l lg:tw-pl-6">
          {[[Smartphone, control.mobileTitle, control.mobileText], [Monitor, control.webTitle, control.webText]].map(([Device, title, text], index) => (
            <p key={index} className="tw-m-0 tw-flex tw-items-center tw-gap-3 tw-text-[14px] tw-leading-snug tw-text-slate-700 xl:tw-text-[14.5px] lg:tw-whitespace-nowrap">
              <span className="tw-grid tw-h-9 tw-w-9 tw-shrink-0 tw-place-items-center tw-rounded-xl tw-bg-sky-100 tw-text-[#009eff]"><Device size={21} aria-hidden="true" /></span>
              <span><strong className="tw-text-[#102b49]">{title}</strong> — {text}</span>
            </p>
          ))}
          {control.highlight && (
            <p className="tw-m-0 tw-flex tw-items-center tw-gap-2.5 tw-rounded-md tw-border-0 tw-border-l-4 tw-border-solid tw-border-sky-600 tw-bg-[#d9edff] tw-px-3.5 tw-py-2.5 tw-text-[14px] tw-leading-snug tw-text-[#12365c] xl:tw-text-[14.5px] lg:tw-whitespace-nowrap">
              <Info size={19} className="tw-shrink-0 tw-text-[#009eff]" aria-hidden="true" />{control.highlight}
            </p>
          )}
        </div>
        </section>
      </div>
    </div>
  );
}
