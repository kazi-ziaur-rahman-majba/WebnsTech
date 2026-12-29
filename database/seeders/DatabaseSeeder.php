<?php

namespace Database\Seeders;

use App\Models\Admin\PageSlug;
use App\Models\CashboiHomeSection;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SoftwareCardSeeder::class);
        $this->call(ProductShowcaseSeeder::class);
        $this->call(IndustryPageSeeder::class);
        PageSlug::syncDefaults();
        CashboiHomeSection::ensureDefaults();
        PageSlug::clearCache();
    }
}
