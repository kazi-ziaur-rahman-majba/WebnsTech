<?php

namespace App\Models\Admin\About;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AboutDetail extends Model
{
    use HasFactory;

    private static $about_detail;

    private static $about_details;

    private static $image;

    private static $directory;

    private static $imageName;

    private static $imageUrl;

    public static function uploadImage($request)
    {
        try {
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                self::$image = $request->file('image');
                self::$imageName = rand(1000, 200000).self::$image->getClientOriginalName();
                self::$directory = 'admin/images/about/';
                self::$image->move(self::$directory, self::$imageName);
                self::$imageUrl = self::$directory.self::$imageName;

                return self::$directory.self::$imageName;
            } else {
                self::$imageUrl = null;

                return self::$imageUrl;
            }
        } catch (\Exception $e) {
            // Log or handle the exception accordingly
            return view('admin.error.error');
        }
    }

    public static function createAboutDetail($request)
    {
        try {
            self::$imageUrl = self::uploadImage($request);
            self::$about_detail = new AboutDetail();
            self::saveBasicInfo(self::$about_detail, $request, self::$imageUrl);
            self::$about_detail->save();

            return self::$about_detail;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function updateAboutDetail($request, $id)
    {
        try {
            self::$about_detail = AboutDetail::find($id);
            //            if($request->file('image'))
            //            {
            //                if(file_exists(self::$about_detail->image)){
            //                    unlink(self::$about_detail->image);
            //                }
            //                self::$imageUrl = self::uploadImage($request);
            //            }
            //            else{
            //                self::$imageUrl = self::$about_detail->image;
            //            }
            if ($request->has('remove_image') && $request->remove_image == 1) {
                if (file_exists(self::$about_detail->image)) {
                    unlink(self::$about_detail->image);
                }
                self::$imageUrl = null; // Set image URL to null if image is removed
            } elseif ($request->file('image')) {
                if (file_exists(self::$about_detail->image)) {
                    unlink(self::$about_detail->image);
                }
                self::$imageUrl = self::uploadImage($request);
            } else {
                self::$imageUrl = self::$about_detail->image;
            }
            self::saveBasicInfo(self::$about_detail, $request, self::$imageUrl);
            self::$about_detail->save();

            return self::$about_detail;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteAboutDetail($id)
    {
        try {
            self::$about_detail = AboutDetail::find($id);
            if (file_exists(self::$about_detail->image)) {
                unlink(self::$about_detail->image);
            }
            self::$about_detail->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($about_detail, $request, $imageUrl)
    {
        $about_detail->image = $imageUrl;
        $about_detail->alt = $request->alt;
        $about_detail->header = $request->header;
        $about_detail->description = $request->description;
    }
}
