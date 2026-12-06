<?php

namespace App\Http\Controllers\Webns\Gallery;

use App\Http\Controllers\Controller;
use App\Models\Admin\Gallery\Gallery;
use App\Models\Admin\Gallery\GalleryCategory;
use Illuminate\Http\Request;

class HomeGalleryController extends Controller
{
    public function gallery(){
        return view('webns.pages.gallery.index',[
            'gallery_categories' => GalleryCategory::where('status', 'active')->get(),
            'galleries' => Gallery::latest()->paginate(12),
        ]);
    }

    public function galleryFilter($gallery_cat){
        // Find the category by its name
        $category = GalleryCategory::where('gallery_cat', $gallery_cat)->first();

        if(!$category) {
            return view('admin.error.error');
        }

        // Fetch galleries belonging to the selected category
        $galleries = Gallery::where('gallery_category_id', $category->id)->latest()->paginate(12);
        return view('webns.pages.gallery.filter',[
            'gallery_categories' => GalleryCategory::all(),
            'galleries' => $galleries,
            'gallery_cat' => $gallery_cat,
            'selected_category' => $gallery_cat,
            'category' => $category,
        ]);
    }

}
