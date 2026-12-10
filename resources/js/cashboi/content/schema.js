/*
 * Editable text of the public website.
 *
 * Each page has sections ("blocks"); each block lists its fields and default text. The site renders the
 * defaults until an admin saves a block in /admin/page-content, which stores only that block's fields
 * (table site_content_blocks). Field types drive the admin form:
 *   text | textarea | url | icon | list (array of strings) | items (array of objects, see `fields`)
 * In any text, {trialDays} is replaced with the trial length from the "সব পেজ" settings.
 */

const seo = (title, description, keywords) => ({
  key: 'seo',
  label: 'SEO (গুগল সার্চ)',
  hint: 'গুগলে পেজের শিরোনাম ও বর্ণনা হিসেবে দেখায়। কিওয়ার্ডে মানুষ যা লিখে খোঁজে তা দিন।',
  fields: [
    { k: 'title', label: 'পেজের শিরোনাম (৬০ অক্ষরের মধ্যে)', type: 'text', max: 70 },
    { k: 'description', label: 'বর্ণনা (১৬০ অক্ষরের মধ্যে)', type: 'textarea', max: 170 },
    { k: 'keywords', label: 'কিওয়ার্ড', type: 'list' },
  ],
  defaults: { title, description, keywords },
});

const head = (tag, title, lead) => [
  { k: 'tag', label: 'ছোট ট্যাগ', type: 'text' },
  { k: 'title', label: 'শিরোনাম', type: 'text' },
  ...(lead === undefined ? [] : [{ k: 'lead', label: 'বর্ণনা', type: 'textarea' }]),
];

export const CONTENT_PAGES = [
  {
    key: 'global',
    label: 'সব পেজ',
    path: '/',
    blocks: [
      {
        key: 'general',
        label: 'সাধারণ',
        hint: 'পুরো সাইটে ব্যবহার হয়।',
        fields: [
          { k: 'trialDays', label: 'ফ্রি ট্রায়াল কত দিনের', type: 'text' },
          { k: 'startText', label: 'মূল বাটনের লেখা (শুরু করুন)', type: 'text' },
          { k: 'bookingText', label: 'সেটআপ বুকিং বাটনের লেখা', type: 'text' },
          { k: 'bookingUrl', label: 'সেটআপ বুকিং লিংক', type: 'url' },
          { k: 'downloadText', label: 'ডাউনলোড বাটনের লেখা', type: 'text' },
        ],
        defaults: {
          trialDays: '১৪',
          startText: 'ফ্রি ট্রায়াল শুরু করুন',
          bookingText: 'বিজনেস সেটআপ বুকিং দিন',
          bookingUrl: '/contact?topic=booking',
          downloadText: 'Google Play থেকে ডাউনলোড',
        },
      },
      {
        key: 'navbar',
        label: 'মেনু (উপরের নেভিগেশন)',
        fields: [
          { k: 'links', label: 'মেনুর লিংক', type: 'items', fields: [{ k: 'label', label: 'লেখা', type: 'text' }, { k: 'url', label: 'লিংক', type: 'url' }] },
          { k: 'loginText', label: 'ক্লায়েন্ট লগইন বাটন', type: 'text' },
          { k: 'ctaText', label: 'ডাউনলোড বাটন', type: 'text' },
        ],
        defaults: {
          links: [
            { label: 'হোম', url: '/' },
            { label: 'বিজনেস', url: '/business' },
            { label: 'পার্সোনাল', url: '/personal' },
            { label: 'প্যাকেজ', url: '/packages' },
            { label: 'ব্লগ', url: '/blog' },
            { label: 'যোগাযোগ', url: '/contact' },
          ],
          loginText: 'লগইন',
          ctaText: 'ফ্রি ডাউনলোড',
        },
      },
      {
        key: 'footer',
        label: 'ফুটার',
        hint: 'নিচের অংশের লিংক। “গ্রুপ” একই হলে এক কলামে থাকবে। কোম্পানির বর্ণনা ও যোগাযোগ তথ্য সাইট সেটিংস থেকে আসে।',
        fields: [
          { k: 'links', label: 'ফুটারের লিংক', type: 'items', fields: [{ k: 'group', label: 'গ্রুপ (কলাম)', type: 'text' }, { k: 'label', label: 'লেখা', type: 'text' }, { k: 'url', label: 'লিংক', type: 'url' }] },
          { k: 'ctaTitle', label: 'ফুটারের উপরের ব্যানার শিরোনাম', type: 'text' },
          { k: 'ctaText', label: 'ব্যানারের লেখা', type: 'textarea' },
          { k: 'copyright', label: 'কপিরাইট লেখা', type: 'text' },
        ],
        defaults: {
          links: [
            { group: 'প্রোডাক্ট', label: 'ব্যবসার হিসাব', url: '/business' },
            { group: 'প্রোডাক্ট', label: 'ব্যক্তিগত হিসাব', url: '/personal' },
            { group: 'প্রোডাক্ট', label: 'দাম ও প্ল্যান', url: '/packages' },
            { group: 'প্রোডাক্ট', label: 'ফিচার অনুরোধ', url: '/feature-requests' },
            { group: 'সাপোর্ট', label: 'বিজনেস সেটআপ', url: '/contact?topic=booking' },
            { group: 'সাপোর্ট', label: 'সাপোর্ট সেন্টার', url: '/support-center' },
            { group: 'সাপোর্ট', label: 'সচরাচর জিজ্ঞাসা', url: '/faq' },
            { group: 'সাপোর্ট', label: 'যোগাযোগ', url: '/contact' },
            { group: 'কোম্পানি', label: 'ব্লগ', url: '/blog' },
            { group: 'কোম্পানি', label: 'প্রাইভেসি পলিসি', url: '/privacy-policy' },
            { group: 'কোম্পানি', label: 'রিফান্ড নীতি', url: '/refund-policy' },
            { group: 'কোম্পানি', label: 'রিসেলার শর্তাবলী', url: '/referral-terms' },
          ],
          ctaTitle: 'আজই আপনার হিসাব গুছিয়ে নিন',
          ctaText: '{trialDays} দিন সম্পূর্ণ ফ্রি। কার্ড লাগবে না, ইন্টারনেট ছাড়াও চলে।',
          copyright: 'WEBNS Technology Ltd. সর্বস্বত্ব সংরক্ষিত।',
        },
      },
    ],
  },

  {
    key: 'home',
    label: 'হোম',
    path: '/',
    blocks: [
      seo(
        'CashBoi (ক্যাশবই) — হিসাব, ইনভেন্টরি, POS ও মানি ম্যানেজার অ্যাপ',
        'ক্যাশবই — বাংলাদেশের ফ্রি হিসাব রাখার অ্যাপ। ব্যবসার হিসাব, বাকির খাতা, স্টক, POS বিক্রি, আয়-ব্যয় ও পার্সোনাল ফিন্যান্স এক অ্যাপে। ইন্টারনেট ছাড়াও চলে।',
        ['হিসাব রাখার অ্যাপ', 'বাকির খাতা অ্যাপ', 'accounting app', 'inventory app', 'POS app', 'money manager app', 'personal finance app', 'digital khata'],
      ),
      {
        key: 'hero',
        label: 'হিরো (উপরের অংশ)',
        hint: 'শিরোনাম, ব্যাজ ও বাটন “হিরো সেকশন” ও “হিরো স্লাইড” পেজ থেকে আসে। এখানে বাকি ছোট লেখাগুলো।',
        fields: [
          { k: 'note', label: 'বাটনের নিচের ছোট লেখা', type: 'list' },
          { k: 'cardTitle', label: 'ডানের নমুনা কার্ডের শিরোনাম', type: 'text' },
          { k: 'cardLabel', label: 'কার্ডের বড় সংখ্যার লেবেল', type: 'text' },
          { k: 'cardValue', label: 'কার্ডের বড় সংখ্যা', type: 'text' },
          { k: 'cardTrend', label: 'কার্ডের ছোট লেখা', type: 'text' },
        ],
        defaults: {
          note: ['{trialDays} দিন সম্পূর্ণ ফ্রি', 'কার্ড লাগবে না', 'ইন্টারনেট ছাড়াও চলে'],
          cardTitle: 'আজকের হিসাব',
          cardLabel: 'মোট বাকি',
          cardValue: '৳ ১,২৫,৮০০',
          cardTrend: 'এই মাসে ১২% কমেছে',
        },
      },
      {
        key: 'about',
        label: 'ক্যাশবই কী (SEO অংশ)',
        hint: 'গুগলের জন্য গুরুত্বপূর্ণ — অ্যাকাউন্টিং, ইনভেন্টরি, POS, মানি ম্যানেজার ইত্যাদি শব্দ স্বাভাবিকভাবে রাখুন।',
        fields: [
          ...head(),
          { k: 'text', label: 'লেখা', type: 'textarea', rows: 5 },
          { k: 'chips', label: 'ছোট ট্যাগ', type: 'list' },
        ],
        defaults: {
          tag: 'ক্যাশবই কী?',
          title: 'এক অ্যাপে অ্যাকাউন্টিং, ইনভেন্টরি, POS আর মানি ম্যানেজার',
          text: 'ক্যাশবই (CashBoi) বাংলাদেশের দোকান, ছোট ও মাঝারি ব্যবসার জন্য তৈরি একটি হিসাব রাখার অ্যাপ। বিক্রি ও কেনা, কাস্টমারের বাকি, সাপ্লায়ারের দেনা, স্টক ও ইনভেন্টরি, খরচ আর লাভ-ক্ষতির রিপোর্ট — সব থাকে এক জায়গায়। ব্যক্তিগত আয়-ব্যয়, বাজেট ও সঞ্চয়ের হিসাবও রাখা যায় আলাদা করে। পুরো অ্যাপ বাংলায়, ইন্টারনেট ছাড়াও চলে।',
          chips: ['অ্যাকাউন্টিং', 'বাকির খাতা', 'ইনভেন্টরি ও স্টক', 'POS বিক্রি', 'আয়-ব্যয়', 'মানি ম্যানেজার', 'পার্সোনাল ফিন্যান্স', 'ডিজিটাল রসিদ'],
        },
      },
      {
        key: 'problem',
        label: 'সমস্যা',
        fields: [
          ...head(),
          { k: 'paragraphs', label: 'অনুচ্ছেদ', type: 'list', area: true },
          { k: 'items', label: 'সমস্যার কার্ড', type: 'items', fields: [{ k: 'icon', label: 'ইমোজি', type: 'text' }, { k: 'title', label: 'শিরোনাম', type: 'text' }, { k: 'text', label: 'লেখা', type: 'textarea' }] },
        ],
        defaults: {
          tag: 'সমস্যা',
          title: 'প্রতিদিনের ছোট হিসাবই একদিন বড় সমস্যা হয়ে দাঁড়ায়',
          paragraphs: [
            'সারাদিন দোকানে ব্যস্ততা। কেউ বাকি নিলেন, কেউ পুরোনো টাকা দিলেন, নতুন মাল কিনতে টাকা গেল। দিন শেষে মনে হয়, “সব হিসাব তো রেখেছি...”',
            'কিন্তু মাস শেষে জানতে গেলে শুরু হয় খাতা খোঁজা, ক্যালকুলেটরের টেপ আর হিসাব মেলানোর ঝামেলা।',
          ],
          items: [
            { icon: '💸', title: 'বাকির টাকা মাসের পর মাস আটকে থাকে', text: 'মনে করিয়ে দিতে ভুলে যান, বারবার তাগাদা দিলে সম্পর্ক নষ্ট হয়।' },
            { icon: '📦', title: 'স্টকেই আটকে থাকে সবচেয়ে বেশি টাকা', text: 'কোন মাল ঘুরছে আর কোনটা পড়ে আছে, খাতা তা বলে না।' },
            { icon: '📓', title: 'খাতা হারায়, ভেজে, ছিঁড়ে যায়', text: 'এক বছরের হিসাব এক মুহূর্তে শেষ।' },
            { icon: '🤔', title: 'লাভ হচ্ছে না লস, বোঝা যায় না', text: 'ক্যাশবাক্সে টাকা থাকলেই ব্যবসায় লাভ হয় না।' },
          ],
        },
      },
      {
        key: 'features',
        label: 'ফিচার (শিরোনাম)',
        hint: 'ফিচারের কার্ডগুলো “ফিচার” পেজের হোম ট্যাব থেকে আসে।',
        fields: head('', '', ''),
        defaults: {
          tag: 'পুরো ব্যবসা এক জায়গায়',
          title: 'খাতা থেকে ডিজিটাল ব্যবস্থাপনায়',
          lead: 'বিক্রি থেকে স্টক, বাকি থেকে রিপোর্ট — আপনার ব্যবসার প্রতিদিনের কাজ গুছিয়ে নিন।',
        },
      },
      {
        key: 'offline',
        label: 'অফলাইন',
        fields: [
          ...head('', '', ''),
          { k: 'points', label: 'পয়েন্ট', type: 'items', fields: [{ k: 'icon', label: 'আইকন', type: 'icon' }, { k: 'text', label: 'লেখা', type: 'text' }] },
          { k: 'visualTitle', label: 'ছবির শিরোনাম', type: 'text' },
          { k: 'visualText', label: 'ছবির লেখা', type: 'text' },
        ],
        defaults: {
          tag: 'সবচেয়ে বড় পার্থক্য',
          title: 'নেট থাকুক বা না থাকুক, আপনার হিসাব থেমে থাকবে না',
          lead: 'ক্যাশবইয়ের পুরো অ্যাপ ইন্টারনেট ছাড়াই চলে। বিদ্যুৎ গেলেও, নেট গেলেও, দোকান চলতে থাকে।',
          points: [
            { icon: 'WifiOff', text: 'গ্রাম, বাজার বা নেটের দুর্বল জায়গায়ও দ্রুত' },
            { icon: 'Database', text: 'ডেটা খরচ প্রায় নেই বললেই চলে' },
            { icon: 'Store', text: 'মেলা, হাট বা ভ্রাম্যমাণ বিক্রিতেও হিসাব চালু' },
          ],
          visualTitle: 'অফলাইন মোড',
          visualText: 'হিসাব ফোনেই সেভ হচ্ছে',
        },
      },
      {
        key: 'split',
        label: 'ব্যক্তিগত ও ব্যবসা',
        fields: [
          ...head('', '', ''),
          { k: 'personalTitle', label: 'ব্যক্তিগত — শিরোনাম', type: 'text' },
          { k: 'personalText', label: 'ব্যক্তিগত — লেখা', type: 'text' },
          { k: 'businessTitle', label: 'ব্যবসা — শিরোনাম', type: 'text' },
          { k: 'businessText', label: 'ব্যবসা — লেখা', type: 'text' },
          { k: 'highlight', label: 'নিচের হাইলাইট লেখা', type: 'textarea' },
        ],
        defaults: {
          tag: 'একই অ্যাপে দুই জগৎ',
          title: 'ব্যক্তিগত ও ব্যবসা, আলাদা আলাদা',
          lead: 'একই লগইন, কিন্তু হিসাব কখনও মিশবে না। ব্যবসার টাকা আর নিজের টাকা আলাদা রাখুন।',
          personalTitle: 'ব্যক্তিগত',
          personalText: 'আয়-ব্যয়, ধার, সঞ্চয়',
          businessTitle: 'ব্যবসা',
          businessText: 'বিক্রি, বাকি, স্টক, কর্মচারী',
          highlight: 'ফলে মাস শেষে আপনি জানবেন — ব্যবসা কত দিল, আর আপনি কত নিলেন।',
        },
      },
      {
        key: 'control',
        label: 'মোবাইল ও ওয়েব',
        fields: [
          ...head('', '', ''),
          { k: 'mobileTitle', label: 'মোবাইল — শিরোনাম', type: 'text' },
          { k: 'mobileText', label: 'মোবাইল — লেখা', type: 'textarea' },
          { k: 'webTitle', label: 'ওয়েব — শিরোনাম', type: 'text' },
          { k: 'webText', label: 'ওয়েব — লেখা', type: 'textarea' },
          { k: 'highlight', label: 'হাইলাইট লেখা', type: 'textarea' },
        ],
        defaults: {
          tag: 'দুই ডিভাইসেই এক হিসাব',
          title: 'যেখানেই থাকুন, ব্যবসা থাকুক নিয়ন্ত্রণে',
          lead: 'দোকানে বসে, অফিসে, বাড়িতে — কিংবা ব্যবসার কাজে বাইরে থাকলেও।',
          mobileTitle: 'মোবাইল অ্যাপ',
          mobileText: 'দোকানে দাঁড়িয়ে দ্রুত এন্ট্রি, বাকি দেখা, রসিদ পাঠানো। নেট ছাড়াই।',
          webTitle: 'ওয়েব ভার্সন',
          webText: 'কম্পিউটারের বড় স্ক্রিনে বিস্তারিত রিপোর্ট, স্টক আপডেট, মাস শেষের হিসাব।',
          highlight: 'দোকানে কর্মচারী মোবাইলে এন্ট্রি করছেন, আপনি বাসায় কম্পিউটারে সেটা দেখছেন — একই সময়ে।',
        },
      },
      {
        key: 'ways',
        label: 'শুরু করার দুটো রাস্তা',
        fields: [
          ...head('', '', ''),
          { k: 'selfTitle', label: 'নিজে নিজে — শিরোনাম', type: 'text' },
          { k: 'selfSteps', label: 'নিজে নিজে — ধাপ', type: 'list' },
          { k: 'teamTitle', label: 'আমাদের টিম — শিরোনাম', type: 'text' },
          { k: 'teamSteps', label: 'আমাদের টিম — ধাপ', type: 'list' },
        ],
        defaults: {
          tag: 'শুরু করার দুটো রাস্তা',
          title: 'বড় কোনো প্রস্তুতির দরকার নেই',
          lead: 'নিচের যেকোনো একটি পথে আজই আপনার হিসাব গুছিয়ে নেওয়া শুরু করুন।',
          selfTitle: 'নিজে নিজে — ১৫ মিনিটে',
          selfSteps: ['মোবাইল নাম্বার দিয়ে লগইন', 'ব্যবসার নাম, ধরন ও শাখা বসান', 'পুরোনো খাতার বাকিগুলো তুলে ফেলুন', 'পণ্যের তালিকা যোগ করুন — ব্যস, শুরু'],
          teamTitle: 'আমাদের টিম করে দিক — একই দিনে',
          teamSteps: ['বুকিং দিন — ফোনে বা ফর্মে', 'আমাদের এক্সপার্ট আপনার ব্যবসায় আসবেন', 'পণ্য, কাস্টমার, সাপ্লায়ার, প্রাথমিক হিসাব — সব সেট করে দেবেন', 'আপনাকে ও আপনার লোকজনকে হাতে-কলমে শিখিয়ে যাবেন'],
        },
      },
      {
        key: 'setup',
        label: 'বিজনেস সেটআপ ব্যানার',
        fields: [
          ...head(),
          { k: 'text', label: 'লেখা', type: 'textarea' },
          { k: 'highlight', label: 'হাইলাইট লেখা', type: 'textarea' },
          { k: 'items', label: 'যা যা করে দিই', type: 'list' },
        ],
        defaults: {
          tag: 'আমরা করে দিই',
          title: 'পুরো বিজনেস সেটআপের দায়িত্ব আমাদের',
          text: 'পাঁচ বছরের খাতা, শত শত কাস্টমারের বাকি, গুদামের মাল — সব একদিনে গুছিয়ে দিই। আপনার কাজ শুধু ব্যবসা দেখা।',
          highlight: 'আমাদের দক্ষ টিম প্রতিদিন ১০০+ ব্যবসা ক্যাশবইয়ে সেটআপ করে থাকে। আপনার ব্যবসা এখনও কেন নয়?',
          items: ['ব্যবসার প্রোফাইল ও শাখা', 'পুরোনো বাকির খাতা', 'সাপ্লায়ারের দেনা', 'পণ্য ও স্টক', 'কর্মচারী একাউন্ট', 'হাতে-কলমে ট্রেনিং'],
        },
      },
      {
        key: 'audience',
        label: 'কাদের জন্য',
        fields: [...head('', '', ''), { k: 'items', label: 'ব্যবসার ধরন', type: 'list' }],
        defaults: {
          tag: 'আপনার জন্য তৈরি',
          title: 'ছোট ব্যবসার বড় স্বপ্ন',
          lead: 'মুদি, ফার্মেসি, হার্ডওয়্যার, ফ্যাশন, কৃষি, পাইকারি, রেস্টুরেন্ট বা সার্ভিস ব্যবসা — ক্যাশবই আপনার সঙ্গে বড় হবে।',
          items: ['মুদি ও ডিপার্টমেন্টাল স্টোর', 'ফার্মেসি', 'হার্ডওয়্যার ও ইলেকট্রিক', 'কাপড় ও কসমেটিক্স', 'কৃষি, সার ও বীজ', 'পাইকারি ও ডিস্ট্রিবিউশন', 'রেস্টুরেন্ট ও হোটেল', 'সার্ভিস ও ঠিকাদারি'],
        },
      },
      {
        key: 'know',
        label: 'আত্মজিজ্ঞাসা',
        fields: [
          ...head(),
          { k: 'intro', label: 'শুরুর লেখা', type: 'textarea' },
          { k: 'questions', label: 'প্রশ্নগুলো', type: 'list' },
          { k: 'highlight', label: 'হাইলাইট লেখা', type: 'textarea' },
        ],
        defaults: {
          tag: 'আত্মজিজ্ঞাসা',
          title: 'আপনার ব্যবসা সম্পর্কে আপনি কতটা জানেন?',
          intro: 'একজন সফল ব্যবসায়ী শুধু জানেন না আজ কত টাকা বিক্রি হয়েছে। তিনি জানতে চান —',
          questions: ['কোন পণ্য বেশি বিক্রি হচ্ছে?', 'কোথায় বেশি খরচ হচ্ছে?', 'কার কাছে কত পাওনা?', 'কোন সাপ্লায়ারকে কত দিতে হবে?', 'ব্যবসার প্রকৃত অবস্থাটা আসলে কী?'],
          highlight: 'ব্যবসায় অনুমান দিয়ে সিদ্ধান্ত নেওয়া যায় — কিন্তু তথ্য দিয়ে সঠিক সিদ্ধান্ত নেওয়া যায়। ক্যাশবই আপনার ব্যবসার গুরুত্বপূর্ণ তথ্যগুলো গুছিয়ে দেখতে সাহায্য করে।',
        },
      },
      {
        key: 'why',
        label: 'কেন ক্যাশবই',
        fields: [
          ...head(),
          { k: 'items', label: 'কারণ', type: 'items', fields: [{ k: 'icon', label: 'আইকন', type: 'icon' }, { k: 'title', label: 'শিরোনাম', type: 'text' }, { k: 'text', label: 'লেখা', type: 'textarea' }] },
        ],
        defaults: {
          tag: 'কেন ক্যাশবই?',
          title: 'জটিল হিসাবকে সহজভাবে সামলানোর জন্য তৈরি',
          items: [
            { icon: 'Sparkles', title: 'সহজ', text: 'বাংলায় সব, বড় লেখা, কম বাটন — জটিল হিসাবও সহজে চালানো যায়।' },
            { icon: 'Zap', title: 'দ্রুত', text: 'দৈনন্দিন লেনদেন কয়েক সেকেন্ডেই সংরক্ষণ। কাস্টমারকে দাঁড় করিয়ে রাখতে হয় না।' },
            { icon: 'LayoutGrid', title: 'গোছানো', text: 'ব্যবসার সব গুরুত্বপূর্ণ তথ্য এক জায়গায়। খুঁজতে হয় না, চোখের সামনেই থাকে।' },
            { icon: 'ShieldCheck', title: 'নির্ভরযোগ্য', text: 'নেট থাকুক বা না থাকুক, অ্যাপ চলে। হিসাব থেমে থাকে না।' },
            { icon: 'Handshake', title: 'সহযোগিতাপূর্ণ', text: 'প্রয়োজনে আমাদের দক্ষ টিম আপনার ব্যবসায় গিয়ে সেটআপ করে দেবে। একা লড়তে হবে না।' },
            { icon: 'Building2', title: 'ব্যবসাবান্ধব', text: 'বিদেশি সফটওয়্যারের অনুবাদ নয় — বাংলাদেশের ব্যবসার বাস্তব প্রয়োজন মাথায় রেখেই তৈরি।' },
          ],
        },
      },
      {
        key: 'trust',
        label: 'নিরাপত্তা',
        fields: [
          ...head(),
          { k: 'items', label: 'পয়েন্ট', type: 'items', fields: [{ k: 'icon', label: 'আইকন', type: 'icon' }, { k: 'text', label: 'লেখা', type: 'textarea' }] },
        ],
        defaults: {
          tag: 'আপনার হিসাব, শুধুই আপনার',
          title: 'নিরাপত্তা নিয়ে আপস নেই',
          items: [
            { icon: 'ShieldCheck', text: 'অনুমতি ছাড়া আপনার হিসাব কেউ দেখতে পাবে না, কারও কাছে বিক্রি করা হয় না।' },
            { icon: 'LockKeyhole', text: 'PIN লক দিয়ে অন্যের চোখ থেকে হিসাব আড়ালে রাখুন।' },
            { icon: 'Database', text: 'নেট ছাড়া চললে ডেটা আপনার ফোনেই থাকে, বাইরে যাওয়ার দরকার পড়ে না।' },
            { icon: 'HelpCircle', text: 'সমস্যা হলে বাংলায় ফোনে কথা বলুন — রোবট নয়, মানুষ ধরবে।' },
          ],
        },
      },
      {
        key: 'testimonials',
        label: 'মতামত (শিরোনাম)',
        hint: 'মতামতগুলো “টেস্টিমোনিয়াল” পেজ থেকে আসে।',
        fields: head(),
        defaults: { tag: 'তারা আছেন ক্যাশবইয়ের সঙ্গে', title: 'হিসাবের ঝামেলা কমেছে, নিয়ন্ত্রণ বেড়েছে' },
      },
      {
        key: 'pricing',
        label: 'দাম ও প্ল্যান',
        fields: [
          ...head('', '', ''),
          { k: 'plans', label: 'প্ল্যান', type: 'items', fields: [
            { k: 'name', label: 'নাম', type: 'text' }, { k: 'badge', label: 'ব্যাজ (যেমন: জনপ্রিয়)', type: 'text' },
            { k: 'price', label: 'দাম', type: 'text' }, { k: 'period', label: 'মেয়াদ (যেমন: /মাস)', type: 'text' },
            { k: 'note', label: 'কার জন্য', type: 'text' }, { k: 'btnText', label: 'বাটন', type: 'text' }, { k: 'btnUrl', label: 'লিংক', type: 'url' },
          ] },
        ],
        defaults: {
          tag: 'দাম ও প্ল্যান',
          title: 'আগে ব্যবহার করে দেখুন, তারপর সিদ্ধান্ত নিন',
          lead: '{trialDays} দিন সম্পূর্ণ ফ্রি। কার্ড লাগবে না, আগাম টাকা দিতে হবে না।',
          plans: [
            { name: 'বেসিক', badge: '', price: '৳ ২৯৯', period: '/মাস', note: 'একটি দোকানের জন্য', btnText: 'বিস্তারিত দেখুন', btnUrl: '/packages' },
            { name: 'বিজনেস', badge: 'জনপ্রিয়', price: '৳ ৫৯৯', period: '/মাস', note: 'বাড়ন্ত ব্যবসার জন্য', btnText: 'বিস্তারিত দেখুন', btnUrl: '/packages' },
            { name: 'এন্টারপ্রাইজ', badge: '', price: 'কথা বলে ঠিক করুন', period: '', note: 'বড় প্রতিষ্ঠান ও ডিস্ট্রিবিউটরের জন্য', btnText: 'যোগাযোগ করুন', btnUrl: '/contact' },
          ],
        },
      },
      {
        key: 'faq',
        label: 'প্রশ্নোত্তর (হোম)',
        fields: [
          ...head(),
          { k: 'items', label: 'প্রশ্ন', type: 'items', fields: [{ k: 'q', label: 'প্রশ্ন', type: 'text' }, { k: 'a', label: 'উত্তর', type: 'textarea' }] },
        ],
        defaults: {
          tag: 'প্রশ্ন আছে?',
          title: 'শুরু করার আগে যা জানা দরকার',
          items: [
            { q: 'ট্রায়াল শেষে টাকা কেটে নেবে?', a: 'না। কার্ড নেওয়াই হয় না, তাই আপনাআপনি টাকা কাটার সুযোগ নেই।' },
            { q: 'সত্যিই কি পুরো অ্যাপ নেট ছাড়াই চলে?', a: 'হ্যাঁ। ব্যক্তিগত ও ব্যবসার হিসাব, বিক্রি, বাকি, খরচ, স্টক এবং রিপোর্ট অফলাইনে চলে।' },
            { q: 'ফোন হারালে হিসাব কী হবে?', a: 'নতুন ফোনে একই নম্বর দিয়ে লগইন করলেই আপনার হিসাব ফিরে আসবে।' },
          ],
        },
      },
      {
        key: 'cta',
        label: 'শেষের আহ্বান',
        fields: [
          { k: 'eyebrow', label: 'উপরের ছোট লেখা', type: 'textarea' },
          { k: 'title', label: 'শিরোনাম', type: 'text' },
          { k: 'text', label: 'লেখা', type: 'text' },
        ],
        defaults: {
          eyebrow: 'ব্যবসা পরিচালনার জন্য আপনাকে আরও বড় হতে হবে না। বরং ব্যবসাকে গুছিয়ে নিলেই বড় হওয়ার পথটা সহজ হয়।',
          title: 'আজই আপনার ব্যবসার হিসাব গুছিয়ে নিন',
          text: '{trialDays} দিন সম্পূর্ণ ফ্রি। কার্ড লাগবে না, লুকানো খরচ নেই।',
        },
      },
    ],
  },

  {
    key: 'business',
    label: 'বিজনেস',
    path: '/business',
    blocks: [
      seo(
        'ব্যবসার হিসাব, ইনভেন্টরি ও POS সফটওয়্যার',
        'দোকান ও ব্যবসার বাকি, স্টক ও ইনভেন্টরি, POS বিক্রি, কর্মচারী ও লাভ-ক্ষতির পুরো হিসাব রাখুন ক্যাশবই দিয়ে। একাধিক শাখা, ইন্টারনেট ছাড়াও চলে।',
        ['ব্যবসার হিসাব অ্যাপ', 'দোকানের হিসাব', 'inventory management software', 'stock management app', 'POS software Bangladesh', 'business accounting app', 'বাকির হিসাব'],
      ),
      { key: 'features', label: 'ফিচার (শিরোনাম)', hint: 'কার্ডগুলো “ফিচার” পেজের বিজনেস ট্যাব থেকে আসে।', fields: head('', '', ''), defaults: { tag: 'বিজনেস ফিচার', title: 'ব্যবসার সব কিছু এক অ্যাপেই', lead: 'ছোট দোকান থেকে মাঝারি ব্যবসা — CashBoi Business সবার জন্য।' } },
      { key: 'types', label: 'ব্যবসার ধরন (শিরোনাম)', hint: 'তালিকা “বিজনেস টাইপ” পেজ থেকে আসে।', fields: head('', '', ''), defaults: { tag: 'কারা ব্যবহার করছেন', title: 'সব ধরনের ব্যবসায় CashBoi', lead: 'আপনার ব্যবসা যেমনই হোক, হিসাবের নিয়ম একই — আর ক্যাশবই সেটা সহজ করে।' } },
      { key: 'cta', label: 'শেষের আহ্বান', fields: [{ k: 'title', label: 'শিরোনাম', type: 'text' }, { k: 'text', label: 'লেখা', type: 'textarea' }], defaults: { title: 'আপনার ব্যবসা ডিজিটাল করুন আজই', text: 'CashBoi Business-এর সাথে আপনার ব্যবসার হিসাব নিখুঁতভাবে রাখুন। {trialDays} দিন সম্পূর্ণ ফ্রি।' } },
    ],
  },

  {
    key: 'personal',
    label: 'পার্সোনাল',
    path: '/personal',
    blocks: [
      seo(
        'ব্যক্তিগত আয়-ব্যয় ও মানি ম্যানেজার অ্যাপ',
        'দৈনন্দিন আয়-ব্যয়, বাজেট, ধার-দেনা ও সঞ্চয়ের হিসাব রাখুন ক্যাশবই অ্যাপে। বাংলায় সহজ মানি ম্যানেজার ও এক্সপেন্স ট্র্যাকার — সম্পূর্ণ ফ্রি।',
        ['মানি ম্যানেজার অ্যাপ', 'আয় ব্যয় হিসাব', 'খরচের হিসাব', 'money manager app', 'expense tracker', 'personal finance app', 'budget app'],
      ),
      { key: 'features', label: 'ফিচার (শিরোনাম)', hint: 'কার্ডগুলো “ফিচার” পেজের পার্সোনাল ট্যাব থেকে আসে।', fields: head('', '', ''), defaults: { tag: 'পার্সোনাল ফিচার', title: 'আপনার আর্থিক জীবন একটু সহজ করুন', lead: 'মাসে কত আয় হলো, কোথায় কত গেল — এসব জানলে সঞ্চয় করা সহজ হয়।' } },
      { key: 'steps', label: 'ধাপ (শিরোনাম)', hint: 'ধাপগুলো “ধাপসমূহ” পেজ থেকে আসে। {n} = ধাপের সংখ্যা।', fields: head(), defaults: { tag: 'কীভাবে কাজ করে', title: 'মাত্র {n} ধাপে শুরু করুন' } },
      { key: 'faq', label: 'প্রশ্নোত্তর (শিরোনাম)', hint: 'প্রশ্নগুলো “FAQ” পেজ থেকে আসে।', fields: head(), defaults: { tag: 'সচরাচর জিজ্ঞাসা', title: 'যা জানতে চান' } },
      { key: 'cta', label: 'শেষের আহ্বান', fields: [{ k: 'title', label: 'শিরোনাম', type: 'text' }, { k: 'text', label: 'লেখা', type: 'textarea' }], defaults: { title: 'এখনই শুরু করুন — ১০০% বিনামূল্যে', text: 'আপনার আর্থিক ভবিষ্যৎ গড়তে CashBoi আপনার পাশে।' } },
    ],
  },

  {
    key: 'blog',
    label: 'ব্লগ',
    path: '/blog',
    blocks: [
      seo('ব্লগ — হিসাব, ব্যবসা ও সঞ্চয়ের টিপস', 'হিসাব-নিকাশ, দোকান ও ব্যবসা পরিচালনা, ইনভেন্টরি, বাজেট ও সঞ্চয় নিয়ে ক্যাশবইয়ের বাংলা ব্লগ।', ['হিসাব টিপস', 'ব্যবসার টিপস', 'সঞ্চয় টিপস', 'accounting tips', 'small business Bangladesh']),
      { key: 'list', label: 'তালিকা পেজ', fields: [{ k: 'allLabel', label: '“সব” ফিল্টারের লেখা', type: 'text' }, { k: 'empty', label: 'পোস্ট না থাকলে লেখা', type: 'text' }], defaults: { allLabel: 'সব', empty: 'এই ক্যাটাগরিতে এখনো কোনো পোস্ট নেই।' } },
    ],
  },

  {
    key: 'contact',
    label: 'যোগাযোগ',
    path: '/contact',
    blocks: [
      seo('যোগাযোগ ও বিজনেস সেটআপ বুকিং', 'ক্যাশবই সম্পর্কে প্রশ্ন, সাপোর্ট বা দোকানে ফ্রি বিজনেস সেটআপ বুকিং করতে আমাদের সাথে যোগাযোগ করুন।', ['ক্যাশবই যোগাযোগ', 'cashboi contact', 'বিজনেস সেটআপ']),
      {
        key: 'form',
        label: 'ফর্ম',
        hint: 'যোগাযোগের ঠিকানা, ফোন ও সামাজিক মাধ্যম সাইট সেটিংস থেকে আসে।',
        fields: [
          ...head(),
          { k: 'subjects', label: 'বিষয়ের তালিকা (প্রথমটি ডিফল্ট)', type: 'list' },
          { k: 'success', label: 'পাঠানোর পরের লেখা', type: 'text' },
          { k: 'infoTag', label: 'তথ্য অংশের ট্যাগ', type: 'text' },
          { k: 'infoTitle', label: 'তথ্য অংশের শিরোনাম', type: 'text' },
        ],
        defaults: {
          tag: 'বার্তা পাঠান',
          title: 'আমাদের লিখুন',
          subjects: ['সাধারণ জিজ্ঞাসা', 'বিজনেস সেটআপ বুকিং', 'প্রযুক্তিগত সমস্যা', 'ফিচার অনুরোধ', 'সহযোগিতা', 'অন্যান্য'],
          success: 'আপনার বার্তা পাঠানো হয়েছে। খুব শিগগির আমরা যোগাযোগ করব। ধন্যবাদ!',
          infoTag: 'যোগাযোগের তথ্য',
          infoTitle: 'সরাসরি কথা বলুন',
        },
      },
    ],
  },

  {
    key: 'faq',
    label: 'FAQ পেজ',
    path: '/faq',
    blocks: [
      seo('সচরাচর জিজ্ঞাসা (FAQ)', 'ক্যাশবই অ্যাপ, দাম, ট্রায়াল, অফলাইন ব্যবহার, ডেটা নিরাপত্তা ও সাপোর্ট নিয়ে সবচেয়ে সাধারণ প্রশ্ন ও উত্তর।', ['ক্যাশবই প্রশ্ন', 'cashboi faq']),
      { key: 'header', label: 'পেজের উপরের অংশ', hint: 'প্রশ্নগুলো “FAQ” পেজ থেকে আসে।', fields: [...head('', '', ''), { k: 'helpText', label: 'নিচের সাহায্যের লেখা', type: 'text' }], defaults: { tag: 'সচরাচর জিজ্ঞাসা', title: 'আপনার প্রশ্নের উত্তর', lead: 'ক্যাশবই সম্পর্কিত সবচেয়ে সাধারণ প্রশ্ন ও তাদের উত্তর এখানে দেখুন।', helpText: 'উত্তর খুঁজে পাননি? আমাদের সাথে সরাসরি যোগাযোগ করুন।' } },
    ],
  },

  {
    key: 'support',
    label: 'সাপোর্ট সেন্টার',
    path: '/support-center',
    blocks: [
      seo('সাপোর্ট সেন্টার', 'ক্যাশবই ব্যবহারে সহায়তা প্রয়োজন? ফোন, ইমেইল, হোয়াটসঅ্যাপ ও লাইভ চ্যাটে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।', ['ক্যাশবই সাপোর্ট', 'cashboi support']),
      {
        key: 'header',
        label: 'পেজের লেখা',
        fields: [
          ...head('', '', ''),
          { k: 'topics', label: 'সাহায্যের বিষয়', type: 'items', fields: [{ k: 'icon', label: 'আইকন', type: 'icon' }, { k: 'title', label: 'শিরোনাম', type: 'text' }, { k: 'text', label: 'লেখা', type: 'textarea' }, { k: 'url', label: 'লিংক', type: 'url' }] },
        ],
        defaults: {
          tag: 'সাপোর্ট সেন্টার',
          title: 'কীভাবে সাহায্য করতে পারি?',
          lead: 'প্রশ্ন, সমস্যা বা পরামর্শ — বাংলায় কথা বলুন আমাদের সাপোর্ট টিমের সাথে।',
          topics: [
            { icon: 'HelpCircle', title: 'সচরাচর জিজ্ঞাসা', text: 'বেশিরভাগ প্রশ্নের উত্তর এখানে আগেই দেওয়া আছে।', url: '/faq' },
            { icon: 'Store', title: 'বিজনেস সেটআপ', text: 'আমাদের টিম আপনার দোকানে এসে সব সেট করে দেবে।', url: '/contact?topic=booking' },
            { icon: 'Sparkles', title: 'ফিচার অনুরোধ', text: 'নতুন কোনো সুবিধা চান? জানান, ভোট দিন।', url: '/feature-requests' },
            { icon: 'Receipt', title: 'দাম ও প্ল্যান', text: 'কোন প্যাকেজ আপনার জন্য ঠিক, দেখে নিন।', url: '/packages' },
          ],
        },
      },
    ],
  },
];

export const CONTENT_PAGE_MAP = Object.fromEntries(CONTENT_PAGES.map((p) => [p.key, p]));
