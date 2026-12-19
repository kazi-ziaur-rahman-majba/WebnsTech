<?php

namespace App\Models\Admin\Event;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EventGallery extends Model
{
    use HasFactory;

    private static $event_gallery;

    private static $event_galleries;

    private static $image;

    private static $directory;

    private static $imageName;

    private static $imageUrl;

    public static function uploadImage($request)
    {
        try {
            self::$image = $request->file('image');
            self::$imageName = rand(1000, 200000).self::$image->getClientOriginalName();
            self::$directory = 'admin/images/event/gallery/';
            self::$image->move(self::$directory, self::$imageName);
            self::$imageUrl = self::$directory.self::$imageName;

            return self::$directory.self::$imageName;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function createEventGallery($request)
    {
        try {
            self::$imageUrl = self::uploadImage($request);
            self::$event_gallery = new EventGallery();
            self::saveBasicInfo(self::$event_gallery, $request, self::$imageUrl);
            self::$event_gallery->save();

            return self::$event_gallery;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function updateEventGallery($request, $id)
    {
        try {
            self::$event_gallery = EventGallery::find($id);
            if ($request->file('image')) {
                if (file_exists(self::$event_gallery->image)) {
                    unlink(self::$event_gallery->image);
                }
                self::$imageUrl = self::uploadImage($request);
            } else {
                self::$imageUrl = self::$event_gallery->image;
            }
            self::saveBasicInfo(self::$event_gallery, $request, self::$imageUrl);
            self::$event_gallery->save();

            return self::$event_gallery;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteEventGallery($id)
    {
        try {
            self::$event_gallery = EventGallery::find($id);
            if (file_exists(self::$event_gallery->image)) {
                unlink(self::$event_gallery->image);
            }
            self::$event_gallery->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($event_gallery, $request, $imageUrl)
    {
        $event_gallery->event_category_id = $request->event_category_id;
        $event_gallery->event_id = $request->event_id;
        $event_gallery->image = $imageUrl;
        $event_gallery->alt = $request->alt;
    }

    public function event_categories()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

    public function event_category()
    {
        return $this->belongsTo(EventCategory::class);
    }

    public function events()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
