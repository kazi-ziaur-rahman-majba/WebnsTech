<?php

namespace App\Http\Controllers\Webns;

use App\Http\Controllers\Controller;
use App\Models\Admin\About\AboutDetail;
use App\Models\Admin\Blog\Blog;
use App\Models\Admin\Gallery\Gallery;
use App\Models\Admin\Gallery\GalleryCategory;
use App\Models\Admin\Software\Software;
use App\Models\OutsideUsers\OutsideUser;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;

use App\Models\Admin\Team\TeamMember;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index(){
        $homeSections = \App\Models\Admin\Home\HomeSection::where('status', 'active')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        return Inertia::render('Home/Index', [
            'software' => Software::all(),
            'homeSections' => $homeSections,
        ]);
    }

    public function contact(){
        return Inertia::render('Contact/Index', [
            'blogs' => Blog::all(),
        ]);
    }

    public function about(){
        $about_details = AboutDetail::all();
        $team_members = TeamMember::where('status', 'active')->orderBy('sort_order')->get();
        return Inertia::render('About/Index', [
            'about_details' => $about_details,
            'team_members' => $team_members,
        ]);
    }
    public function aboutSingleTeam(){
        return Inertia::render('About/TeamDetail');
    }

    public function pressRelease(){
        return Inertia::render('PressRelease/Index');
    }
    public function pressReleaseSingle(){
        return Inertia::render('PressRelease/Detail');
    }
    public function demoRequest(){
        return Inertia::render('DemoRequest/Index');
    }

    public function support(){
        return Inertia::render('Support/Index');
    }

    public function terms(){
        return Inertia::render('Terms/Terms');
    }

    public function privacy(){
        return Inertia::render('Terms/Privacy');
    }
    public function cookies(){
        return Inertia::render('Terms/Cookies');
    }
    public function sitemap(){
        return Inertia::render('Sitemap/Index');
    }

    public function error()
    {
        try {
            return Inertia::render('Error/NotFound');
        }catch (DecryptException $e) {
            return abort(404);
        }
    }

}
