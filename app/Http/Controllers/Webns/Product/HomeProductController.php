<?php

namespace App\Http\Controllers\Webns\Product;

use App\Http\Controllers\Controller;
use App\Models\Admin\Software\Software;
use Illuminate\Http\Request;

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
        if (!$software) {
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

        $allSoftwares = Software::where('status', 'active')->get();
        $landing = \App\Models\Admin\Software\ProductLandingPage::where('software_id', $software->id)->first();
        $productName = $software->short_name ?? 'Steps ERP';
        $sections = $landing
            ? $landing->resolvedSections($productName)
            : \App\Models\Admin\Software\ProductLandingPage::defaultSections($productName);

        return view('webns.pages.product_landing.index', [
            'software' => $software,
            'allSoftwares' => $allSoftwares,
            'sections' => $sections,
        ]);
    }
}
