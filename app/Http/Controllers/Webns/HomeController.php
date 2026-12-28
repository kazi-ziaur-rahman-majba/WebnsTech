<?php

namespace App\Http\Controllers\Webns;

use App\Http\Controllers\Controller;
use App\Models\Admin\About\AboutDetail;
use App\Models\Admin\Blog\Blog;
use App\Models\Admin\Software\Software;
use App\Models\Admin\Team\TeamMember;

class HomeController extends Controller
{
    public function index()
    {
        $homeSections = \App\Models\Admin\Home\HomeSection::where('status', 'active')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        $software = \Illuminate\Support\Facades\Cache::remember(
            \App\Providers\AppServiceProvider::HOME_SOFTWARE_CACHE_KEY,
            600,
            fn () => Software::published()->orderBy('id')->select([
                'name', 'short_name', 'software_slug', 'logo', 'logo_alt', 'status',
                'more_product_description', 'featured_description', 'home_card',
            ])->withDetailLinks()->get()
        );

        return view('webns.pages.home.index', [
            'software' => $software,
            'homeSections' => $homeSections,
            'clients' => \App\Models\Admin\Client\Client::where('status', 'active')->orderBy('id')->get(),
        ]);
    }

    public function contact()
    {
        return view('webns.pages.contact.contact', [
            'blogs' => Blog::where('status', 'Publish')->latest()->limit(12)->get(['status', 'title', 'image', 'alt', 'slug']),
        ]);
    }

    public function about()
    {
        $about_details = AboutDetail::all();
        $team_departments = \App\Models\Admin\Team\TeamDepartment::where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $team_members = TeamMember::where('status', 'active')
            ->orderBy('sort_order')
            ->get();

        return view('webns.pages.about.index', [
            'about_details' => $about_details,
            'team_departments' => $team_departments,
            'team_members' => $team_members,
        ]);
    }

    public function aboutSingleTeam()
    {
        return view('webns.pages.about.team-detail');
    }

    public function pressRelease()
    {
        return view('webns.pages.press_release.index');
    }

    public function pressReleaseSingle()
    {
        return view('webns.pages.press_release.detail');
    }

    public function demoRequest()
    {
        return view('webns.pages.demo-request.demo_request', [
            'products' => Software::published()->orderBy('id')->pluck('short_name')
                ->concat(['Steps Diary', 'Steps iTouch'])->unique(),
        ]);
    }

    public function support()
    {
        return view('webns.pages.support.index');
    }

    public function terms()
    {
        return view('webns.pages.terms_policy_and_others.terms');
    }

    public function privacy()
    {
        return view('webns.pages.terms_policy_and_others.privacy-policy');
    }

    public function cookies()
    {
        return view('webns.pages.terms_policy_and_others.cookies');
    }

    public function sitemap()
    {
        return view('webns.pages.sitemap.sitemap');
    }

    public function error()
    {
        return response()->view('admin.error.error', [], 404);
    }
}
