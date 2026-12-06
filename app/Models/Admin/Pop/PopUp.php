<?php

namespace App\Models\Admin\Pop;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class PopUp extends Model
{
    use HasFactory;

    private static $pop_up, $pop_ups, $image, $directory, $imageName, $imageUrl;

    public static function uploadImage($request)
    {
        try {

                self::$image = $request->file('image');
                self::$imageName = rand(10000, 20000).self::$image->getClientOriginalName();
                self::$directory = "admin/images/popup/single_popup/";
                self::$image->move(self::$directory, self::$imageName);
                self::$imageUrl = self::$directory . self::$imageName;
                return self::$imageUrl;

        } catch (\Exception $e) {
            // Log or handle the exception accordingly
            return view('admin.error.error');
        }
    }

    public static function createPopUp($request)
    {
        try {
            self::$imageUrl     = self::uploadImage($request);
            self::$pop_up       = new PopUp();
            self::saveBasicInfo(self::$pop_up, $request, self::$imageUrl);
            self::$pop_up->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }

    }

    public static function updatePopUp($request, $id)
    {
        try {
            self::$pop_up = PopUp::find($id);
            if($request->file('image'))
            {
                if(file_exists(self::$pop_up->image)){
                    unlink(self::$pop_up->image);
                }
                self::$imageUrl = self::uploadImage($request);
            }
            else{
                self::$imageUrl = self::$pop_up->image;
            }
            self::saveBasicInfo(self::$pop_up, $request, self::$imageUrl);
            self::$pop_up->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deletePopUp($id)
    {
        try {
            self::$pop_up = PopUp::find($id);
            if (file_exists(self::$pop_up->image))
            {
                unlink(self::$pop_up->image);
            }
            self::$pop_up->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($pop_up, $request, $imageUrl)
    {
        self::$pop_up->pop_category_id      = $request->pop_category_id;
        self::$pop_up->image                = $imageUrl;
        self::$pop_up->alt                  = $request->alt;
        self::$pop_up->slug                 = $request->slug;
        self::$pop_up->btn_name             = $request->btn_name;
    }

    public function pop_category()
    {
        return $this->belongsTo(PopCategory::class);
    }

}
