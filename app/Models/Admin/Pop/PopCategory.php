<?php

namespace App\Models\Admin\Pop;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class PopCategory extends Model
{
    use HasFactory;

    private static $pop_category;

    private static $pop_categories;

    public static function createPopCategory($request)
    {
        try {
            self::$pop_category = new PopCategory();
            self::saveBasicInfo(self::$pop_category, $request);
            self::$pop_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }

    }

    public static function updatePopCategory($request, $id)
    {
        try {
            self::$pop_category = PopCategory::find($id);
            self::saveBasicInfo(self::$pop_category, $request);
            self::$pop_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function boot()
    {
        parent::boot();
        self::creating(function ($pop_category) {
            $pop_category->category_slug = Str::slug($pop_category->name, '-');
        });
        self::updating(function ($pop_category) {
            $pop_category->category_slug = Str::slug($pop_category->name, '-');
        });
    }

    public static function deletePopCategory($id)
    {
        try {
            self::$pop_category = PopCategory::find($id);
            self::$pop_category->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($pop_category, $request)
    {
        self::$pop_category->name = $request->name;
    }
}
