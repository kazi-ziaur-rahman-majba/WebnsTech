<?php

namespace App\Http\Controllers\Admin\Career;

use App\Http\Controllers\Controller;
use App\Models\Admin\Career\CareerDepartment;
use App\Models\Admin\Career\CareerDesignation;
use App\Models\Admin\Career\CareerJobApplication;
use App\Models\Admin\Career\CareerJobPost;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class CareerJobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['career_all']['job_application_all']['job_application_manage']) && $permissionData['career_all']['job_application_all']['job_application_manage'] == 'job_application_manage') {
                $departmentId = $request->query('department_id');

                $career_job_applications = CareerJobApplication::with(['career_job_post.career_department'])
                    ->when($departmentId, function ($query) use ($departmentId) {
                        $query->whereHas('career_job_post', function ($q) use ($departmentId) {
                            $q->where('career_department_id', $departmentId);
                        });
                    })
                    ->latest()
                    ->get();

                $career_job_post = CareerJobPost::all();
                $career_designation = CareerDesignation::all();
                $career_departments = CareerDepartment::orderBy('name')->get();

                return view('admin.career.job-application.manage', [
                    'career_job_posts' => $career_job_post,
                    'career_designations' => $career_designation,
                    'career_departments' => $career_departments,
                    'selected_department' => $departmentId,
                    'career_job_applications' => $career_job_applications,
                ]);
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($slug_job_title)
    {
        return view('webns.pages.career.application', [
            'career_job_post' => CareerJobPost::open()
                ->where('slug_job_title', $slug_job_title)->firstOrFail(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['full_name' => $request->input('full_name') ?? $request->input('name')]);
        $fields = $request->validate([
            'career_job_post_id' => ['required', 'integer'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'number' => ['required', 'string', 'max:32'],
            'expected_salary' => ['required', 'string', 'max:255'],
            'cover_letter' => ['nullable', 'string', 'max:3000'],
            'resume' => ['required_without:cv', 'file', 'mimes:pdf', 'max:10240'],
            'cv' => ['required_without:resume', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $job = CareerJobPost::open()->find($fields['career_job_post_id']);
        if (! $job) {
            throw ValidationException::withMessages([
                'career_job_post_id' => 'This job is no longer accepting applications.',
            ]);
        }
        $file = $fields['resume'] ?? $fields['cv'];
        unset($fields['cv']);
        $fields['prefix_id'] = $job->prefix_id;
        $fields['cover_letter'] ??= '';
        $fields['resume'] = $file->store('applications', 'resumes');

        try {
            CareerJobApplication::create($fields);
        } catch (Throwable $exception) {
            Storage::disk('resumes')->delete($fields['resume']);
            if ($exception instanceof \Illuminate\Database\UniqueConstraintViolationException) {
                return back()->withInput()->withErrors(['email' => 'You have already applied with this email or phone number.']);
            }
            throw $exception;
        }

        return back()->with('message', 'Job application submitted successfully.');
    }

    public function resume(Request $request, CareerJobApplication $application)
    {
        $permissions = json_decode($request->user()->permission ?? '{}', true);
        $access = data_get($permissions, 'career_all.job_application_all', []);
        abort_unless(data_get($access, 'job_application_manage') === 'job_application_manage'
            || data_get($access, 'job_application_detail') === 'job_application_detail', 403);

        $path = $application->resume;
        abort_unless($path, 404);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];
        $name = 'resume-'.$application->id.'.pdf';
        if (str_starts_with($path, 'admin/pdf/career/')) {
            $legacy = CareerJobApplication::legacyResume($path);
            abort_unless($legacy, 404);

            return response()->download($legacy, $name, $headers);
        }

        $disk = Storage::disk('resumes');
        abort_unless($disk->exists($path), 404);

        return $request->boolean('download')
            ? $disk->download($path, $name, $headers)
            : $disk->response($path, $name, $headers);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['career_all']['job_application_all']['job_application_detail']) && $permissionData['career_all']['job_application_all']['job_application_detail'] == 'job_application_detail') {
                $decryptID = Crypt::decryptString($id);

                return view('admin.career.job-application.detail', [
                    'career_job_application' => CareerJobApplication::find($decryptID),
                ]);
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            CareerJobApplication::findOrFail($id)->delete();

            return redirect('/admin/career/job/application')->with('message', 'Career Job Application delete successfully');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changeStatusJobApplicationChecked($id)
    {
        try {
            $checked = CareerJobApplication::select('checked')->where('id', $id)->first();
            if ($checked->checked == 'on') {
                $checked = 'off';
            } elseif ($checked->checked == 'off') {
                $checked = 'on';
            }
            CareerJobApplication::where('id', $id)->update(['checked' => $checked]);

            return back()->with('message', 'Selected job application checked status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changeStatusJobApplicationShortlisted($id)
    {
        try {
            $shortlisted = CareerJobApplication::select('shortlisted')->where('id', $id)->first();
            if ($shortlisted->shortlisted == 'on') {
                $shortlisted = 'off';
            } elseif ($shortlisted->shortlisted == 'off') {
                $shortlisted = 'on';
            }
            CareerJobApplication::where('id', $id)->update(['shortlisted' => $shortlisted]);

            return back()->with('message', 'Selected job application shortlisted status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changeStatusJobApplicationInterviewCall($id)
    {
        try {
            $interview_call = CareerJobApplication::select('interview_call')->where('id', $id)->first();
            if ($interview_call->interview_call == 'on') {
                $interview_call = 'off';
            } elseif ($interview_call->interview_call == 'off') {
                $interview_call = 'on';
            }
            CareerJobApplication::where('id', $id)->update(['interview_call' => $interview_call]);

            return back()->with('message', 'Selected job application interview call status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changeStatusJobApplicationRejected($id)
    {
        try {
            $rejected = CareerJobApplication::select('rejected')->where('id', $id)->first();
            if ($rejected->rejected == 'on') {
                $rejected = 'off';
            } elseif ($rejected->rejected == 'off') {
                $rejected = 'on';
            }
            CareerJobApplication::where('id', $id)->update(['rejected' => $rejected]);

            return back()->with('message', 'Selected job application rejected status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changeStatusJobApplicationHired($id)
    {
        try {
            $hired = CareerJobApplication::select('hired')->where('id', $id)->first();
            if ($hired->hired == 'on') {
                $hired = 'off';
            } elseif ($hired->hired == 'off') {
                $hired = 'on';
            }
            CareerJobApplication::where('id', $id)->update(['hired' => $hired]);

            return back()->with('message', 'Selected job application hired status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
