<?php

namespace App\Http\Controllers\Admin\Event;

use App\Http\Controllers\Controller;
use App\Models\Admin\Event\Event;
use App\Models\Admin\Event\EventCategory;
use App\Models\Admin\Event\EventGallery;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class EventGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_manage']) && $permissionData['event_all']['event_gallery']['event_gallery_manage'] == 'event_gallery_manage'){
                return view('admin.event.event-gallery.manage',[
                    'event_categories'  => EventCategory::all(),
                    'events'            => Event::all(),
                    'event_galleries'   => EventGallery::all(),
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
            if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_create']) && $permissionData['event_all']['event_gallery']['event_gallery_create'] == 'event_gallery_create'){
                return view('admin.event.event-gallery.index',[
                    'event_categories'  => EventCategory::all(),
                    'events'            => Event::all(),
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
            EventGallery::createEventGallery($request);
            return back()->with('message', 'Event gallery image saved successfully.');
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
            if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_detail']) && $permissionData['event_all']['event_gallery']['event_gallery_detail'] == 'event_gallery_detail'){
                $decryptID = Crypt::decryptString($id);
                $event_gallery = EventGallery::find($decryptID);

                if ($event_gallery) {
                    return view('admin.event.event-gallery.detail', [
                        'event_gallery' => $event_gallery,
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
            if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_edit']) && $permissionData['event_all']['event_gallery']['event_gallery_edit'] == 'event_gallery_edit'){
                $decryptID = Crypt::decryptString($id);
                $event_gallery = EventGallery::find($decryptID);

                if ($event_gallery) {
                    return view('admin.event.event-gallery.edit', [
                        'event_gallery'     => $event_gallery,
                        'event_categories'  => EventCategory::all(),
                        'events'            => Event::all(),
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
            EventGallery::updateEventGallery($request, $decryptID);
            return back()->with('message','Event gallery image update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeEventGalleryStatus($id)
    {
        try {
            $event_gallery = EventGallery::select('status')->where('id',$id)->first();
            if($event_gallery->status == 'active')
            {
                $status = 'inActive';
            }
            elseif($event_gallery->status == 'inActive')
            {
                $status = 'active';
            }
            EventGallery::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected event gallery image status changed successfully.');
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
            EventGallery::deleteEventGallery($id);
            return back()->with('message','Event gallery image delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    public function getEventsByEventCategory(Request $request)
    {
        $eventCategoryId = $request->input('event_category_id');
        $Events = Event::where('event_category_id', $eventCategoryId)->get();

        return response()->json($Events);
    }

}
