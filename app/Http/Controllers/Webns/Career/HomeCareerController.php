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
        $openings = CareerJobPost::where('status', 'Publish')
            ->where('deadline', '>=', now('Asia/Dhaka')->toDateString());
        $departments = CareerDepartment::whereIn('id', (clone $openings)->select('career_department_id'))
            ->orderBy('name')->get();
        $selected = $departments->first(fn ($department) => $department->slug === request('department'));
        $jobs = $openings->when($selected, fn ($query) => $query->where('career_department_id', $selected->id))
            ->with('career_department')->latest()->paginate(10)
            ->appends(['department' => $selected?->slug])->fragment('jobs');

        return view('webns.pages.career.index', compact('departments', 'selected', 'jobs'));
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
