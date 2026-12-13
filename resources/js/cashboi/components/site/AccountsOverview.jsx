import { ArrowRight, Check, Info, Monitor, Play, Smartphone } from 'lucide-react';
import { SmartLink } from './ui';

function OverviewHeading({ tag, title, accentWords, description, twoLine = false }) {
  const words = String(title || '').trim().split(/\s+/);
  const accent = <span className={twoLine ? 'tw-text-[#12b89b]' : 'tw-text-[#007cdb]'}>{words.slice(-accentWords).join(' ')}</span>;
  return (
    <>
      {tag && (
        <p className="tw-m-0 tw-flex tw-items-center tw-gap-2 tw-text-sm tw-font-bold tw-text-[#006ec2] lg:tw-text-[15px]">
          {tag}<span aria-hidden="true" className="tw-h-px tw-w-12 tw-bg-[#1689df]" />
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
      {description && <p className="tw-m-0 tw-text-[15px] tw-leading-relaxed tw-text-slate-700 lg:tw-text-base">{description}</p>}
    </>
  );
}

export default function AccountsOverview({ personal, control }) {
  const bullets = String(personal?.bullets || '').split('\n').map((item) => item.trim()).filter(Boolean);
  const midpoint = Math.ceil(bullets.length / 2);
  const personalUrl = personal?.ctaUrl?.replace(/^\/personal(?=[/?#]|$)/, '/cashBoi/personal') || '/cashBoi/personal';

  return (
    <div className="tw-bg-white tw-text-left">
      {personal && (
        <section className="tw-bg-gradient-to-r tw-from-sky-50 tw-to-white tw-py-6 lg:tw-py-8">
          <div className="ws-container tw-grid tw-items-center tw-gap-5 md:tw-grid-cols-[minmax(0,0.42fr)_minmax(0,0.58fr)] md:tw-gap-7 lg:tw-gap-10">
            <img src="/assets/c4.png" width={1666} height={944} loading="lazy" alt="ল্যাপটপে ক্যাশবইয়ের হিসাবের ড্যাশবোর্ড" className="tw-block tw-h-auto tw-w-[90%] tw-justify-self-start tw-rounded-xl tw-shadow-[0_6px_22px_rgba(23,72,110,0.12)] md:tw-w-full" />
            <div className="tw-min-w-0">
            <OverviewHeading tag={personal.tag} title={personal.title} accentWords={2} description={personal.subtitle} />
            {bullets.length > 0 && (
              <div className="tw-mt-4 tw-grid tw-gap-2 sm:tw-grid-cols-2 sm:tw-gap-4">
                {[bullets.slice(0, midpoint), bullets.slice(midpoint)].filter((group) => group.length).map((group, index) => (
                  <ul key={index} className={`tw-m-0 tw-grid tw-list-none tw-content-start tw-gap-2 tw-p-0 ${index === 1 ? 'tw-border-0 tw-border-solid tw-border-sky-200 sm:tw-border-l sm:tw-pl-4' : ''}`}>
                    {group.map((item, i) => (
                      <li key={i} className="tw-flex tw-items-start tw-gap-2 tw-text-[15px] tw-leading-snug tw-text-slate-700">
                        <span className="tw-mt-0.5 tw-grid tw-h-[18px] tw-w-[18px] tw-shrink-0 tw-place-items-center tw-rounded tw-bg-gradient-to-br tw-from-sky-500 tw-to-blue-800 tw-text-white">
                          <Check size={14} strokeWidth={3} aria-hidden="true" />
                        </span>
                        {item}
                      </li>
                    ))}
                  </ul>
                ))}
              </div>
            )}
            <div className="tw-mt-5 tw-flex tw-flex-wrap tw-gap-2.5 tw-text-sm">
              {personal.ctaText && (
                <SmartLink to={personalUrl} className="tw-inline-flex tw-items-center tw-gap-2 tw-rounded-lg tw-bg-[#075ba2] tw-px-4 tw-py-2.5 tw-font-bold !tw-text-white hover:tw-bg-[#07467d]">
                  {personal.ctaText.replace(/\s*→\s*$/, '')}<ArrowRight size={17} aria-hidden="true" />
                </SmartLink>
              )}
              <a href="#cashboi-start-steps" className="tw-inline-flex tw-items-center tw-gap-2 tw-rounded-lg tw-border tw-border-solid tw-border-[#538ab7] tw-bg-white tw-px-4 tw-py-2.5 tw-font-bold !tw-text-[#12365c] hover:tw-bg-sky-50">
                <span className="tw-grid tw-h-5 tw-w-5 tw-place-items-center tw-rounded-full tw-bg-[#075ba2] tw-text-white"><Play size={11} fill="currentColor" aria-hidden="true" /></span>
                কিভাবে কাজ করে দেখুন
              </a>
            </div>
          </div>
          </div>
        </section>
      )}
      <div className="ws-container tw-py-4">
        <section className="tw-grid tw-gap-5 tw-rounded-2xl tw-border tw-border-solid tw-border-sky-100 tw-bg-gradient-to-br tw-from-white tw-via-[#f2f9ff] tw-to-white tw-p-5 tw-shadow-[0_3px_16px_rgba(34,112,160,0.10)] lg:tw-grid-cols-[minmax(29rem,42%)_minmax(0,1fr)] lg:tw-items-center lg:tw-gap-8 lg:tw-px-[3.5%] lg:tw-py-6">
        <div className="tw-min-w-0 [&>h2]:tw-text-[clamp(1.6rem,7vw,2.5rem)] [&>p:last-child]:tw-leading-snug min-[520px]:[&>p:last-child]:tw-whitespace-pre-line">
          <OverviewHeading tag={control.tag} title={control.title} accentWords={1} twoLine description={control.lead?.replace(/\s+(থাকলেও।)$/, '\n$1')} />
        </div>
        <div className="tw-grid tw-gap-2 tw-border-0 tw-border-solid tw-border-sky-200 lg:tw-border-l lg:tw-pl-8">
          {[[Smartphone, control.mobileTitle, control.mobileText], [Monitor, control.webTitle, control.webText]].map(([Device, title, text], index) => (
            <p key={index} className="tw-m-0 tw-flex tw-items-center tw-gap-3 tw-text-[15px] tw-leading-relaxed tw-text-slate-700 lg:tw-text-base">
              <span className="tw-grid tw-h-10 tw-w-10 tw-shrink-0 tw-place-items-center tw-rounded-xl tw-bg-sky-100 tw-text-[#0074c8]"><Device size={23} aria-hidden="true" /></span>
              <span><strong className="tw-text-[#102b49]">{title}</strong> — {text}</span>
            </p>
          ))}
          {control.highlight && (
            <p className="tw-m-0 tw-flex tw-items-center tw-gap-3 tw-rounded-md tw-border-0 tw-border-l-4 tw-border-solid tw-border-sky-600 tw-bg-[#d9edff] tw-px-4 tw-py-2.5 tw-text-base tw-leading-relaxed tw-text-[#12365c]">
              <Info size={20} className="tw-shrink-0 tw-text-sky-700" aria-hidden="true" />{control.highlight}
            </p>
          )}
        </div>
        </section>
      </div>
    </div>
  );
}
