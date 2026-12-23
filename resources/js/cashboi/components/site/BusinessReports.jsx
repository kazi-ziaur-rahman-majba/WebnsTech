import {
  Calculator, ChartColumnIncreasing, Check, ClipboardList, FileText, Info, Pill,
  Shirt, ShoppingBag, ShoppingCart, Smartphone, Store, Truck, Users, Wrench,
} from 'lucide-react';

import { SectionHead } from './ui';

const businessIcons = [
  [/ফার্মেসি|মেডিকেল/, Pill], [/মোবাইল|ইলেকট্র/, Smartphone], [/কাপড়|কাপড়|ফ্যাশন/, Shirt],
  [/হার্ডও/, Wrench], [/পাইকারি|ডিস্ট্রি/, Truck], [/মুদি/, ShoppingBag],
];
const categoryIcons = { Store, ShoppingBag, Pill, Smartphone, Shirt, Wrench, Truck };
const reportIcons = { ShoppingCart, ChartColumnIncreasing, Users, FileText };
const defaultReportIcons = Object.values(reportIcons);
const defaultColors = ['green', 'violet', 'gold', 'navy'];

export function BusinessAudience({ section }) {
  return (
    <section className="ws-section">
      <div className="ws-container">
        <SectionHead tag={section.tag} title={section.title} lead={section.lead} />
        <ul className="cb-audience">
          {(section.items || []).map((item, index) => {
            const label = typeof item === 'string' ? item : item.text;
            const BusinessIcon = categoryIcons[item.icon] || businessIcons.find(([pattern]) => pattern.test(label))?.[1] || Store;
            return (
              <li key={index}>
                <BusinessIcon size={28} aria-hidden="true" />{label}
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
    <section className="ws-section ws-bg-sky">
      <div className="ws-container cb-split cb-reports">
        <div>
          <SectionHead align="left" tag={section.tag} title={section.title} />
          <div className="cb-benefits">
            {section.image ? (
              <img src={section.image} alt={section.imageAlt || ''} loading="lazy" />
            ) : <ReportIllustration />}
            <ul className="cb-list">
              {(section.benefits || []).map((text) => (
                <li key={text}><Check size={18} strokeWidth={3} aria-hidden="true" />{text}</li>
              ))}
            </ul>
          </div>
        </div>
        <div>
          {section.intro && <h3>{section.intro}</h3>}
          <ul className="cb-list cb-report-items">
            {(section.questions || []).map((item, index) => {
              const text = typeof item === 'string' ? item : item.text;
              const ReportIcon = reportIcons[item.icon] || defaultReportIcons[index % defaultReportIcons.length];
              const color = item.color || defaultColors[index % defaultColors.length];
              return (
                <li key={index}>
                  <span className={`cb-icon cb-icon--${color}`}><ReportIcon size={20} aria-hidden="true" /></span>
                  <span>{text}</span>
                </li>
              );
            })}
          </ul>
          {section.highlight && (
            <p className="cb-note">
              <Info size={18} aria-hidden="true" />{section.highlight}
            </p>
          )}
        </div>
      </div>
    </section>
  );
}
