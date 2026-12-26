<?php

namespace App\Http\Controllers\Admin\Software;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSeo;
use App\Models\Admin\Software\Software;
use App\Models\Admin\Software\SoftwareCard;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoftwareController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_manage']) && $permissionData['software_all']['softwares']['software_manage'] == 'software_manage') {
                return view('admin.software.manage', [
                    'software' => Software::all(),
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
    public function create()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_create']) && $permissionData['software_all']['softwares']['software_create'] == 'software_create') {
                return view('admin.software.index');
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate(PageSeo::FIELD_RULES + SoftwareCard::rules($request));
            $software = Software::createSoftware($request);
            PageSeo::saveFor(PageSeo::softwareKey($software->software_slug), $software->name, $request->meta_title, $request->meta_description);

            return back()->with('message', 'Software saved successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $software_slug)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_detail']) && $permissionData['software_all']['softwares']['software_detail'] == 'software_detail') {
                $software = Software::where('software_slug', $software_slug)->first();

                if ($software) {
                    return view('admin.software.detail', [
                        'software' => $software,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $software_slug)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_edit']) && $permissionData['software_all']['softwares']['software_edit'] == 'software_edit') {
                $software = Software::where('software_slug', $software_slug)->first();

                if ($software) {
                    return view('admin.software.edit', [
                        'software' => $software,
                        'seo' => PageSeo::forKey(PageSeo::softwareKey($software->software_slug)),
                    ]);
                } else {
                    return view('admin.error.error');
                }
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $current = Software::findOrFail($id, ['id', 'software_slug', 'home_card']);
            $request->validate(PageSeo::FIELD_RULES + SoftwareCard::rules($request, $current));
            $oldSlug = $current->software_slug;
            $software = Software::updateSoftware($request, $id);
            // The slug follows the name, so keep the SEO entry on the page's current URL.
            PageSeo::rekey(PageSeo::softwareKey($oldSlug), PageSeo::softwareKey($software->software_slug));
            PageSeo::saveFor(PageSeo::softwareKey($software->software_slug), $software->name, $request->meta_title, $request->meta_description);

            return redirect('/admin/software')->with('message', 'Software updated successfully.');

        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeSoftwareStatus($id)
    {
        try {
            $software = Software::select('status')->where('id', $id)->first();
            if ($software->status == 'active') {
                $status = 'inActive';
            } elseif ($software->status == 'inActive') {
                $status = 'active';
            }
            Software::where('id', $id)->update(['status' => $status]);

            return back()->with('message', 'Selected software status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changePopularSoftwareStatus($id)
    {
        try {
            $popular_software = Software::select('popular_status')->where('id', $id)->first();
            if ($popular_software->popular_status == 'active') {
                $popular_status = 'inActive';
            } elseif ($popular_software->popular_status == 'inActive') {
                $popular_status = 'active';
            }
            Software::where('id', $id)->update(['popular_status' => $popular_status]);

            return back()->with('message', 'Selected popular software status changed successfully.');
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
            $software = Software::findOrFail($id);
            PageSeo::where('route_name', PageSeo::softwareKey($software->software_slug))->delete();
            Software::deleteSoftware($id);

            return redirect('/admin/software')->with('message', 'Software deleted successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
