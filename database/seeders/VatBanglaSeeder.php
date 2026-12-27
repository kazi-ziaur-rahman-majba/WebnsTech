<?php

namespace Database\Seeders;

use App\Models\Admin\Software\Software;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VatBanglaSeeder extends Seeder
{
    public static function matches(Software $record): bool
    {
        return preg_match('/^vat[\s_-]*bangla$/i', trim($record->short_name)) === 1
            || strcasecmp($record->software_slug, 'vat-management-system-vatbangla') === 0
            || strcasecmp($record->name, 'VAT Management System (VATBangla)') === 0;
    }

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
