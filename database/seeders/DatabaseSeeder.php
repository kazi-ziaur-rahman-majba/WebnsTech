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
        PageSlug::syncDefaults();
        CashboiHomeSection::ensureDefaults();
        PageSlug::clearCache();
    }
}
