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

class HomeController extends Controller
{
    public function index(){
        $homeSections = \App\Models\Admin\Home\HomeSection::where('status', 'active')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        return view('webns.pages.home.index', [
            'software' => Software::all(),
            'homeSections' => $homeSections,
        ]);
    }

    public function contact(){
        return view('webns.pages.contact.contact', [
            'blogs' => Blog::all(),
        ]);
    }

    public function about(){
        $about_details = AboutDetail::all();
        $team_members = TeamMember::where('status', 'active')->orderBy('sort_order')->get();
        return view('webns.pages.about.index', [
            'about_details' => $about_details,
            'team_members' => $team_members,
        ]);
    }
    public function aboutSingleTeam(){
        return view('webns.pages.about.team-detail');
    }

    public function pressRelease(){
        return view('webns.pages.press_release.index');
    }
    public function pressReleaseSingle(){
        return view('webns.pages.press_release.detail');
    }
    public function demoRequest(){
        return view('webns.pages.demo-request.demo_request');
    }

    public function support(){
        return view('webns.pages.support.index');
    }

    public function terms(){
        return view('webns.pages.terms_policy_and_others.terms');
    }

    public function privacy(){
        return view('webns.pages.terms_policy_and_others.privacy-policy');
    }
    public function cookies(){
        return view('webns.pages.terms_policy_and_others.cookies');
    }
    public function sitemap(){
        return view('webns.pages.sitemap.sitemap');
    }

    public function error()
    {
        try {
            return view('admin.error.error');
        }catch (DecryptException $e) {
            return abort(404);
        }
    }

}
