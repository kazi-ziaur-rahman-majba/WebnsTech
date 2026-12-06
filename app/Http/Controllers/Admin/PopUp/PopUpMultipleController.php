<?php

namespace App\Http\Controllers\Admin\PopUp;

use App\Http\Controllers\Controller;
use App\Models\Admin\Pop\PopCategory;
use App\Models\Admin\Pop\PopMultiple;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class PopUpMultipleController extends Controller
{
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_manage']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_manage'] == 'multiple_popup_manage'){
                return view('admin.pop.multiple.manage',[
                    'pop_multiples' => PopMultiple::all(),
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
            if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_create']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_create'] == 'multiple_popup_create'){
                return view('admin.pop.multiple.index',[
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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            PopMultiple::createMultiplePopUp($request);
            return redirect('/admin/multiple-pop-up')->with('message','Single Popup save successfully.');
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
            if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_detail']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_detail'] == 'multiple_popup_detail'){
                $decryptID = Crypt::decryptString($id);
                $pop_multiple = PopMultiple::find($decryptID);

                if ($pop_multiple) {
                    return view('admin.pop.multiple.detail', [
                        'pop_multiple' => $pop_multiple,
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
            if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_edit']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_edit'] == 'multiple_popup_edit'){
                $decryptID = Crypt::decryptString($id);
                $pop_multiple = PopMultiple::find($decryptID);

                if ($pop_multiple) {
                    return view('admin.pop.multiple.edit', [
                        'pop_multiple' => $pop_multiple,
                        'pop_categories' => PopCategory::all(),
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
            PopMultiple::updateMultiplePopUp($request, $decryptID);
            return redirect('/admin/multiple-pop-up')->with('message','Multiple Popup update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changePopUpStatus($id)
    {
        try {
            $pop_multiple = PopMultiple::select('status')->where('id',$id)->first();
            if($pop_multiple->status == 'Publish')
            {
                $status = 'Draft';
            }
            elseif($pop_multiple->status == 'Draft')
            {
                $status = 'Publish';
            }
            PopMultiple::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected Multiple popup status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changePopUpFirstStatus($id)
    {
        try {
            $pop_multiple = PopMultiple::select('first_status')->where('id',$id)->first();
            if($pop_multiple->first_status == 'active')
            {
                $first_status = 'Off';
            }
            elseif($pop_multiple->first_status == 'Off')
            {
                $first_status = 'active';
            }
            PopMultiple::where('id',$id)->update(['first_status' => $first_status ]);
            return back()->with('message','Selected Multiple popup status changed successfully.');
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
            PopMultiple::deleteMultiplePopUp($id);
            return back()->with('message','Multiple Popup delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
