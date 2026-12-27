<?php

namespace Database\Seeders;

use App\Models\Admin\Home\HomeSection;
use App\Models\Admin\Software\Software;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SoftwareCardSeeder extends Seeder
{
    public function run(): void
    {
        $products = json_decode(file_get_contents(__DIR__.'/software-cards.json'), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($products) {
            $heading = collect(HomeSection::defaultRows())->firstWhere('section_key', 'software_header');
            HomeSection::firstOrCreate(['section_key' => 'software_header'], $heading);

            foreach ($products as $fields) {
                self::seedCard($fields);
            }
        });
    }

    public static function seedCard(array $fields): Software
    {
        // Avoid loading multi-megabyte editor images for rows already populated.
        $product = Software::select('id', 'home_card')
            ->selectRaw('COALESCE(LENGTH(TRIM(description)), 0) = 0 AS missing_description')
            ->where('short_name', $fields['short_name'])
            ->orWhere('software_slug', $fields['software_slug'])
            ->orWhere('name', $fields['name'])
            ->orderBy('id')->first();

        if (! $product) {
            $product = (new Software)->forceFill($fields);
        }
        $product->home_card ??= $fields['home_card'];
        if (! $product->exists || $product->missing_description) {
            $path = __DIR__.'/software-descriptions/'.$fields['software_slug'].'.html.gz';
            $description = gzdecode(file_get_contents($path));
            if ($description === false) {
                throw new RuntimeException("Invalid software description in {$path}");
            }
            $product->description = $description;
        }
        if ($product->isDirty()) {
            $product->save();
        }

        return $product;
    }
}
