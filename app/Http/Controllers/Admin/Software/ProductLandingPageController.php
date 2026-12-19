<?php

namespace App\Http\Controllers\Admin\Software;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSlug;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use Illuminate\Http\Request;

class ProductLandingPageController extends Controller
{
    public function index()
    {
        $softwares = Software::where('status', 'active')->orderBy('id')->get();
        $landings = ProductLandingPage::with('pageSlug')->get()->keyBy('software_id');

        return view('admin.product_landing.index', compact('softwares', 'landings'));
    }

    public function edit($softwareId)
    {
        $software = Software::findOrFail($softwareId);
        $landing = ProductLandingPage::where('software_id', $software->id)->first();
        $pageSlugs = PageSlug::orderBy('id')->get();
        $sections = $landing
            ? $landing->resolvedSections($software->short_name)
            : ProductLandingPage::defaultSections($software->short_name);
        $sectionLabels = ProductLandingPage::sectionLabels();

        return view('admin.product_landing.edit', compact(
            'software',
            'landing',
            'pageSlugs',
            'sections',
            'sectionLabels'
        ));
    }

    public function update(Request $request, $softwareId)
    {
        $software = Software::findOrFail($softwareId);

        $request->validate([
            'page_slug_id' => 'nullable|exists:page_slugs,id',
        ]);

        $defaults = ProductLandingPage::defaultSections($software->short_name);
        $inputSections = $request->input('sections', []);
        $processed = [];

        foreach ($defaults as $key => $def) {
            $secInput = $inputSections[$key] ?? [];
            $secData = $def;
            $secData['is_active'] = !empty($secInput['is_active']);

            foreach ($def as $field => $defaultVal) {
                if ($field === 'is_active') {
                    continue;
                }
                if (is_array($defaultVal)) {
                    $items = $secInput[$field] ?? [];
                    if (is_array($items)) {
                        // Filter out completely empty rows and re-index
                        $filtered = array_filter($items, function ($row) {
                            if (is_array($row)) {
                                return count(array_filter($row, fn ($v) => trim((string) $v) !== '')) > 0;
                            }
                            return trim((string) $row) !== '';
                        });
                        $secData[$field] = array_values($filtered);
                    }
                } else {
                    if (array_key_exists($field, $secInput)) {
                        $secData[$field] = $secInput[$field];
                    }
                }
            }

            $processed[$key] = $secData;
        }

        $existingLanding = ProductLandingPage::where('software_id', $software->id)->first();
        $existingBanner = $existingLanding ? ($existingLanding->sections['hero']['banner_image'] ?? null) : null;

        if ($request->boolean('remove_hero_banner_image')) {
            $existingBanner = null;
        }

        if ($request->hasFile('hero_banner_image')) {
            $file = $request->file('hero_banner_image');
            $dir = public_path('company/images/product_landing');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = $software->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $existingBanner = 'company/images/product_landing/' . $filename;
        }

        $processed['hero']['banner_image'] = $existingBanner;

        ProductLandingPage::updateOrCreate(
            ['software_id' => $software->id],
            [
                'page_slug_id' => $request->input('page_slug_id') ?: null,
                'is_active' => $request->boolean('is_active'),
                'sections' => $processed,
            ]
        );

        return redirect()
            ->route('admin.product-landing.edit', $software->id)
            ->with('success', "{$software->short_name} landing page updated successfully.");
    }
}
