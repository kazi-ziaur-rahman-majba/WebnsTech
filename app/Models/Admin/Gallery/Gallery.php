<?php

namespace App\Models\Admin\Gallery;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Gallery extends Model
{
    use HasFactory;

    private static $gallery;

    private static $galleries;

    private static $image;

    private static $directory;

    private static $imageName;

    private static $imageUrl;

    public static function uploadImage($request)
    {
        try {
            self::$image = $request->file('image');
            self::$imageName = rand(10000, 20000).self::$image->getClientOriginalName();
            self::$directory = 'admin/images/gallery/';
            self::$image->move(self::$directory, self::$imageName);
            self::$imageUrl = self::$directory.self::$imageName;

            return self::$imageUrl;
        } catch (\Exception $e) {
            return view('admin.error.error');
        }
    }

    public static function createGallery($request)
    {
        try {
            self::$imageUrl = self::uploadImage($request);
            self::$gallery = new Gallery();
            self::saveBasicInfo(self::$gallery, $request, self::$imageUrl);
            self::$gallery->save();

            return self::$gallery;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function updateGallery($request, $id)
    {
        try {
            self::$gallery = Gallery::find($id);
            if ($request->file('image')) {
                if (file_exists(self::$gallery->image)) {
                    unlink(self::$gallery->image);
                }
                self::$imageUrl = self::uploadImage($request);
            } else {
                self::$imageUrl = self::$gallery->image;
            }
            self::saveBasicInfo(self::$gallery, $request, self::$imageUrl);
            self::$gallery->save();

            return self::$gallery;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteGallery($id)
    {
        try {
            self::$gallery = Gallery::find($id);
            if (file_exists(self::$gallery->image)) {
                unlink(self::$gallery->image);
            }
            self::$gallery->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($gallery, $request, $imageUrl)
    {
        $gallery->gallery_category_id = $request->gallery_category_id;
        $gallery->image = $imageUrl;
        $gallery->alt = $request->alt;
    }

    public function gallery_category()
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }
}
