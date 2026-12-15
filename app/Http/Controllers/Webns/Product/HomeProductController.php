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
}
