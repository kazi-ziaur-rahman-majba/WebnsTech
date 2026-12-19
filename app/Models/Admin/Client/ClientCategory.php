<?php

namespace App\Models\Admin\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class ClientCategory extends Model
{
    use HasFactory;

    private static $client_category;

    private static $client_categories;

    private static $clientCategory;

    private static $client;

    public static function createClientCategory($request)
    {
        try {
            self::$client_category = new ClientCategory();
            self::saveBasicInfo(self::$client_category, $request);
            self::$client_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function updateClientCategory($request, $id)
    {
        try {
            self::$client_category = ClientCategory::find($id);
            self::saveBasicInfo(self::$client_category, $request);
            self::$client_category->save();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function deleteClientCategory($id)
    {
        try {
            self::$client_category = ClientCategory::find($id);
            self::$client_category->delete();
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    protected static function boot()
    {
        parent::boot();
        self::creating(function ($client_category) {
            $client_category->client_cat = Str::slug($client_category->name, '-');
        });
        self::updating(function ($client_category) {
            $client_category->client_cat = Str::slug($client_category->name, '-');
        });
    }

    private static function saveBasicInfo($client_category, $request)
    {
        self::$client_category->name = $request->name;
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
