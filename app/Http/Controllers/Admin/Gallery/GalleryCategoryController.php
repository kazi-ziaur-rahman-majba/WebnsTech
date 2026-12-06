<?php

namespace App\Http\Controllers\Admin\Gallery;

use App\Http\Controllers\Controller;
use App\Models\Admin\Gallery\GalleryCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class GalleryCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['gallery_all']['gallery_category']['category_manage']) && $permissionData['gallery_all']['gallery_category']['category_manage'] == 'category_manage'){
                return view('admin.gallery.category.manage',[
                    'gallery_categories' => GalleryCategory::all(),
                ]);
            }else{
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['gallery_all']['gallery_category']['category_create']) && $permissionData['gallery_all']['gallery_category']['category_create'] == 'category_create'){
                return view('admin.gallery.category.index');
            }else{
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $this->gallery_category = GalleryCategory::createGalleryCategory($request);
            return back()->with('message', 'Gallery Category saved successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['gallery_all']['gallery_category']['category_detail']) && $permissionData['gallery_all']['gallery_category']['category_detail'] == 'category_detail'){
                $decryptID = Crypt::decryptString($id);
                $gallery_category = GalleryCategory::find($decryptID);

                if ($gallery_category) {
                    return view('admin.gallery.category.detail', [
                        'gallery_category' => $gallery_category,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            }else{
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if($permissionData && isset($permissionData['gallery_all']['gallery_category']['category_edit']) && $permissionData['gallery_all']['gallery_category']['category_edit'] == 'category_edit'){
                $decryptID = Crypt::decryptString($id);
                $gallery_category = GalleryCategory::find($decryptID);

                if ($gallery_category) {
                    return view('admin.gallery.category.edit', [
                        'gallery_category'       => $gallery_category,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            }else{
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $decryptID = Crypt::decryptString($id);
            $gallery_category = GalleryCategory::updateGalleryCategory($request, $decryptID);
            return redirect('/admin/gallery-category')->with('message','Faq update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeGalleryCategoryStatus($id)
    {
        try {
            $gallery_category = GalleryCategory::select('status')->where('id',$id)->first();
            if($gallery_category->status == 'active')
            {
                $status = 'inActive';
            }
            elseif($gallery_category->status == 'inActive')
            {
                $status = 'active';
            }
            GalleryCategory::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected gallery category status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            GalleryCategory::deleteGalleryCategory($id);
//            FaqImage::deleteFaqImage($id);
            return redirect('/admin/gallery-category')->with('message','Gallery Category delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
