<?php

namespace App\Http\Controllers\Admin\About;

use App\Http\Controllers\Controller;
use App\Models\Admin\About\AboutDetail;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class AboutDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_manage']) && $permissionData['abouts_all']['about_details_all']['about_manage'] == 'about_manage'){
                return view('admin.about.about-detail.manage',[
                    'about_details' => AboutDetail::all(),
                ]);
            }else{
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
            if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_create']) && $permissionData['abouts_all']['about_details_all']['about_create'] == 'about_create'){
                return view('admin.about.about-detail.index');
            }else{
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
            AboutDetail::createAboutDetail($request);
            return redirect('/admin/about')->with('message', 'About saved successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_detail']) && $permissionData['abouts_all']['about_details_all']['about_detail'] == 'about_detail'){
                $decryptID = Crypt::decryptString($id);
                $about_detail = AboutDetail::find($decryptID);

                if ($about_detail) {
                    return view('admin.about.about-detail.detail', [
                        'about_detail' => $about_detail,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            }else{
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_edit']) && $permissionData['abouts_all']['about_details_all']['about_edit'] == 'about_edit'){
                $decryptID = Crypt::decryptString($id);
                $about_detail = AboutDetail::find($decryptID);

                if ($about_detail) {
                    return view('admin.about.about-detail.edit', [
                        'about_detail' => $about_detail,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            }else{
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
            $decryptID = Crypt::decryptString($id);
            AboutDetail::updateAboutDetail($request, $decryptID);
            return redirect('/admin/about')->with('message','About update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeAboutDetailStatus($id)
    {
        try {
            $about_detail = AboutDetail::select('status')->where('id',$id)->first();
            if($about_detail->status == 'Publish')
            {
                $status = 'Draft';
            }
            elseif($about_detail->status == 'Draft')
            {
                $status = 'Publish';
            }
            AboutDetail::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected About status changed successfully.');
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
            AboutDetail::deleteAboutDetail($id);
            return back()->with('message','About delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
