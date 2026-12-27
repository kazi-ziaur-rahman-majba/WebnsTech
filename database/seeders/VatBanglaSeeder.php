<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VatBanglaSeeder extends Seeder
{
    public static function fields(): array
    {
        return collect(json_decode(file_get_contents(__DIR__.'/software-cards.json'), true, flags: JSON_THROW_ON_ERROR))
            ->sole('short_name', 'VATBangla');
    }

    public function run(): void
    {
        DB::transaction(function () {
            $software = SoftwareCardSeeder::seedCard(self::fields());
            ProductShowcaseSeeder::ensureLandingPage($software, 'vatbangla');
            $this->command?->info("VATBangla is available in Manage Software (ID {$software->id}).");
        });
    }
}
