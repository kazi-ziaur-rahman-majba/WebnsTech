<?php

namespace App\Models\Admin\Event;

use App\Models\Admin\Gallery\Gallery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class EventCategory extends Model
{
    use HasFactory;

    private static $event_category;

    private static $event_categories;

    private static $eventCategory;

    private static $event;

    public static function createEventCategory($request)
    {
        try {
            self::$event_category = new EventCategory();
            self::saveBasicInfo(self::$event_category, $request);
            self::$event_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }

    }

    public static function updateEventCategory($request, $id)
    {
        try {
            self::$event_category = EventCategory::find($id);
            self::saveBasicInfo(self::$event_category, $request);
            self::$event_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteEventCategory($id)
    {
        try {
            self::$event_category = EventCategory::find($id);

            //            // Delete related gallery
            //            foreach (self::$event_category->gallery as $gallery) {
            //                // Delete images from storage
            //                if (file_exists($gallery->image))
            //                {
            //                    unlink($gallery->image);
            //                }
            //                // Delete gallery
            //                $gallery->delete();
            //            }

            self::$event_category->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function boot()
    {
        parent::boot();
        self::creating(function ($event_category) {
            $event_category->event_cat = Str::slug($event_category->name, '-');
        });
        self::updating(function ($event_category) {
            $event_category->event_cat = Str::slug($event_category->name, '-');
        });
    }

    private static function saveBasicInfo($event_category, $request)
    {
        self::$event_category->name = $request->name;
    }

    //    public function galleries()
    //    {
    //        return $this->belongsToMany(Gallery::class);
    //    }

    public function event()
    {
        return $this->hasMany(Event::class);
    }
}
