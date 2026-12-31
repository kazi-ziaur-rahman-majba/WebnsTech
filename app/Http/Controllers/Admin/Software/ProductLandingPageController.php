<?php

namespace App\Http\Controllers\Admin\Software;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSlug;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\ProductShowcase;
use App\Models\Admin\Software\Software;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductLandingPageController extends Controller
{
    public function index()
    {
        $softwares = Software::originals()->where('status', 'active')->orderBy('id')->get(['id', 'short_name', 'software_slug']);
        $landings = ProductLandingPage::with('pageSlug')->get()->keyBy('software_id');

        return view('admin.product_landing.index', compact('softwares', 'landings'));
    }

    public function edit($softwareId)
    {
        $software = Software::findOrFail($softwareId, ['id', 'short_name', 'software_slug']);
        $landing = ProductLandingPage::where('software_id', $software->id)->first();
        $pageSlugs = PageSlug::orderBy('id')->get();
        $sections = $landing
            ? $landing->resolvedSections($software->short_name)
            : ProductLandingPage::defaultSections($software->short_name);
        $sectionLabels = $landing?->isShowcase()
            ? array_intersect_key(ProductShowcase::LABELS, $sections)
            : ProductLandingPage::sectionLabels();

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
        $software = Software::findOrFail($softwareId, ['id', 'short_name', 'software_slug']);

        $uploadedBanner = $request->file('hero_banner_image');
        if ($uploadedBanner && ! $uploadedBanner->isValid()) {
            $errorCode = $uploadedBanner->getError();
            $message = match ($errorCode) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The hero banner image exceeds the server upload limit ('.ini_get('upload_max_filesize').'). Please resize/compress it or increase upload_max_filesize in PHP settings.',
                UPLOAD_ERR_PARTIAL => 'The hero banner image was only partially uploaded. Please try again.',
                UPLOAD_ERR_NO_TMP_DIR => 'Server error: missing temporary upload directory (upload_tmp_dir).',
                UPLOAD_ERR_CANT_WRITE => 'Server error: failed to write uploaded image to disk.',
                UPLOAD_ERR_EXTENSION => 'Server error: a PHP extension stopped the file upload.',
                default => $uploadedBanner->getErrorMessage(),
            };

            return back()->withInput()->withErrors(['hero_banner_image' => $message]);
        }

        $request->validate([
            'page_slug_id' => 'nullable|exists:page_slugs,id',
            'hero_banner_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sections' => 'required|array',
            'sections.*' => 'array',
        ]);

        $existingLanding = ProductLandingPage::where('software_id', $software->id)->first();
        if ($existingLanding?->isShowcase()) {
            ProductShowcase::update($existingLanding, $request);

            return redirect()->route('admin.product-landing.edit', $software->id)
                ->with('success', "{$software->short_name} landing page updated successfully.");
        }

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

        $oldBanner = $existingLanding?->sections['hero']['banner_image'] ?? null;
        $banner = $request->boolean('remove_hero_banner_image') ? null : $oldBanner;
        $file = $request->file('hero_banner_image');
        $savedFiles = [];
        if ($file) {
            $relativeDir = 'company/images/product_landing';
            $publicDir = public_path($relativeDir);
            if (! is_dir($publicDir) && ! mkdir($publicDir, 0755, true) && ! is_dir($publicDir)) {
                return back()->withInput()->withErrors(['hero_banner_image' => 'Could not create the banner directory.']);
            }

            $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'png');
            $filename = $software->id.'_'.time().'_'.uniqid().'.'.$extension;
            $file->move($publicDir, $filename);
            $publicFile = $publicDir.DIRECTORY_SEPARATOR.$filename;
            $savedFiles[] = $publicFile;

            // Keep root-level copy in sync when serving from project root (e.g. cPanel/shared hosting).
            $rootDir = base_path($relativeDir);
            if ($rootDir !== $publicDir && is_dir(base_path('company/images'))) {
                if (! is_dir($rootDir)) {
                    @mkdir($rootDir, 0755, true);
                }
                if (is_dir($rootDir)) {
                    $rootFile = $rootDir.DIRECTORY_SEPARATOR.$filename;
                    if (@copy($publicFile, $rootFile)) {
                        $savedFiles[] = $rootFile;
                    }
                }
            }

            $banner = $relativeDir.'/'.$filename;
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
            foreach ($savedFiles as $savedFile) {
                if (is_file($savedFile)) {
                    @unlink($savedFile);
                }
            }
            throw $exception;
        }

        if ($oldBanner && $oldBanner !== $banner) {
            if (str_starts_with($oldBanner, 'storage/product-banners/')) {
                Storage::disk('public')->delete(substr($oldBanner, strlen('storage/')));
            } elseif (str_starts_with($oldBanner, 'company/images/product_landing/')) {
                foreach ([public_path($oldBanner), base_path($oldBanner)] as $oldFile) {
                    if (is_file($oldFile)) {
                        @unlink($oldFile);
                    }
                }
            }
        }

        return redirect()
            ->route('admin.product-landing.edit', $software->id)
            ->with('success', "{$software->short_name} landing page updated successfully.");
    }
}
