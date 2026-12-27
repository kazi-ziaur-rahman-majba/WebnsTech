<?php

namespace Database\Seeders;

use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use App\Models\Admin\Software\SoftwareCard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->install('vatbangla', VatBanglaSeeder::fields());
            $this->install('steps-etender', [
                'short_name' => 'Steps eTender',
                'software_slug' => 'steps-etender',
                'name' => 'Online Tender Management System (Steps eTender)',
                'short_description' => 'Manage quotations, sealed bids, committee opening and vendor evaluation through one online procurement portal.',
                'featured_description' => 'Online tendering with committee-controlled bid opening.',
                'more_product_description' => 'Online tendering, vendor bidding and procurement reports.',
                'feature_one' => 'Vendor portal for quotes and documents',
                'feature_two' => 'Sealed bids with a fixed closing time',
                'feature_three' => 'Committee opening and vendor evaluation',
                'logo' => 'company/images/steps-etender/wordmark.svg',
                'logo_alt' => 'Steps eTender',
                'image' => 'company/images/steps-etender/cover.jpg',
                'alt' => 'Steps eTender vendor portal',
                'home_card' => SoftwareCard::defaults('Steps eTender', 15),
            ]);
        });
    }

    private function install(string $file, array $fields): void
    {
        $software = Software::select('id')->where('short_name', $fields['short_name'])
            ->orWhere('software_slug', $fields['software_slug'])->orderBy('id')->first();
        if (! $software) {
            $software = (new Software)->forceFill($fields);
            $software->save();
        }

        $page = self::ensureLandingPage($software, $file);
        if ($page->isShowcase() && isset($page->sections['demo'])) {
            $sections = $page->sections;
            unset($sections['demo']);
            $page->update(['sections' => $sections]);
        }
    }

    public static function ensureLandingPage(Software $software, string $file): ProductLandingPage
    {
        // Keep edits, uploads, publication status and any parent page on subsequent runs.
        return ProductLandingPage::firstOrCreate(['software_id' => $software->id], [
            'is_active' => true,
            'sections' => json_decode(file_get_contents(__DIR__.'/'.$file.'.json'), true, flags: JSON_THROW_ON_ERROR),
        ]);
    }
}
