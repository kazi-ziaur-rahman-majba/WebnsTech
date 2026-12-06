<?php

namespace App\Models\Admin\Pop;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PopMultiple extends Model
{
    use HasFactory;

    private static $pop_multiple, $pop_multiples, $image, $directory, $imageName, $imageUrl;

    public static function uploadImage($request)
    {
        try {

            self::$image = $request->file('image');
            self::$imageName = rand(10000, 20000).self::$image->getClientOriginalName();
            self::$directory = "admin/images/popup/multiple_popup/";
            self::$image->move(self::$directory, self::$imageName);
            self::$imageUrl = self::$directory . self::$imageName;
            return self::$imageUrl;

        } catch (\Exception $e) {
            // Log or handle the exception accordingly
            return view('admin.error.error');
        }
    }

    public static function createMultiplePopUp($request)
    {
        try {
            self::$imageUrl     = self::uploadImage($request);
            self::$pop_multiple       = new PopMultiple();
            self::saveBasicInfo(self::$pop_multiple, $request, self::$imageUrl);
            self::$pop_multiple->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }

    }

    public static function updateMultiplePopUp($request, $id)
    {
        try {
            self::$pop_multiple = PopMultiple::find($id);
            if($request->file('image'))
            {
                if(file_exists(self::$pop_multiple->image)){
                    unlink(self::$pop_multiple->image);
                }
                self::$imageUrl = self::uploadImage($request);
            }
            else{
                self::$imageUrl = self::$pop_multiple->image;
            }
            self::saveBasicInfo(self::$pop_multiple, $request, self::$imageUrl);
            self::$pop_multiple->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteMultiplePopUp($id)
    {
        try {
            self::$pop_multiple = PopMultiple::find($id);
            if (file_exists(self::$pop_multiple->image))
            {
                unlink(self::$pop_multiple->image);
            }
            self::$pop_multiple->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($pop_multiple, $request, $imageUrl)
    {
        self::$pop_multiple->pop_category_id      = $request->pop_category_id;
        self::$pop_multiple->image                = $imageUrl;
        self::$pop_multiple->alt                  = $request->alt;
        self::$pop_multiple->slug                 = $request->slug;
        self::$pop_multiple->btn_name             = $request->btn_name;
    }

    public function pop_category()
    {
        return $this->belongsTo(PopCategory::class);
    }

}
