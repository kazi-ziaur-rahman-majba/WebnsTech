<?php

namespace App\Http\Controllers\Admin\Event;

use App\Http\Controllers\Controller;
use App\Models\Admin\Event\Event;
use App\Models\Admin\Event\EventCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['event_all']['events']['event_manage']) && $permissionData['event_all']['events']['event_manage'] == 'event_manage'){
                return view('admin.event.event.manage',[
                    'events' => Event::all(),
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
            if($permissionData && isset($permissionData['event_all']['events']['event_create']) && $permissionData['event_all']['events']['event_create'] == 'event_create'){
                return view('admin.event.event.index',[
                    'event_categories'    => EventCategory::all(),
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
            Event::createEvent($request);
            return back()->with('message', 'Event saved successfully.');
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
            if($permissionData && isset($permissionData['event_all']['events']['event_detail']) && $permissionData['event_all']['events']['event_detail'] == 'event_detail'){
                $decryptID = Crypt::decryptString($id);
                $event = Event::find($decryptID);

                if ($event) {
                    return view('admin.event.event.detail', [
                        'event' => $event,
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
            if($permissionData && isset($permissionData['event_all']['events']['event_edit']) && $permissionData['event_all']['events']['event_edit'] == 'event_edit'){
                $decryptID = Crypt::decryptString($id);
                $event = Event::find($decryptID);

                if ($event) {
                    return view('admin.event.event.edit', [
                        'event'            => $event,
                        'event_categories' => EventCategory::all(),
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
            Event::updateEvent($request, $decryptID);
            return back()->with('message','Event update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeEventStatus($id)
    {
        try {
            $event = Event::select('status')->where('id',$id)->first();
            if($event->status == 'Publish')
            {
                $status = 'Draft';
            }
            elseif($event->status == 'Draft')
            {
                $status = 'Publish';
            }
            Event::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected Event status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changePopularEventStatus($id)
    {
        try {
            $event = Event::select('popular_status')->where('id',$id)->first();
            if($event->popular_status == 'active')
            {
                $popular_status = 'inActive';
            }
            elseif($event->popular_status == 'inActive')
            {
                $popular_status = 'active';
            }
            Event::where('id',$id)->update(['popular_status' => $popular_status ]);
            return back()->with('message','Selected Event status changed successfully.');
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
            Event::deleteEvent($id);
            return back()->with('message','Event delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
