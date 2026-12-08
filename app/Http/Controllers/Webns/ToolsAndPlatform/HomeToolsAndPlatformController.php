<?php

namespace App\Http\Controllers\Webns\ToolsAndPlatform;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeToolsAndPlatformController extends Controller
{
    public function index()
    {
        try {
            return Inertia::render('Tools/Index');
        }catch (DecryptException $e){
            return view('admin.error.error');
        }
    }
    public function toolsSingle()
    {
        try {
            return Inertia::render('Tools/Detail');
        }catch (DecryptException $e){
            return view('admin.error.error');
        }
    }
}
