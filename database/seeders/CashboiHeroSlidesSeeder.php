<?php

namespace Database\Seeders;

use App\Models\CashboiHomeSection;
use Illuminate\Database\Seeder;

class CashboiHeroSlidesSeeder extends Seeder
{
    public function run(): void
    {
        CashboiHomeSection::ensureDefaults();
        $section = CashboiHomeSection::where('section_key', 'hero')->first();
        if (! $section) {
            return;
        }

        $content = $section->content ?? [];
        $content['badgeText'] = 'হিসাব হোক সহজ';
        $content['secondaryBtnText'] = 'আরও জানুন →';
        $content['notes'] = [
            '১৪ দিন সম্পূর্ণ ফ্রি',
            'কার্ড লাগবে না',
            'ইন্টারনেট ছাড়াও চলে',
        ];
        $content['stats'] = [
            ['value' => '১০০%', 'label' => 'সম্পূর্ণ বিনামূল্যে'],
            ['value' => '১৫+', 'label' => 'ফিচার'],
            ['value' => '৫০k+', 'label' => 'ডাউনলোড'],
            ['value' => '৪.৬★', 'label' => 'ব্যবহারকারী রেটিং'],
        ];
        $content['slides'] = [
            [
                'title' => 'খাতার বাকি টাকা<br /><em>এবার ঘরে আসুক</em>',
                'subtitle' => 'কে কত টাকা বাকি রেখেছে, কবে দেওয়ার কথা, বিক্রি, খরচ, স্টক এবং লাভের হিসাব থাকবে আপনার হাতের মুঠোয়।',
            ],
            [
                'title' => 'দোকান নয় —<br /><em>পুরো ব্যবসাটা হাতের মুঠোয়</em>',
                'subtitle' => 'বাকি, মালের স্টক, বিক্রির রসিদ, কর্মচারীর হিসাব, একাধিক শাখা — সব এক অ্যাপে।',
            ],
            [
                'title' => 'রাত ১১টায়<br /><em>খাতা মেলানো বন্ধ করুন</em>',
                'subtitle' => 'দিনের হিসাব দিনেই শেষ। মাস শেষে লাভ-ক্ষতি এক ক্লিকে।',
            ],
            [
                'title' => 'নেট থাকুক বা না থাকুক —<br /><em>হিসাব থেমে থাকবে না</em>',
                'subtitle' => 'ক্যাশবইয়ের পুরো অ্যাপ ইন্টারনেট ছাড়াই চলে। বিদ্যুৎ গেলেও, নেট গেলেও, দোকান চলতে থাকে।',
            ],
        ];

        $section->update(['content' => $content]);
    }
}
