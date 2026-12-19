<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client\ClientCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class ClientCategoryController extends Controller
{
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['clients_all']['categories_all']['category_manage']) && $permissionData['clients_all']['categories_all']['category_manage'] == 'category_manage') {
                return view('admin.client.category.manage', [
                    'client_categories' => ClientCategory::all(),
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
            if ($permissionData && isset($permissionData['clients_all']['categories_all']['category_create']) && $permissionData['clients_all']['categories_all']['category_create'] == 'category_create') {
                return view('admin.client.category.index');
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
            ClientCategory::createClientCategory($request);

            return redirect('/admin/client-category')->with('message', 'Client Category saved successfully.');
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
            if ($permissionData && isset($permissionData['clients_all']['categories_all']['category_detail']) && $permissionData['clients_all']['categories_all']['category_detail'] == 'category_detail') {
                $decryptID = Crypt::decryptString($id);
                $client_category = ClientCategory::find($decryptID);

                if ($client_category) {
                    return view('admin.client.category.detail', [
                        'client_category' => $client_category,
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
            if ($permissionData && isset($permissionData['clients_all']['categories_all']['category_edit']) && $permissionData['clients_all']['categories_all']['category_edit'] == 'category_edit') {
                $decryptID = Crypt::decryptString($id);
                $client_category = ClientCategory::find($decryptID);

                if ($client_category) {
                    return view('admin.client.category.edit', [
                        'client_category' => $client_category,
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
            ClientCategory::updateClientCategory($request, $decryptID);

            return redirect('/admin/client-category')->with('message', 'Client Category update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeClientCategoryStatus($id)
    {
        try {
            $client_category = ClientCategory::select('status')->where('id', $id)->first();
            if ($client_category->status == 'active') {
                $status = 'inActive';
            } elseif ($client_category->status == 'inActive') {
                $status = 'active';
            }
            ClientCategory::where('id', $id)->update(['status' => $status]);

            return back()->with('message', 'Selected client category status changed successfully.');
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
            $category = ClientCategory::findOrFail($id);
            if ($category->clients()->exists()) {
                return back()->with('message', 'Move the clients to another category before deleting this category.');
            }
            $category->delete();

            return back()->with('message', 'Client Category delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
