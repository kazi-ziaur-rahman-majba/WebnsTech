<?php

namespace App\Http\Controllers\Admin\PopUp;

use App\Http\Controllers\Controller;
use App\Models\Admin\Pop\PopCategory;
use App\Models\Admin\Pop\PopUp;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class PopUpController extends Controller
{
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['popups_all']['single_popup']['single_popup_manage']) && $permissionData['popups_all']['single_popup']['single_popup_manage'] == 'single_popup_manage') {
                return view('admin.pop.popup.manage', [
                    'pop_ups' => PopUp::all(),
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
            if ($permissionData && isset($permissionData['popups_all']['single_popup']['single_popup_create']) && $permissionData['popups_all']['single_popup']['single_popup_create'] == 'single_popup_create') {
                return view('admin.pop.popup.index', [
                    'pop_categories' => PopCategory::all(),
                ]);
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
            PopUp::createPopUp($request);

            return redirect('/admin/pop-up')->with('message', 'Single Popup save successfully.');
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
            if ($permissionData && isset($permissionData['popups_all']['single_popup']['single_popup_detail']) && $permissionData['popups_all']['single_popup']['single_popup_detail'] == 'single_popup_detail') {
                $decryptID = Crypt::decryptString($id);
                $pop_up = PopUp::find($decryptID);

                if ($pop_up) {
                    return view('admin.pop.popup.detail', [
                        'pop_up' => $pop_up,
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
    public function edit(string $id)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['popups_all']['single_popup']['single_popup_edit']) && $permissionData['popups_all']['single_popup']['single_popup_edit'] == 'single_popup_edit') {
                $decryptID = Crypt::decryptString($id);
                $pop_up = PopUp::find($decryptID);

                if ($pop_up) {
                    return view('admin.pop.popup.edit', [
                        'pop_up' => $pop_up,
                        'pop_categories' => PopCategory::all(),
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
            $decryptID = Crypt::decryptString($id);
            PopUp::updatePopUp($request, $decryptID);

            return redirect('/admin/pop-up')->with('message', 'Single Popup update successfully.');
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
            $pop_up = PopUp::select('status')->where('id', $id)->first();
            if ($pop_up->status == 'Publish') {
                $status = 'Draft';
            } elseif ($pop_up->status == 'Draft') {
                $status = 'Publish';
            }
            PopUp::where('id', $id)->update(['status' => $status]);

            return back()->with('message', 'Selected single popup status changed successfully.');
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
            PopUp::deletePopUp($id);

            return back()->with('message', 'Single Popup delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
