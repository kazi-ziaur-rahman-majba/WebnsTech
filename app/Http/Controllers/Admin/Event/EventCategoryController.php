<?php

namespace App\Http\Controllers\Admin\Event;

use App\Http\Controllers\Controller;
use App\Models\Admin\Event\EventCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class EventCategoryController extends Controller
{
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['event_all']['event_category']['category_manage']) && $permissionData['event_all']['event_category']['category_manage'] == 'category_manage'){
                return view('admin.event.category.manage',[
                    'event_categories' => EventCategory::all(),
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
            if($permissionData && isset($permissionData['event_all']['event_category']['category_create']) && $permissionData['event_all']['event_category']['category_create'] == 'category_create'){
                return view('admin.event.category.index');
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
            EventCategory::createEventCategory($request);
            return back()->with('message','Event Category save successfully.');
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
            if($permissionData && isset($permissionData['event_all']['event_category']['category_detail']) && $permissionData['event_all']['event_category']['category_detail'] == 'category_detail'){
                $decryptID = Crypt::decryptString($id);
                $event_category = EventCategory::find($decryptID);

                if ($event_category) {
                    return view('admin.event.category.detail', [
                        'event_category' => $event_category,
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
            if($permissionData && isset($permissionData['event_all']['event_category']['category_edit']) && $permissionData['event_all']['event_category']['category_edit'] == 'category_edit'){
                $decryptID = Crypt::decryptString($id);
                $event_category = EventCategory::find($decryptID);

                if ($event_category) {
                    return view('admin.event.category.edit', [
                        'event_category' => $event_category,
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
            EventCategory::updateEventCategory($request, $decryptID);
            return redirect('/admin/event-category')->with('message','Event Category update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeEventCategoryStatus($id)
    {
        try {
            $event_category = EventCategory::select('status')->where('id',$id)->first();
            if($event_category->status == 'active')
            {
                $status = 'inActive';
            }
            elseif($event_category->status == 'inActive')
            {
                $status = 'active';
            }
            EventCategory::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected event category status changed successfully.');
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
            EventCategory::deleteEventCategory($id);
            return back()->with('message','Event Category delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
