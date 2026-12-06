<?php

namespace App\Http\Controllers\Admin\PopUp;

use App\Http\Controllers\Controller;
use App\Models\Admin\Pop\PopCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class PopUpCategoryController extends Controller
{
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_manage']) && $permissionData['popups_all']['campaign']['campaign_manage'] == 'campaign_manage'){
                return view('admin.pop.category.manage',[
                    'pop_categories' => PopCategory::all(),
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
            if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_create']) && $permissionData['popups_all']['campaign']['campaign_create'] == 'campaign_create'){
                return view('admin.pop.category.index');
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
            PopCategory::createPopCategory($request);
            return redirect('/admin/pop-up-category')->with('message','Popup campaign save successfully.');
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
            if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_detail']) && $permissionData['popups_all']['campaign']['campaign_detail'] == 'campaign_detail'){
                $decryptID = Crypt::decryptString($id);
                $pop_category = PopCategory::find($decryptID);

                if ($pop_category) {
                    return view('admin.pop.category.detail', [
                        'pop_category' => $pop_category,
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
            if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_edit']) && $permissionData['popups_all']['campaign']['campaign_edit'] == 'campaign_edit'){
                $decryptID = Crypt::decryptString($id);
                $pop_category = PopCategory::find($decryptID);

                if ($pop_category) {
                    return view('admin.pop.category.edit', [
                        'pop_category' => $pop_category,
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
            PopCategory::updatePopCategory($request, $decryptID);
            return redirect('/admin/pop-up-category')->with('message','Popup campaign update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changePopCategoryStatus($id)
    {
        try {
            $pop_category = PopCategory::select('status')->where('id',$id)->first();
            if($pop_category->status == 'active')
            {
                $status = 'inActive';
            }
            elseif($pop_category->status == 'inActive')
            {
                $status = 'active';
            }
            PopCategory::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected Popup campaign status changed successfully.');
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
            PopCategory::deletePopCategory($id);
            return back()->with('message','Popup campaign delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
