<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashboiHomeSection extends Model
{
    use HasFactory;

    public const BUSINESS_ICONS = ['Store', 'ShoppingBag', 'Pill', 'Smartphone', 'Shirt', 'Wrench', 'Truck'];

    public const REPORT_ICONS = ['ShoppingCart', 'ChartColumnIncreasing', 'Users', 'FileText'];

    public const REPORT_COLORS = ['green', 'violet', 'orange', 'sky'];

    protected $fillable = [
        'section_key',
        'title',
        'content',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'content' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * All sections of /cashBoi/home with their default content.
     */
    public static function defaultSections(): array
    {
        return [
            'hero' => [
                'title' => 'Hero Section',
                'sort_order' => 1,
                'content' => [
                    'badgeText' => 'ব্যবসার জন্য সম্পূর্ণ হিসাব ও POS অ্যাপ',
                    'primaryBtnText' => 'Google Play থেকে ডাউনলোড করুন',
                    'primaryBtnUrl' => 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
                    'secondaryBtnText' => 'ফ্রি ডেমো বুক করুন',
                    'secondaryBtnUrl' => '/contact',
                    'heroImage' => '/assets/c2.gif',
                    'heroVideo' => '',
                    'heroImageAlt' => 'ক্যাশবইয়ে ব্যবসার হিসাব রাখার অ্যানিমেশন',
                    'notes' => [
                        'ইন্টারনেট ছাড়াও চলে',
                        'বাংলা ও ইংরেজি দুই ভাষায়',
                        'ফ্রি শুরু করা যায়',
                    ],
                    'slides' => [
                        [
                            'title' => 'ব্যবসার <em>হিসাব, স্টক ও বাকি</em> — সব এক অ্যাপে',
                            'subtitle' => 'খাতা-কলমের ঝামেলা ছেড়ে মোবাইল থেকেই বিক্রি, বাকির খাতা, স্টক ও লাভ-ক্ষতির হিসাব রাখুন।',
                        ],
                    ],
                    'stats' => [
                        ['value' => '১০,০০০+', 'label' => 'ব্যবসায়ীর আস্থা'],
                        ['value' => '৯৯.৯%', 'label' => 'আপটাইম ও সুরক্ষা'],
                        ['value' => '১০০%', 'label' => 'অফলাইন সাপোর্ট'],
                    ],
                ],
            ],
            'about' => [
                'title' => 'About Section',
                'sort_order' => 2,
                'content' => [
                    'tag' => 'ক্যাশবই কী?',
                    'title' => 'আপনার ব্যবসার ডিজিটাল খাতা ও ম্যানেজার',
                    'text' => 'ছোট ও মাঝারি ব্যবসার প্রতিদিনের বিক্রি, বাকি, খরচ এবং স্টক হিসাব সহজ করতে তৈরি ক্যাশবই।',
                    'chips' => ['দোকান', 'সুপারশপ', 'ফার্মেসি', 'পাইকারি ব্যবসা', 'সার্ভিস সেন্টার'],
                    'panelItems' => [
                        ['icon' => 'Receipt', 'title' => 'বিক্রি ও POS', 'text' => 'রসিদসহ দ্রুত বিক্রি'],
                        ['icon' => 'BellRing', 'title' => 'বাকির খাতা', 'text' => 'SMS রিমাইন্ডার'],
                        ['icon' => 'Package', 'title' => 'ইনভেন্টরি', 'text' => 'স্টক ও কম-স্টক অ্যালার্ট'],
                        ['icon' => 'Wallet', 'title' => 'মানি ম্যানেজার', 'text' => 'আয়-ব্যয় ও বাজেট'],
                    ],
                ],
            ],
            'problem' => [
                'title' => 'Problem Section',
                'sort_order' => 3,
                'content' => [
                    'headingPrefix' => 'ব্যবসা চলছে, কিন্তু',
                    'headingHighlight' => 'হিসাব মিলছে তো?',
                    'image' => '/assets/c1.png',
                    'imageAlt' => 'দোকানের কাউন্টারে খাতায় হিসাব লিখছেন এক ব্যবসায়ী, পাশে জমে থাকা রসিদ মেলানোর দৃশ্য।',
                    'items' => [
                        ['icon' => 'Wallet', 'title' => 'দিনশেষে ক্যাশ মিলছে না'],
                        ['icon' => 'Calculator', 'title' => 'বাকির হিসাব হারিয়ে যাচ্ছে'],
                        ['icon' => 'Package', 'title' => 'কোন পণ্য কতটা আছে জানা নেই'],
                        ['icon' => 'BarChart3', 'title' => 'আসলে লাভ হচ্ছে নাকি ক্ষতি বোঝা দায়'],
                    ],
                ],
            ],
            'features' => [
                'title' => 'Features Section',
                'sort_order' => 4,
                'content' => [
                    'tag' => 'ফিচারসমূহ',
                    'title' => 'ব্যবসা পরিচালনার সব সমাধান একসাথে',
                    'lead' => 'প্রতিদিনের কাজ দ্রুত ও নির্ভুল করতে প্রয়োজনীয় সব ফিচার।',
                    'items' => [
                        ['icon' => 'Receipt', 'iconColor' => 'navy', 'title' => 'দ্রুত POS বিলিং', 'description' => 'বারকোড স্ক্যান করে কয়েক সেকেন্ডেই রসিদ প্রিন্ট বা শেয়ার করুন।'],
                        ['icon' => 'FileText', 'iconColor' => 'green', 'title' => 'ডিজিটাল বাকির খাতা', 'description' => 'কাস্টমার ও সাপ্লায়ারের বাকি হিসাব রাখুন এবং অটো SMS রিমাইন্ডার পাঠান।'],
                        ['icon' => 'Package', 'iconColor' => 'gold', 'title' => 'স্মার্ট স্টক ম্যানেজমেন্ট', 'description' => 'পণ্য শেষ হওয়ার আগেই লো-স্টক অ্যালার্ট পান।'],
                    ],
                ],
            ],
            'offline' => [
                'title' => 'Offline Section',
                'sort_order' => 5,
                'content' => [
                    'tag' => 'অফলাইন সুবিধা',
                    'title' => 'ইন্টারনেট না থাকলেও ব্যবসা থামবে না',
                    'lead' => 'নেটওয়ার্ক দুর্বল থাকলেও নিশ্চিন্তে বিক্রি ও হিসাব চালিয়ে যান।',
                    'image' => '/assets/c3.png',
                    'imageAlt' => 'দোকানের কাউন্টারে ল্যাপটপে ক্যাশবইয়ের ড্যাশবোর্ড',
                    'points' => [
                        ['icon' => 'WifiOff', 'text' => 'সম্পূর্ণ অফলাইনে বিলিং ও হিসাব'],
                        ['icon' => 'RefreshCw', 'text' => 'নেট পেলেই অটোমেটিক ক্লাউড সিঙ্ক'],
                        ['icon' => 'ShieldCheck', 'text' => 'ডাটা হারানোর কোনো ভয় নেই'],
                    ],
                ],
            ],
            'personal' => [
                'title' => 'Personal Account Section',
                'sort_order' => 6,
                'content' => [
                    'tag' => 'ব্যক্তিগত হিসাব',
                    'title' => 'নিজের আর্থিক জীবনকে আরও বেশি নিয়ন্ত্রণে রাখুন',
                    'subtitle' => 'প্রতিমাসে আপনি কোথায় কত টাকা খরচ করছেন, তা জেনে নিন। সঞ্চয় বাড়ানোর জন্য ও অপ্রয়োজনীয় খরচ কমানোর জন্য এই সহজ ধাপগুলো অনুসরণ করুন।',
                    'bullets' => "দৈনিক আয়-ব্যয়ের সহজ এন্ট্রি\nসঞ্চয় লক্ষ্যমাত্রা নির্ধারণ\nক্যাটাগরি অনুযায়ী খরচের চার্ট\nমাসিক বাজেট ট্র্যাকিং",
                    'ctaText' => 'পার্সোনাল ফিচার দেখুন',
                    'ctaUrl' => '/personal',
                    'demoBtnText' => 'কীভাবে কাজ করে দেখুন',
                    'demoVideoUrl' => '',
                    'image' => '/assets/c4.png',
                    'imageAlt' => 'ল্যাপটপে ক্যাশবইয়ের হিসাবের ড্যাশবোর্ড',
                ],
            ],
            'control' => [
                'title' => 'Accounts / Control Section',
                'sort_order' => 7,
                'content' => [
                    'tag' => 'পূর্ণ নিয়ন্ত্রণ',
                    'title' => 'ব্যক্তিগত ও ব্যবসার হিসাব আলাদা রাখুন',
                    'lead' => 'একই অ্যাপে পার্সোনাল ও বিজনেস অ্যাকাউন্ট আলাদা করে পরিচালনা করুন।',
                    'mobileTitle' => 'মোবাইল অ্যাপ',
                    'mobileText' => ' — দোকানে দাঁড়িয়ে দ্রুত এন্ট্রি, বাকি দেখা ও রসিদ পাঠানো।',
                    'webTitle' => 'ওয়েব ভার্সন',
                    'webText' => ' — কম্পিউটারের বড় স্ক্রিনে বিস্তারিত রিপোর্ট ও স্টক ম্যানেজমেন্ট।',
                    'highlight' => 'মালিকের অনুপস্থিতিতেও ব্যবসার প্রতিটি লেনদেন থাকবে আপনার হাতের মুঠোয়।',
                ],
            ],
            'ways' => [
                'title' => 'Ways to Start Section',
                'sort_order' => 8,
                'content' => [
                    'tag' => 'শুরু করার উপায়',
                    'title' => 'নিজেই শুরু করুন অথবা আমাদের টিমের সাহায্য নিন',
                    'lead' => 'মাত্র ২ মিনিটে আপনার ব্যবসার ডিজিটাল যাত্রা শুরু করতে পারেন।',
                    'selfTitle' => 'নিজেই শুরু করুন',
                    'selfSteps' => [
                        'Google Play থেকে ক্যাশবই অ্যাপ ডাউনলোড করুন',
                        'মোবাইল নম্বর দিয়ে ফ্রি অ্যাকাউন্ট খুলুন',
                        'পণ্য যোগ করে বিক্রি শুরু করুন',
                    ],
                    'selfBtnText' => 'ফ্রি শুরু করুন',
                    'selfBtnUrl' => 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
                    'teamTitle' => 'আমাদের টিমের সাথে শুরু করুন',
                    'teamSteps' => [
                        'ফ্রি ডেমো ও কনসালটেশনের জন্য বুকিং দিন',
                        'আমাদের টিম আপনার দোকান সেটআপ করে দেবে',
                        'স্টাফ ট্রেনিং ও সার্বক্ষণিক সাপোর্ট পান',
                    ],
                    'teamBtnText' => 'ফ্রি ডেমো বুক করুন',
                    'teamBtnUrl' => '/contact',
                ],
            ],
            'setup' => [
                'title' => 'Setup Band Section',
                'sort_order' => 9,
                'content' => [
                    'tag' => 'সহজ সেটআপ',
                    'title' => 'পুরনো খাতার হিসাব নিয়ে চিন্তিত?',
                    'text' => 'আমাদের সাপোর্ট টিম আপনার বর্তমান স্টক ও কাস্টমারের তালিকা অ্যাপে তুলে দিতে সাহায্য করবে।',
                    'highlight' => 'প্রথম ৩০ দিন সম্পূর্ণ ফ্রি অনবোর্ডিং সাপোর্ট!',
                    'items' => [
                        'এক্সেল থেকে ডাটা ইমপোর্ট',
                        'প্রিন্টার ও বারকোড সেটআপ',
                        'স্টাফ অ্যাকাউন্ট তৈরি',
                    ],
                    'btnText' => 'ফ্রি ডেমো বুক করুন',
                    'btnUrl' => '/contact',
                ],
            ],
            'audience' => [
                'title' => 'Audience Section',
                'sort_order' => 10,
                'content' => [
                    'tag' => 'কাদের জন্য ক্যাশবই?',
                    'title' => 'সব ধরনের ছোট ও মাঝারি ব্যবসার জন্য উপযোগী',
                    'lead' => 'আপনার ব্যবসা যেটাই হোক, ক্যাশবই মানিয়ে নেবে সহজেই।',
                    'items' => [
                        'মুদি ও জেনারেল স্টোর',
                        'ফার্মেসি ও মেডিকেল স্টোর',
                        'মোবাইল ও ইলেকট্রনিক্স',
                        'কাপড় ও ফ্যাশন হাউস',
                        'হার্ডওয়্যার ও স্যানিটারি',
                        'পাইকারি ও ডিস্ট্রিবিউটর',
                    ],
                ],
            ],
            'know' => [
                'title' => 'Know Your Business Section',
                'sort_order' => 11,
                'content' => [
                    'tag' => 'ব্যবসাকে জানুন',
                    'title' => 'সঠিক তথ্যে নিন সঠিক সিদ্ধান্ত',
                    'benefits' => ['আয়-ব্যয়ের সম্পূর্ণ হিসাব এক জায়গায়', 'রিপোর্ট দেখে বুঝুন বর্তমান অবস্থা', 'সঠিক সিদ্ধান্ত নিন আরও দ্রুত'],
                    'intro' => 'ক্যাশবইয়ের রিপোর্ট থেকে এক নজরেই জেনে নিন:',
                    'questions' => [
                        'আজকে মোট কত টাকা বিক্রি হলো এবং লাভ কত?',
                        'কোন পণ্যটি সবচেয়ে বেশি বিক্রি হচ্ছে?',
                        'কোন কাস্টমারের কাছে কত টাকা বাকি আছে?',
                        'কোন পণ্যের স্টক প্রায় শেষের দিকে?',
                    ],
                    'highlight' => 'প্রতিদিনের রিপোর্ট পান সরাসরি আপনার মোবাইলে।',
                ],
            ],
            'why' => [
                'title' => 'Why CashBoi Section',
                'sort_order' => 12,
                'content' => [
                    'tag' => 'কেন ক্যাশবই?',
                    'title' => 'হাজারো ব্যবসায়ীর প্রথম পছন্দ ক্যাশবই',
                    'items' => [
                        ['icon' => 'Smartphone', 'title' => 'সহজ বাংলা ইন্টারফেস', 'text' => 'যেকোনো বয়সের মানুষ সহজেই ব্যবহার করতে পারবেন।'],
                        ['icon' => 'Lock', 'title' => 'ব্যাংক-গ্রেড নিরাপত্তা', 'text' => 'আপনার ব্যবসার সব তথ্য থাকে এনক্রিপ্টেড ও নিরাপদ।'],
                        ['icon' => 'Headphones', 'title' => 'ডেডিকেটেড সাপোর্ট', 'text' => 'যেকোনো সমস্যায় বাংলায় সরাসরি ফোনে ও চ্যাটে সাপোর্ট।'],
                    ],
                ],
            ],
            'trust' => [
                'title' => 'Trust Section',
                'sort_order' => 13,
                'content' => [
                    'tag' => 'নিরাপত্তা ও বিশ্বাস',
                    'title' => 'আপনার ডাটা ১০০% নিরাপদ ও আপনারই নিয়ন্ত্রণে',
                    'items' => [
                        ['icon' => 'Cloud', 'text' => 'অটোমেটিক ক্লাউড ব্যাকআপ'],
                        ['icon' => 'Shield', 'text' => 'SSL এনক্রিপ্টেড ডাটা'],
                        ['icon' => 'Users', 'text' => 'রোল-ভিত্তিক স্টাফ পারমিশন'],
                        ['icon' => 'CheckCircle2', 'text' => 'কোনো হিডেন চার্জ নেই'],
                    ],
                ],
            ],
            'testimonials' => [
                'title' => 'Testimonials Section',
                'sort_order' => 14,
                'content' => [
                    'tag' => 'গ্রাহকদের মতামত',
                    'title' => 'ব্যবসায়ীরা ক্যাশবই সম্পর্কে কী বলছেন',
                    'items' => [
                        [
                            'name' => 'রফিকুল ইসলাম',
                            'role' => 'স্বত্বাধিকারী, মায়ের দোয়া স্টোর',
                            'text' => 'আগে খাতায় বাকি লিখতে গিয়ে অনেক টাকা মার যেত। এখন ক্যাশবই দিয়ে সহজেই সব হিসাব রাখতে পারি।',
                            'rating' => 5,
                            'avatarInitials' => 'র',
                            'avatarUrl' => '',
                        ],
                        [
                            'name' => 'তানভীর আহমেদ',
                            'role' => 'ফার্মেসি ব্যবসায়ী, ঢাকা',
                            'text' => 'ইন্টারনেট না থাকলেও বিক্রি করা যায়, এটাই আমার কাছে সবচেয়ে ভালো লেগেছে।',
                            'rating' => 5,
                            'avatarInitials' => 'তা',
                            'avatarUrl' => '',
                        ],
                        [
                            'name' => 'নাজমুল হাসান',
                            'role' => 'ইলেকট্রনিক্স শপ, চট্টগ্রাম',
                            'text' => 'স্টক অ্যালার্ট আর লাভ-ক্ষতির রিপোর্ট দেখে ব্যবসা পরিচালনা করা অনেক সহজ হয়ে গেছে।',
                            'rating' => 5,
                            'avatarInitials' => 'না',
                            'avatarUrl' => '',
                        ],
                    ],
                ],
            ],
            'pricing' => [
                'title' => 'Pricing Section',
                'sort_order' => 15,
                'content' => [
                    'tag' => 'প্যাকেজ ও মূল্য',
                    'title' => 'আপনার ব্যবসার জন্য সেরা প্যাকেজটি বেছে নিন',
                    'lead' => 'ছোট দোকান থেকে শুরু করে বড় প্রতিষ্ঠান — সবার জন্য সাশ্রয়ী প্ল্যান।',
                ],
            ],
            'faq' => [
                'title' => 'FAQ Section',
                'sort_order' => 16,
                'content' => [
                    'tag' => 'সাধারণ জিজ্ঞাসা',
                    'title' => 'আপনার মনে থাকা কিছু প্রশ্নের উত্তর',
                    'moreBtnText' => 'আরও প্রশ্ন দেখুন',
                    'moreBtnUrl' => '/personal#faq',
                    'items' => [
                        ['q' => 'ক্যাশবই কি ফ্রিতে ব্যবহার করা যায়?', 'a' => 'হ্যাঁ, বেসিক ফিচারগুলো সম্পূর্ণ ফ্রিতে ব্যবহার করতে পারবেন।'],
                        ['q' => 'ইন্টারনেট ছাড়া কি অ্যাপ চলবে?', 'a' => 'হ্যাঁ, অফলাইনেও বিক্রি ও হিসাব রাখা যাবে এবং নেট পেলে অটো সিঙ্ক হবে।'],
                        ['q' => 'আমার ডাটা কি নিরাপদ থাকবে?', 'a' => 'অবশ্যই। আপনার সব ডাটা এনক্রিপ্টেড অবস্থায় ক্লাউডে সংরক্ষিত থাকে।'],
                    ],
                ],
            ],
            'cta' => [
                'title' => 'CTA Band Section',
                'sort_order' => 17,
                'content' => [
                    'eyebrow' => 'আজই শুরু করুন',
                    'title' => 'আপনার ব্যবসাকে দিন আধুনিকতার ছোঁয়া',
                    'text' => 'এখনই ক্যাশবই ডাউনলোড করুন অথবা আমাদের টিমের সাথে ফ্রি ডেমো বুক করুন।',
                    'playUrl' => 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
                    'playSmallText' => 'ডাউনলোড করুন',
                    'playLabel' => 'Google Play',
                    'secondaryBtnText' => 'ফ্রি ডেমো বুক করুন',
                    'secondaryBtnUrl' => '/contact',
                ],
            ],
            'seo' => [
                'title' => 'SEO Settings',
                'sort_order' => 18,
                'content' => [
                    'title' => 'CashBoi — ব্যবসার হিসাব, স্টক ও বাকির খাতা এক অ্যাপে',
                    'description' => 'ক্যাশবই দিয়ে সহজেই দোকানের বিক্রি, বাকি, স্টক এবং আয়-ব্যয়ের হিসাব রাখুন। অফলাইনেও চলে।',
                    'keywords' => ['cashboi', 'pos app bangladesh', 'bakir khata', 'business accounting app'],
                ],
            ],
        ];
    }

    /**
     * Ensure all default sections exist in the database.
     */
    public static function ensureDefaults(): void
    {
        $existingKeys = static::pluck('section_key')->toArray();
        foreach (static::defaultSections() as $key => $def) {
            if (! in_array($key, $existingKeys, true)) {
                static::create([
                    'section_key' => $key,
                    'title' => $def['title'],
                    'content' => $def['content'],
                    'is_active' => true,
                    'sort_order' => $def['sort_order'],
                ]);
            }
        }
    }
}
