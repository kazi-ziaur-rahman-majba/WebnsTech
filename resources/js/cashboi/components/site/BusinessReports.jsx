import {
  Calculator, ChartColumnIncreasing, Check, ClipboardList, FileText, Info, Pill,
  Shirt, ShoppingBag, ShoppingCart, Smartphone, Store, Truck, Users, Wrench,
} from 'lucide-react';

const tagStyle = 'tw-inline-flex tw-rounded-full tw-bg-sky-100 tw-px-3 tw-py-1 tw-text-sm tw-font-bold tw-leading-none tw-text-[#009eff]';
const titleStyle = 'tw-my-1 tw-text-[clamp(22px,2.6vw,29px)] tw-font-bold tw-leading-tight tw-text-[#102342]';
const businessIcons = [
  [/ফার্মেসি|মেডিকেল/, Pill], [/মোবাইল|ইলেকট্র/, Smartphone], [/কাপড়|কাপড়|ফ্যাশন/, Shirt],
  [/হার্ডও/, Wrench], [/পাইকারি|ডিস্ট্রি/, Truck], [/মুদি/, ShoppingBag],
];
const categoryIcons = { Store, ShoppingBag, Pill, Smartphone, Shirt, Wrench, Truck };
const reportIcons = { ShoppingCart, ChartColumnIncreasing, Users, FileText };
const reportColors = {
  green: 'tw-bg-green-100 tw-text-green-700',
  violet: 'tw-bg-violet-100 tw-text-violet-700',
  orange: 'tw-bg-orange-100 tw-text-orange-700',
  sky: 'tw-bg-sky-100 tw-text-sky-700',
};
const defaultReportIcons = Object.values(reportIcons);
const defaultReportColors = Object.values(reportColors);

export function BusinessAudience({ section }) {
  return (
    <section className="tw-border-0 tw-border-b tw-border-solid tw-border-sky-100 tw-bg-gradient-to-r tw-from-white tw-to-sky-50/50 tw-py-8 lg:tw-py-10">
      <div className="ws-container">
        {section.tag && <span className={tagStyle}>{section.tag}</span>}
        <h2 className={titleStyle}>{section.title}</h2>
        {section.lead && <p className="tw-m-0 tw-text-[15px] tw-text-slate-700">{section.lead}</p>}
        <ul className="tw-m-0 tw-mt-2 tw-flex tw-list-none tw-flex-wrap tw-gap-x-2.5 tw-gap-y-1.5 tw-p-0">
          {(section.items || []).map((item, index) => {
            const label = typeof item === 'string' ? item : item.text;
            const BusinessIcon = categoryIcons[item.icon] || businessIcons.find(([pattern]) => pattern.test(label))?.[1] || Store;
            return (
              <li key={index} className="tw-flex tw-items-center tw-gap-2 tw-whitespace-nowrap tw-rounded-lg tw-border tw-border-solid tw-border-sky-100 tw-bg-white tw-px-3.5 tw-py-1.5 tw-text-sm tw-font-semibold tw-text-slate-800 tw-shadow-sm">
                <BusinessIcon size={19} className="tw-shrink-0 tw-text-sky-600" aria-hidden="true" />{label}
              </li>
            );
          })}
        </ul>
      </div>
    </section>
  );
}

function ReportIllustration() {
  return (
    <div aria-hidden="true" className="tw-relative tw-mx-auto tw-aspect-square tw-w-full tw-max-w-64">
      <div className="tw-absolute tw-inset-[5%] -tw-rotate-12 tw-rounded-[36%] tw-bg-gradient-to-br tw-from-sky-50 tw-to-sky-200" />
      <div className="tw-absolute tw-inset-x-[18%] tw-inset-y-[14%] -tw-rotate-6 tw-rounded-lg tw-border-4 tw-border-solid tw-border-[#197ebd] tw-bg-white tw-shadow-md">
        <div className="tw-absolute -tw-top-2 tw-left-1/4 tw-h-3 tw-w-1/2 tw-rounded tw-bg-[#126ba6]" />
        <ChartColumnIncreasing className="tw-absolute tw-left-[15%] tw-top-[14%] tw-h-[39%] tw-w-[70%] tw-text-sky-600" />
        <ClipboardList className="tw-absolute tw-bottom-[10%] tw-left-[10%] tw-h-[30%] tw-w-[45%] tw-text-sky-400" />
      </div>
      <Calculator strokeWidth={2} className="tw-absolute tw-bottom-[7%] tw-right-[2%] tw-h-[44%] tw-w-[37%] tw-rotate-6 tw-rounded-md tw-bg-[#096bb1] tw-p-1 tw-text-white tw-shadow-md" />
    </div>
  );
}

export function BusinessReports({ section }) {
  return (
    <section className="tw-bg-gradient-to-br tw-from-white tw-to-sky-50/60 tw-py-10 lg:tw-py-12">
      <div className="ws-container tw-grid tw-items-center tw-gap-x-10 tw-gap-y-8 lg:tw-grid-cols-[1fr_1.05fr]">
        <div className="tw-grid tw-items-center tw-gap-x-6 tw-gap-y-4 sm:tw-grid-cols-[minmax(9rem,0.68fr)_1fr] lg:tw-gap-x-8">
          {section.image ? (
            <img src={section.image} alt={section.imageAlt || ''} loading="lazy" className="tw-mx-auto tw-aspect-square tw-w-full tw-max-w-60 tw-object-contain" />
          ) : <ReportIllustration />}
          <div>
            {section.tag && <span className={tagStyle}>{section.tag}</span>}
            <h2 className="tw-m-0 tw-mt-2 tw-text-[clamp(22px,2.6vw,29px)] tw-font-extrabold tw-leading-tight tw-tracking-tight tw-text-slate-900">{section.title}</h2>
            <ul className="tw-m-0 tw-mt-4 tw-grid tw-list-none tw-gap-y-2.5 tw-p-0">
              {(section.benefits || []).map((text) => (
                <li key={text} className="tw-flex tw-items-center tw-gap-2.5 tw-text-[15.5px] tw-text-slate-800">
                  <Check size={18} strokeWidth={3} className="tw-shrink-0 tw-rounded-md tw-bg-green-600 tw-p-0.5 tw-text-white" aria-hidden="true" />{text}
                </li>
              ))}
            </ul>
          </div>
        </div>
        <div className="tw-min-w-0 tw-rounded-2xl tw-border tw-border-solid tw-border-sky-100/90 tw-bg-white/80 tw-p-5 tw-shadow-[0_12px_32px_-20px_rgba(0,48,108,0.18)] tw-backdrop-blur-sm sm:tw-p-6">
          {section.intro && (
            <p className="tw-m-0 tw-mb-4 tw-text-[15.5px] tw-font-bold tw-text-[#102342]">{section.intro}</p>
          )}
          <ul className="tw-m-0 tw-grid tw-list-none tw-gap-3.5 tw-p-0 sm:tw-grid-cols-2">
            {(section.questions || []).map((item, index) => {
              const text = typeof item === 'string' ? item : item.text;
              const ReportIcon = reportIcons[item.icon] || defaultReportIcons[index % defaultReportIcons.length];
              const tint = reportColors[item.color] || defaultReportColors[index % defaultReportColors.length];
              return (
                <li
                  key={index}
                  className="tw-group tw-flex tw-flex-col tw-items-start tw-gap-3 tw-rounded-xl tw-border tw-border-solid tw-border-slate-200/80 tw-bg-white tw-p-4 tw-text-[14.5px] tw-font-semibold tw-leading-snug tw-text-slate-800 tw-shadow-[0_2px_8px_rgba(15,23,42,0.03)] tw-transition-all tw-duration-200 hover:-tw-translate-y-0.5 hover:tw-border-[#009eff]/40 hover:tw-shadow-[0_10px_24px_-12px_rgba(0,158,255,0.28)]"
                >
                  <span className={`tw-grid tw-h-10 tw-w-10 tw-shrink-0 tw-place-items-center tw-rounded-xl ${tint}`}><ReportIcon size={20} aria-hidden="true" /></span>
                  <span>{text}</span>
                </li>
              );
            })}
          </ul>
          {section.highlight && (
            <p className="tw-m-0 tw-mt-4 tw-flex tw-items-center tw-gap-2.5 tw-rounded-lg tw-border-0 tw-border-l-4 tw-border-solid tw-border-[#009eff] tw-bg-sky-50 tw-px-4 tw-py-2.5 tw-text-[14px] tw-font-semibold tw-text-[#12365c]">
              <Info size={18} className="tw-shrink-0 tw-text-[#009eff]" aria-hidden="true" />{section.highlight}
            </p>
          )}
        </div>
      </div>
    </section>
  );
}
