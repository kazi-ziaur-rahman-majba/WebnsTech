<?php

namespace App\Models\Admin\Gallery;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class GalleryCategory extends Model
{
    use HasFactory;

    private static $gallery_category;

    private static $gallery_categories;

    private static $galleryCategory;

    private static $gallery;

    public static function createGalleryCategory($request)
    {
        try {
            self::$gallery_category = new GalleryCategory();
            self::saveBasicInfo(self::$gallery_category, $request);
            self::$gallery_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }

    }

    public static function updateGalleryCategory($request, $id)
    {
        try {
            self::$gallery_category = GalleryCategory::find($id);
            self::saveBasicInfo(self::$gallery_category, $request);
            self::$gallery_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteGalleryCategory($id)
    {
        try {
            self::$gallery_category = GalleryCategory::find($id);

            // Delete related gallery
            //            self::$gallery_category->gallery()->delete();
            foreach (self::$gallery_category->gallery as $gallery) {
                // Delete images from storage
                if (file_exists($gallery->image)) {
                    unlink($gallery->image);
                }
                // Delete gallery
                $gallery->delete();
            }

            self::$gallery_category->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function boot()
    {
        parent::boot();
        self::creating(function ($gallery_category) {
            $gallery_category->gallery_cat = Str::slug($gallery_category->name, '-');
        });
        self::updating(function ($gallery_category) {
            $gallery_category->gallery_cat = Str::slug($gallery_category->name, '-');
        });
    }

    private static function saveBasicInfo($gallery_category, $request)
    {
        self::$gallery_category->name = $request->name;
    }

    //    public function galleries()
    //    {
    //        return $this->hasMany(Gallery::class);
    //    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function gallery()
    {
        return $this->hasMany(Gallery::class);
    }
}
