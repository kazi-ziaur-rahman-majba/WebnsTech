<?php

namespace App\Http\Controllers\Webns\Product;

use App\Http\Controllers\Controller;
use App\Models\Admin\Software\Software;

class HomeProductController extends Controller
{
    public function index()
    {
        return view('webns.pages.all_product.index', [
            'software' => Software::all(),
        ]);
    }

    public function softwareSingle($software_slug)
    {
        $software = Software::where('software_slug', $software_slug)->first();
        if (! $software) {
            abort(404);
        }

        return view('webns.pages.all_product.detail', [
            'software' => $software,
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
