<?php

namespace App\Http\Controllers\Webns\Career;

use App\Http\Controllers\Controller;
use App\Models\Admin\Career\CareerDepartment;
use App\Models\Admin\Career\CareerDesignation;
use App\Models\Admin\Career\CareerJobPost;

class HomeCareerController extends Controller
{
    public function career()
    {
        $career_jop_posts = CareerJobPost::where('status', 'Publish')->with(['career_department', 'career_designation'])->latest()->paginate(10);

        return view('webns.pages.career.index', [
            'career_departments' => CareerDepartment::all(),
            'career_designations' => CareerDesignation::all(),
            'career_jop_posts' => $career_jop_posts,
        ]);
    }

    public function jobPostDetail($slug_job_title)
    {
        $career_departments = CareerDepartment::all();
        $career_designations = CareerDesignation::all();
        $career_job_post = CareerJobPost::with(['career_department', 'career_designation'])
            ->where('status', 'Publish')
            ->where('slug_job_title', $slug_job_title)
            ->firstOrFail();

        // Share
        $shareButtons = \Share::page(
            url(url()->current()),
        )
            ->facebook()
            ->whatsapp()
            ->twitter()
            ->pinterest()
            ->linkedin();

        return view('webns.pages.career.detail', [
            'career_departments' => $career_departments,
            'career_designations' => $career_designations,
            'career_job_post' => $career_job_post,
            'shareButtons' => $shareButtons,
        ]);
    }
}
