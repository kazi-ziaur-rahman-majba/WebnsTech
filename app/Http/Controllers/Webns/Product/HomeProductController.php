<?php

namespace App\Http\Controllers\Webns\Product;

use App\Http\Controllers\Controller;
use App\Models\Admin\Software\Software;

class HomeProductController extends Controller
{
    public function index()
    {
        return view('webns.pages.all_product.index', [
            'software' => Software::where('status', 'active')->get([
                'short_name', 'name', 'software_slug', 'image', 'logo', 'short_description',
                'feature_one', 'feature_two', 'feature_three',
            ]),
        ]);
    }

    public function softwareSingle($software_slug)
    {
        $software = Software::where('software_slug', $software_slug)->first();
        if (! $software) {
            abort(404);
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
        $software = Software::where('software_slug', $software_slug)
            ->where('status', 'active')
            ->firstOrFail();

        $landing = \App\Models\Admin\Software\ProductLandingPage::with('pageSlug')->where('software_id', $software->id)->first();
        abort_if($landing && ! $landing->is_active, 404);
        $productName = $software->short_name ?? 'Steps ERP';
        $sections = $landing
            ? $landing->resolvedSections($productName)
            : \App\Models\Admin\Software\ProductLandingPage::defaultSections($productName);

        return view('webns.pages.product_landing.index', [
            'software' => $software,
            'parentPage' => $landing?->pageSlug,
            'sections' => $sections,
        ]);
    }
}
