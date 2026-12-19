<?php

namespace App\Http\Controllers\Admin\Software;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSlug;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'hero_banner_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sections' => 'required|array',
            'sections.*' => 'array',
        ]);

        $defaults = ProductLandingPage::defaultSections($software->short_name);
        $inputSections = $request->input('sections', []);
        $processed = [];

        foreach ($defaults as $key => $def) {
            $secInput = $inputSections[$key] ?? [];
            $secData = $def;
            $secData['is_active'] = ! empty($secInput['is_active']);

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
        $oldBanner = $existingLanding?->sections['hero']['banner_image'] ?? null;
        $banner = $request->boolean('remove_hero_banner_image') ? null : $oldBanner;
        $file = $request->file('hero_banner_image');
        if ($file) {
            $path = $file->store('product-banners', 'public');
            if (! $path) {
                return back()->withInput()->withErrors(['hero_banner_image' => 'Could not save the banner.']);
            }
            $banner = 'storage/'.$path;
        }

        $processed['hero']['banner_image'] = $banner;

        try {
            ProductLandingPage::updateOrCreate(
                ['software_id' => $software->id],
                [
                    'page_slug_id' => $request->input('page_slug_id') ?: null,
                    'is_active' => $request->boolean('is_active'),
                    'sections' => $processed,
                ]
            );
        } catch (\Throwable $exception) {
            if ($file) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }
        if ($oldBanner !== $banner && str_starts_with($oldBanner ?? '', 'storage/product-banners/')) {
            Storage::disk('public')->delete(substr($oldBanner, strlen('storage/')));
        }

        return redirect()
            ->route('admin.product-landing.edit', $software->id)
            ->with('success', "{$software->short_name} landing page updated successfully.");
    }
}
