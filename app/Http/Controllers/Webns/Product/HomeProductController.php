<?php

namespace App\Http\Controllers\Webns\Product;

use App\Http\Controllers\Controller;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;

class HomeProductController extends Controller
{
    public function index()
    {
        $software = \Illuminate\Support\Facades\Cache::remember(
            \App\Providers\AppServiceProvider::CATALOG_SOFTWARE_CACHE_KEY,
            600,
            fn () => Software::published()->orderBy('id')->select([
                'short_name', 'name', 'software_slug', 'image', 'logo', 'short_description',
                'feature_one', 'feature_two', 'feature_three',
            ])->withDetailLinks()->get()
        );

        return view('webns.pages.all_product.index', [
            'software' => $software,
        ]);
    }

    public function softwareSingle($software_slug)
    {
        $software = Software::published()->where('software_slug', $software_slug)->firstOrFail();

        if (blank($software->description) && $software->showcase()->exists()) {
            return redirect()->route('home.product.landing', $software_slug);
        }

        // Older editor content links to the retired /software/detail/ paths.
        $description = preg_replace_callback(
            '~(\bhref\s*=\s*["\x27])https?://(?:www\.)?webnstech\.net/(?:software/detail/([a-z0-9-]+)/?)?(?=["\x27?#])~i',
            static fn ($link) => $link[1].(isset($link[2])
                ? route('home.software.single', $link[2], false)
                : route('home', [], false)),
            $software->description ?? ''
        );

        return view('webns.pages.all_product.detail', [
            'software' => $software,
            'description' => $description,
        ]);
    }

    public function productLanding($software_slug)
    {
        $software = Software::published()->where('software_slug', $software_slug)
            ->firstOrFail(['id', 'short_name', 'short_description', 'software_slug']);

        $landing = ProductLandingPage::with('pageSlug')->where('software_id', $software->id)->first();
        $productName = $software->short_name ?? 'Steps ERP';
        $sections = $landing
            ? $landing->resolvedSections($productName)
            : ProductLandingPage::defaultSections($productName);

        return view('webns.pages.product_landing.index', [
            'software' => $software,
            'isShowcase' => $landing?->isShowcase() ?? false,
            'parentPage' => $landing?->pageSlug,
            'sections' => $sections,
        ]);
    }
}
