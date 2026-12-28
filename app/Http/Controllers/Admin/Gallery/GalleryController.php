<?php

namespace App\Http\Controllers\Admin\Gallery;

use App\Http\Controllers\Controller;
use App\Models\Admin\Gallery\Gallery;
use App\Models\Admin\Gallery\GalleryCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_manage']) && $permissionData['gallery_all']['gallery']['gallery_manage'] == 'gallery_manage') {
                return view('admin.gallery.gallery.manage', [
                    'galleries' => Gallery::with('gallery_category:id,name')->get(),
                ]);
            } else {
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
            if ($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_create']) && $permissionData['gallery_all']['gallery']['gallery_create'] == 'gallery_create') {
                return view('admin.gallery.gallery.index', [
                    'gallery_categories' => GalleryCategory::all(),
                ]);
            } else {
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
            $this->gallery = Gallery::createGallery($request);

            return redirect('/admin/gallery')->with('message', 'Gallery saved successfully.');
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
            if ($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_detail']) && $permissionData['gallery_all']['gallery']['gallery_detail'] == 'gallery_detail') {
                $decryptID = Crypt::decryptString($id);
                $gallery = Gallery::find($decryptID);

                if ($gallery) {
                    return view('admin.gallery.gallery.detail', [
                        'gallery' => $gallery,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            } else {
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
            if ($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_edit']) && $permissionData['gallery_all']['gallery']['gallery_edit'] == 'gallery_edit') {
                $decryptID = Crypt::decryptString($id);
                $gallery = Gallery::find($decryptID);

                if ($gallery) {
                    return view('admin.gallery.gallery.edit', [
                        'gallery' => $gallery,
                        'gallery_categories' => GalleryCategory::all(),
                    ]);
                } else {
                    return view('admin.error.error');
                }
            } else {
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
            $gallery = Gallery::updateGallery($request, $decryptID);

            return redirect('/admin/gallery')->with('message', 'Gallery update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeGalleryStatus($id)
    {
        try {
            $gallery = Gallery::select('status')->where('id', $id)->first();
            if ($gallery->status == 'active') {
                $status = 'inActive';
            } elseif ($gallery->status == 'inActive') {
                $status = 'active';
            }
            Gallery::where('id', $id)->update(['status' => $status]);

            return back()->with('message', 'Selected gallery status changed successfully.');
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
            Gallery::deleteGallery($id);

            return back()->with('message', 'Gallery delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
