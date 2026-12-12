// Static fallback content shown when the CMS API is unreachable or returns
// an error (network failure, 404, 500). Shaped to match the corresponding
// publicApi.* response so pages can use it as a drop-in replacement.

export const FALLBACK_SITE_SETTINGS = {
  siteNameBn: 'ক্যাশবই',
  address: 'ঢাকা, বাংলাদেশ',
  email: 'support@cashboi.com',
  phone: '+৮৮০ ১৯৮৮ ০০০৮০০',
  supportHours: 'প্রতিদিন সকাল ৯টা - রাত ৯টা',
  facebookUrl: 'https://facebook.com',
  youtubeUrl: '',
  clientLoginUrl: '',
  googlePlayUrl: 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
  footerAboutBn: 'বাংলাদেশের ছোট ও মাঝারি ব্যবসার জন্য সহজ হিসাব-নিকাশ অ্যাপ। বাকি, বিক্রি, স্টক ও খরচের হিসাব রাখুন এক জায়গায়।',
  privacyPolicyBn: '<p>ক্যাশবই আপনার তথ্যের গোপনীয়তা রক্ষায় প্রতিশ্রুতিবদ্ধ। আপনার অনুমতি ছাড়া কোনো ব্যক্তিগত তথ্য তৃতীয় পক্ষের কাছে শেয়ার করা হয় না। বিস্তারিত জানতে আমাদের সাথে যোগাযোগ করুন।</p>',
  privacyPolicyEn: '<p>CashBoi is committed to protecting your privacy. We do not share your personal data with third parties without consent. Contact us for details.</p>',
  referralTermsBn: '<p>ক্যাশবই রিসেলার প্রোগ্রামের শর্তাবলী লোড করা যায়নি। সর্বশেষ শর্তাবলীর জন্য অনুগ্রহ করে অ্যাপের “রিসেলার সাপোর্ট” অপশন ব্যবহার করুন।</p>',
  refundPolicyBn: '<p>সাবস্ক্রিপশন সংক্রান্ত রিফান্ডের জন্য পেমেন্টের ৭ দিনের মধ্যে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন। প্রতিটি অনুরোধ পর্যালোচনা করে সিদ্ধান্ত জানানো হবে।</p>',
  refundPolicyEn: '<p>For subscription refunds, contact our support team within 7 days of payment. Each request is reviewed individually.</p>',
};

const FALLBACK_HERO_SLIDES = [
  { title: 'খাতার বাকি টাকা<br /><em>এবার ঘরে আসুক</em>', subtitle: 'কে কত টাকা বাকি রেখেছে, কবে দেওয়ার কথা, বিক্রি, খরচ, স্টক এবং লাভের হিসাব থাকবে আপনার হাতের মুঠোয়।' },
  { title: 'দোকান নয় —<br /><em>পুরো ব্যবসাটা হাতের মুঠোয়</em>', subtitle: 'বাকি, মালের স্টক, বিক্রির রসিদ, কর্মচারীর হিসাব, একাধিক শাখা — সব এক অ্যাপে।' },
  { title: 'রাত ১১টায়<br /><em>খাতা মেলানো বন্ধ করুন</em>', subtitle: 'দিনের হিসাব দিনেই শেষ। মাস শেষে লাভ-ক্ষতি এক ক্লিকে।' },
  { title: 'নেট থাকুক বা না থাকুক —<br /><em>হিসাব থেমে থাকবে না</em>', subtitle: 'ক্যাশবইয়ের পুরো অ্যাপ ইন্টারনেট ছাড়াই চলে। বিদ্যুৎ গেলেও, নেট গেলেও, দোকান চলতে থাকে।' },
];

export const FALLBACK_HOME = {
  hero: null,
  heroSlides: FALLBACK_HERO_SLIDES,
  homePersonalSection: {
    published: true,
    tag: 'ব্যক্তিগত হিসাব',
    title: 'নিজের আর্থিক জীবনকে আরও বেশি নিয়ন্ত্রণে রাখুন',
    subtitle: 'প্রতিমাসে আপনি কোথায় কত টাকা খরচ করছেন, তা জেনে নিন। সঞ্চয় বাড়ানোর জন্য ও অপ্রয়োজনীয় খরচ কমানোর জন্য এই সহজ ধাপগুলো অনুসরণ করুন।',
    bullets: 'দৈনিক আয়-ব্যয়ের সহজ এন্ট্রি\nক্যাটাগরি অনুযায়ী খরচের চার্ট\nসঞ্চয় লক্ষ্যমাত্রা নির্ধারণ\nমাসিক বাজেট ট্র্যাকিং',
    ctaText: 'পার্সোনাল ফিচার দেখুন',
    ctaUrl: '/cashBoi/personal',
  },
  stats: [
    { id: 'businesses', value: '১০,০০০+', label: 'ব্যবসা' },
    { id: 'districts', value: '৬৪', label: 'জেলা' },
    { id: 'setup', value: '১০০+', label: 'প্রতিদিন নতুন সেটআপ' },
    { id: 'rating', value: '৪.৮★', label: 'Play Store রেটিং' },
  ],
  testimonials: [
    { id: 'fb1', rating: 5, text: 'ক্যাশবই ব্যবহার করার পর থেকে বাকির হিসাব রাখা অনেক সহজ হয়ে গেছে।', avatarInitials: 'রহ', name: 'রহমান স্টোর', role: 'মুদি দোকান, ঢাকা' },
    { id: 'fb2', rating: 5, text: 'ইন্টারনেট না থাকলেও অ্যাপ চলে, এটাই সবচেয়ে ভালো লাগে।', avatarInitials: 'কর', name: 'করিম ফার্মেসি', role: 'ফার্মেসি, চট্টগ্রাম' },
    { id: 'fb3', rating: 4, text: 'স্টক আর লাভ-ক্ষতির রিপোর্ট এক জায়গায় পাওয়া যায়, সময় বাঁচে।', avatarInitials: 'সা', name: 'সাদিয়া এন্টারপ্রাইজ', role: 'পাইকারি ব্যবসা, সিলেট' },
  ],
};

export const FALLBACK_BUSINESS = {
  hero: {
    title: 'আপনার ব্যবসার সম্পূর্ণ হিসাব, এক অ্যাপে',
    subtitle: 'বাকি, স্টক, বিক্রি ও কর্মচারীর হিসাব রাখুন সহজে। একাধিক শাখা, ইন্টারনেট ছাড়াই ব্যবহার করুন।',
    primaryBtnText: '📲 Google Play থেকে ডাউনলোড',
    primaryBtnUrl: 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
  },
  features: [
    { id: 'f1', icon: '🧾', iconColor: 'navy', title: 'বিক্রি ও আয়-ব্যয়', description: 'প্রতিদিনের লেনদেন, খরচ ও আসল লাভ এক জায়গায়।' },
    { id: 'f2', icon: '🔔', iconColor: 'teal', title: 'বাকি-পাওনা ও SMS', description: 'তারিখ এলে ভদ্র ভাষায় কাস্টমারকে মনে করিয়ে দিন।' },
    { id: 'f3', icon: '📦', iconColor: 'gold', title: 'পণ্য ও স্টক', description: 'কোন মাল কত আছে, কোনটা ফুরিয়ে আসছে দেখুন।' },
    { id: 'f4', icon: '💳', iconColor: 'navy', title: 'ডিজিটাল রসিদ', description: 'দোকানের নাম ও লোগোসহ পেশাদার রসিদ পাঠান।' },
    { id: 'f5', icon: '👥', iconColor: 'teal', title: 'কর্মচারী একাউন্ট', description: 'কে কতটুকু দেখবে, আপনি ঠিক করে দিন।' },
    { id: 'f6', icon: '📊', iconColor: 'gold', title: 'লাভ-ক্ষতির রিপোর্ট', description: 'আজ, এই সপ্তাহ বা মাসের আসল চিত্র জানুন।' },
  ],
  businessTypes: [
    { id: 'b1', icon: '🛒', labelBn: 'মুদি দোকান' },
    { id: 'b2', icon: '💊', labelBn: 'ফার্মেসি' },
    { id: 'b3', icon: '🔧', labelBn: 'হার্ডওয়্যার' },
    { id: 'b4', icon: '👗', labelBn: 'ফ্যাশন' },
    { id: 'b5', icon: '🌾', labelBn: 'কৃষি ও সার' },
    { id: 'b6', icon: '🚚', labelBn: 'পাইকারি' },
    { id: 'b7', icon: '🍽️', labelBn: 'রেস্টুরেন্ট' },
    { id: 'b8', icon: '🛠️', labelBn: 'সার্ভিস' },
  ],
};

const FALLBACK_PERSONAL_FAQS = [
  { id: 'pf1', question: 'ট্রায়াল শেষে টাকা কেটে নেবে?', answer: 'না। কার্ড নেওয়াই হয় না, তাই আপনাআপনি টাকা কাটার সুযোগ নেই।' },
  { id: 'pf2', question: 'সত্যিই কি পুরো অ্যাপ নেট ছাড়াই চলে?', answer: 'হ্যাঁ। ব্যক্তিগত ও ব্যবসার হিসাব, বিক্রি, বাকি, খরচ, স্টক এবং রিপোর্ট অফলাইনে চলে।' },
  { id: 'pf3', question: 'ফোন হারালে হিসাব কী হবে?', answer: 'নতুন ফোনে একই নম্বর দিয়ে লগইন করলেই আপনার হিসাব ফিরে আসবে।' },
];

export const FALLBACK_PERSONAL = {
  hero: {
    title: 'আপনার দৈনন্দিন হিসাব, সহজে গুছিয়ে রাখুন',
    subtitle: 'আয়-ব্যয়ের হিসাব রাখুন ক্যাশবই অ্যাপে। খরচ ট্র্যাক করুন, সঞ্চয় বাড়ান — সম্পূর্ণ বিনামূল্যে।',
    primaryBtnText: '📲 Google Play থেকে ডাউনলোড',
    primaryBtnUrl: 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
  },
  features: [
    { id: 'pf1', icon: '💰', iconColor: 'navy', title: 'আয়-ব্যয়ের হিসাব', description: 'প্রতিদিনের খরচ ও আয় সহজে লিখে রাখুন।' },
    { id: 'pf2', icon: '🤝', iconColor: 'teal', title: 'ধার-দেনার হিসাব', description: 'কাকে ধার দিয়েছেন, কার কাছে পাওনা — সব মনে রাখুন।' },
    { id: 'pf3', icon: '🏦', iconColor: 'gold', title: 'সঞ্চয় ট্র্যাকিং', description: 'মাস শেষে কত সঞ্চয় হলো, সহজে দেখুন।' },
  ],
  steps: [
    { id: 's1', stepNumber: '১', title: 'মোবাইল নাম্বার দিয়ে লগইন করুন', description: 'কোনো জটিল রেজিস্ট্রেশন লাগবে না।' },
    { id: 's2', stepNumber: '২', title: 'দৈনন্দিন হিসাব লিখুন', description: 'আয়, ব্যয়, ধার-দেনা যোগ করুন।' },
    { id: 's3', stepNumber: '৩', title: 'রিপোর্ট দেখে সিদ্ধান্ত নিন', description: 'মাস শেষে সম্পূর্ণ চিত্র দেখুন।' },
  ],
  faqs: FALLBACK_PERSONAL_FAQS,
};

export const FALLBACK_FAQS_PERSONAL = FALLBACK_PERSONAL_FAQS;

const FALLBACK_BLOG_POSTS = [
  {
    id: 'fallback-1',
    title: 'ছোট ব্যবসার হিসাব রাখার ৫টি সহজ উপায়',
    category: { name: 'ব্যবসা টিপস' },
    publishedDate: '০১ জানু, ২০২৬',
    readingMinutes: 4,
    thumbColor: '#EBF4FB',
    emoji: '📒',
    content: 'ছোট ব্যবসার জন্য নিয়মিত হিসাব রাখা খুবই জরুরি। প্রতিদিনের বিক্রি, খরচ ও বাকির হিসাব আলাদা করে লিখে রাখলে মাস শেষে লাভ-ক্ষতি বোঝা সহজ হয়।\n\nক্যাশবই অ্যাপ ব্যবহার করে আপনি ইন্টারনেট ছাড়াই এই হিসাবগুলো রাখতে পারবেন এবং যেকোনো সময় রিপোর্ট দেখতে পারবেন।',
  },
  {
    id: 'fallback-2',
    title: 'বাকি টাকা তোলার ক্ষেত্রে কাস্টমারকে কীভাবে মনে করিয়ে দেবেন',
    category: { name: 'বাকি ব্যবস্থাপনা' },
    publishedDate: '১৫ জানু, ২০২৬',
    readingMinutes: 3,
    thumbColor: '#FFF4E5',
    emoji: '🔔',
    content: 'বাকি টাকা তোলার সময় সম্পর্ক নষ্ট না করে ভদ্রভাবে মনে করিয়ে দেওয়া গুরুত্বপূর্ণ। ক্যাশবই অ্যাপের SMS রিমাইন্ডার ফিচার ব্যবহার করে আপনি স্বয়ংক্রিয়ভাবে কাস্টমারকে জানাতে পারেন।',
  },
];

export const FALLBACK_BLOG = {
  hero: { title: 'ক্যাশবই ব্লগ', subtitle: 'হিসাব-নিকাশ, ব্যবসা পরিচালনা ও আর্থিক ব্যবস্থাপনা নিয়ে লেখা।' },
  categories: [{ id: 'c1', name: 'ব্যবসা টিপস' }, { id: 'c2', name: 'বাকি ব্যবস্থাপনা' }],
  posts: FALLBACK_BLOG_POSTS,
};

export function getFallbackBlogPost(id) {
  const post = FALLBACK_BLOG_POSTS.find((p) => String(p.id) === String(id)) || FALLBACK_BLOG_POSTS[0];
  const relatedPosts = FALLBACK_BLOG_POSTS.filter((p) => p.id !== post.id);
  return { post, relatedPosts };
}

export const FALLBACK_CONTACT = {
  hero: { title: 'আমাদের সাথে যোগাযোগ করুন', subtitle: 'প্রশ্ন আছে বা বিজনেস সেটআপ বুকিং করতে চান? আমরা আছি আপনার পাশে।' },
  siteSettings: FALLBACK_SITE_SETTINGS,
};

const money = (n) => ({ finalPrice: n, baseMonthlyPrice: n, discountPct: 0 });

export const FALLBACK_PRICING = {
  PERSONAL: {
    cycles: [
      { code: '1M', months: 1, label: '1 Month', labelBn: '১ মাস' },
      { code: '12M', months: 12, label: '12 Months', labelBn: '১২ মাস' },
    ],
    packages: [
      {
        id: 'p-free', code: 'FREE', name: 'Free', nameBn: 'ফ্রি', tagline: 'শুরু করুন একদম বিনামূল্যে',
        featured: false, customPricing: false, monthlyPrice: 0,
        prices: [{ cycleCode: '1M', ...money(0) }, { cycleCode: '12M', ...money(0) }],
      },
      {
        id: 'p-premium', code: 'PREMIUM', name: 'Premium', nameBn: 'প্রিমিয়াম', tagline: 'সব ফিচার সহ সম্পূর্ণ অভিজ্ঞতা',
        featured: true, customPricing: false, monthlyPrice: 99,
        prices: [{ cycleCode: '1M', ...money(99) }, { cycleCode: '12M', ...money(999) }],
      },
    ],
    featureGroups: [
      {
        category: 'CORE', categoryBn: 'মূল ফিচার',
        items: [
          { feature: 'Income & Expense', featureBn: 'আয়-ব্যয়ের হিসাব', values: ['Y', 'Y'] },
          { feature: 'Reports', featureBn: 'রিপোর্ট', values: ['Limited', 'Unlimited'] },
        ],
      },
    ],
  },
  BUSINESS: {
    cycles: [
      { code: '1M', months: 1, label: '1 Month', labelBn: '১ মাস' },
      { code: '6M', months: 6, label: '6 Months', labelBn: '৬ মাস' },
      { code: '12M', months: 12, label: '12 Months', labelBn: '১২ মাস' },
    ],
    packages: [
      {
        id: 'b-basic', code: 'BASIC', name: 'Basic', nameBn: 'বেসিক', tagline: 'একটি দোকানের জন্য',
        featured: false, customPricing: false, monthlyPrice: 299,
        prices: [{ cycleCode: '1M', ...money(299) }, { cycleCode: '6M', ...money(1614) }, { cycleCode: '12M', ...money(2999) }],
      },
      {
        id: 'b-premium', code: 'PREMIUM', name: 'Business', nameBn: 'বিজনেস', tagline: 'বাড়ন্ত ব্যবসার জন্য',
        featured: true, customPricing: false, monthlyPrice: 599,
        prices: [{ cycleCode: '1M', ...money(599) }, { cycleCode: '6M', ...money(3234) }, { cycleCode: '12M', ...money(5999) }],
      },
      {
        id: 'b-custom', code: 'CUSTOM', name: 'Enterprise', nameBn: 'এন্টারপ্রাইজ', tagline: 'বড় প্রতিষ্ঠান ও ডিস্ট্রিবিউটরের জন্য',
        featured: false, customPricing: true, monthlyPrice: null,
        prices: [],
      },
    ],
    featureGroups: [
      {
        category: 'CORE', categoryBn: 'মূল ফিচার',
        items: [
          { feature: 'Branches', featureBn: 'শাখা', values: ['Single', 'Multiple', 'Multiple'] },
          { feature: 'Stock Management', featureBn: 'স্টক ব্যবস্থাপনা', values: ['Y', 'Y', 'Y'] },
          { feature: 'Employee Accounts', featureBn: 'কর্মচারী একাউন্ট', values: ['N', 'Y', 'Y'] },
          { feature: 'Support', featureBn: 'সাপোর্ট', values: ['Regular', 'Priority', 'Dedicated'] },
        ],
      },
    ],
  },
};
