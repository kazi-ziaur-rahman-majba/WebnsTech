<?php

namespace App\Http\Controllers\Webns\Product;

use App\Http\Controllers\Controller;
use App\Models\Admin\Software\Software;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Product/Index', [
            'software' => Software::all(),
        ]);
    }
    public function softwareSingle($software_slug)
    {
        $software = Software::where('software_slug', $software_slug)->first();
        return Inertia::render('Product/Detail', [
            'software' => $software,
        ]);
    }
}
