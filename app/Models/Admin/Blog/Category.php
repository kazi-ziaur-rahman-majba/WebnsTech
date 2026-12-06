<?php

namespace App\Models\Admin\Blog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    private static $category, $categories;

    public static function createCategory($request)
    {
        try {
            self::$category       = new Category();
            self::saveBasicInfo(self::$category, $request);
            self::$category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }

    }

    public static function updateCategory($request, $id)
    {
        try {
            self::$category = Category::find($id);
            self::saveBasicInfo(self::$category, $request);
            self::$category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteCategory($id)
    {
        try {
            self::$category = Category::find($id);
            self::$category->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function boot()
    {
        parent::boot();
        self::creating(function($category){
            $category->category_slug = Str::slug($category->name, '-');
        });
        self::updating(function($category){
            $category->category_slug = Str::slug($category->name, '-');
        });
    }

    private static function saveBasicInfo($category, $request)
    {
        self::$category->name                   = $request->name;
    }

    public function blogs()
    {
        return $this->belongsToMany(Blog::class);
    }

    public function blogCategories()
    {
        return $this->belongsToMany(Blog::class);
    }

}
