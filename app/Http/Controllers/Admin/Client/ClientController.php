<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client\Client;
use App\Models\Admin\Client\ClientCategory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ClientController extends Controller
{
    public function index()
    {
        try {
//            $permissionData = json_decode(Auth::user()->permission, true);
//            if($permissionData && isset($permissionData['event_all']['event_category']['category_manage']) && $permissionData['event_all']['event_category']['category_manage'] == 'category_manage'){
            return view('admin.client.client.manage',[
                'clients' => Client::all(),
            ]);
//            }else{
//                return view('admin.error.error');
//            }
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
//            $permissionData = json_decode(Auth::user()->permission, true);
//            if($permissionData && isset($permissionData['event_all']['event_category']['category_create']) && $permissionData['event_all']['event_category']['category_create'] == 'category_create'){
            return view('admin.client.client.index');
//            }else{
//                return view('admin.error.error');
//            }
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
            Client::createClient($request);
            return redirect('/admin/client')->with('message', 'Client saved successfully.');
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
//            $permissionData = json_decode(Auth::user()->permission, true);
//            if($permissionData && isset($permissionData['event_all']['event_category']['category_detail']) && $permissionData['event_all']['event_category']['category_detail'] == 'category_detail'){
            $decryptID = Crypt::decryptString($id);
            $client = Client::find($decryptID);

            if ($client) {
                return view('admin.client.client.detail', [
                    'client' => $client,
                ]);
            } else {
                return view('admin.error.error');
            }
//            }else{
//                return view('admin.error.error');
//            }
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
//            $permissionData = json_decode(Auth::user()->permission, true);
//            if($permissionData && isset($permissionData['event_all']['event_category']['category_edit']) && $permissionData['event_all']['event_category']['category_edit'] == 'category_edit'){
            $decryptID = Crypt::decryptString($id);
            $client = Client::find($decryptID);

            if ($client) {
                return view('admin.client.client.edit', [
                    'client' => $client,
                ]);
            } else {
                return view('admin.error.error');
            }
//            }else{
//                return view('admin.error.error');
//            }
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
            Client::updateClient($request, $decryptID);
            return redirect('/admin/client')->with('message','Client update successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeClientStatus($id)
    {
        try {
            $client = Client::select('status')->where('id',$id)->first();
            if($client->status == 'Publish')
            {
                $status = 'Draft';
            }
            elseif($client->status == 'Draft')
            {
                $status = 'Publish';
            }
            Client::where('id',$id)->update(['status' => $status ]);
            return back()->with('message','Selected client status changed successfully.');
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
            Client::deleteClient($id);
            return back()->with('message','Client delete successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
