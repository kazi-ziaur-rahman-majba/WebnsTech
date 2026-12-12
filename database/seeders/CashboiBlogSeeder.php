<?php

namespace Database\Seeders;

use App\Models\CashboiBlog;
use App\Models\CashboiBlogCategory;
use Illuminate\Database\Seeder;

class CashboiBlogSeeder extends Seeder
{
    public function run(): void
    {
        if (CashboiBlog::count() > 0) {
            return;
        }

        $c1 = CashboiBlogCategory::firstOrCreate(
            ['slug' => 'business-tips'],
            ['name' => 'ব্যবসা টিপস', 'status' => 'active']
        );

        $c2 = CashboiBlogCategory::firstOrCreate(
            ['slug' => 'baki-management'],
            ['name' => 'বাকি ব্যবস্থাপনা', 'status' => 'active']
        );

        CashboiBlog::create([
            'category_id' => $c1->id,
            'title' => 'ছোট ব্যবসার হিসাব রাখার ৫টি সহজ উপায়',
            'slug' => 'choto-byabsar-hisab-rakhar-5ti-sohoj-upay',
            'author' => 'CashBoi Team',
            'short_description' => 'ছোট ব্যবসার জন্য নিয়মিত হিসাব রাখা খুবই জরুরি। প্রতিদিনের বিক্রি, খরচ ও বাকির হিসাব আলাদা করে লিখে রাখলে মাস শেষে লাভ-ক্ষতি বোঝা সহজ হয়।',
            'description' => '<p>ছোট ব্যবসার জন্য নিয়মিত হিসাব রাখা খুবই জরুরি। প্রতিদিনের বিক্রি, খরচ ও বাকির হিসাব আলাদা করে লিখে রাখলে মাস শেষে লাভ-ক্ষতি বোঝা সহজ হয়।</p><p>ক্যাশবই অ্যাপ ব্যবহার করে আপনি ইন্টারনেট ছাড়াই এই হিসাবগুলো রাখতে পারবেন এবং যেকোনো সময় রিপোর্ট দেখতে পারবেন।</p>',
            'reading_minutes' => 4,
            'status' => 'Publish',
            'published_at' => '2026-01-01 10:00:00',
        ]);

        CashboiBlog::create([
            'category_id' => $c2->id,
            'title' => 'বাকি টাকা তোলার ক্ষেত্রে কাস্টমারকে কীভাবে মনে করিয়ে দেবেন',
            'slug' => 'baki-taka-tolar-khetre-customerke-kivabe-mone-koriye-deben',
            'author' => 'CashBoi Team',
            'short_description' => 'বাকি টাকা তোলার সময় সম্পর্ক নষ্ট না করে ভদ্রভাবে মনে করিয়ে দেওয়া গুরুত্বপূর্ণ। ক্যাশবই অ্যাপের SMS রিমাইন্ডার ফিচার ব্যবহার করে আপনি স্বয়ংক্রিয়ভাবে কাস্টমারকে জানাতে পারেন।',
            'description' => '<p>বাকি টাকা তোলার সময় সম্পর্ক নষ্ট না করে ভদ্রভাবে মনে করিয়ে দেওয়া গুরুত্বপূর্ণ। ক্যাশবই অ্যাপের SMS রিমাইন্ডার ফিচার ব্যবহার করে আপনি স্বয়ংক্রিয়ভাবে কাস্টমারকে জানাতে পারেন।</p>',
            'reading_minutes' => 3,
            'status' => 'Publish',
            'published_at' => '2026-01-15 10:00:00',
        ]);
    }
}
