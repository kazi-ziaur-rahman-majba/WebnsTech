<?php

namespace App\Http\Controllers\Webns\Event;

use App\Http\Controllers\Controller;
use App\Models\Admin\Event\Event;
use App\Models\Admin\Event\EventCategory;
use App\Models\Admin\Event\EventGallery;
use App\Models\OutsideUsers\OutsideUser;
use Illuminate\Http\Request;

class HomeEventController extends Controller
{
    public function events(){
        return view('webns.pages.events.index',[
            'event_categories' => EventCategory::all(),
            'events' => Event::where('status', 'Publish')->latest()->paginate(1),
            'event_galleries' => EventGallery::all(),
        ]);
    }

    public function eventsDetail($event_slug) {
        $event = Event::where('event_slug', $event_slug)->first();

        // Check if event exists
        if (!$event) {
            abort(404); // Or handle the case where event is not found
        }

        $event_galleries = EventGallery::where('event_id', $event->id)->get();

        return view('webns.pages.events.detail', [
            'event' => $event,
            'events' => Event::all(),
            'event_galleries' => $event_galleries,
        ]);
    }


    public function eventsCategory($event_cat){
        // Find the category by its name
        $category = EventCategory::where('event_cat', $event_cat)->first();

        if(!$category) {
            return view('admin.error.error');
        }

        // Fetch galleries belonging to the selected category
        $events = Event::where('event_category_id', $category->id)->latest()->paginate(12);
        return view('webns.pages.events.filter-event',[
            'event_categories' => EventCategory::all(),
            'events' => $events,
            'event_cat' => $event_cat,
            'selected_category' => $event_cat,
            'category' => $category,
        ]);
    }

    public function eventsCricketForm(){
        return view('webns.pages.events.tournament.form');
    }
}
