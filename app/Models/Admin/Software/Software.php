<?php

namespace App\Models\Admin\Software;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class Software extends Model
{
    use HasFactory;

    protected $casts = ['home_card' => 'array'];

    public function showcase()
    {
        return $this->hasOne(ProductLandingPage::class, 'software_id')
            ->where(fn (Builder $query) => $query->whereNotNull('sections->screens')->orWhereNotNull('sections->integration'));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->whereDoesntHave('showcase', fn (Builder $page) => $page->where('is_active', false));
    }

    public function scopeWithDetailLinks(Builder $query): Builder
    {
        // Keep large editor HTML and embedded images out of card queries.
        return $query->selectRaw('length(trim(description)) > 0 as has_description')
            ->withExists('showcase');
    }

    public function productUrl(): string
    {
        $useLanding = ! $this->has_description && $this->showcase_exists;

        return route($useLanding ? 'home.product.landing' : 'home.software.single', $this->software_slug);
    }

    private static $software;

    private static $softwares;

    private static $image;

    private static $directory;

    private static $imageName;

    private static $imageUrl;

    private static $logo;

    private static $logoDirectory;

    private static $logoName;

    private static $logoUrl;

    public static function uploadLogo($request)
    {
        try {
            self::$logo = $request->file('logo');
            self::$logoName = rand(10000, 20000).self::$logo->getClientOriginalName();
            self::$logoDirectory = 'admin/images/software/';
            self::$logo->move(self::$logoDirectory, self::$logoName);
            self::$logoUrl = self::$logoDirectory.self::$logoName;

            return self::$logoUrl;
        } catch (\Exception $e) {
            // Log or handle the exception accordingly
            return view('admin.error.error');
        }
    }

    public static function uploadImage($request)
    {
        try {
            self::$image = $request->file('image');
            self::$imageName = rand(10000, 20000).self::$image->getClientOriginalName();
            self::$directory = 'admin/images/software/';
            self::$image->move(self::$directory, self::$imageName);
            self::$imageUrl = self::$directory.self::$imageName;

            return self::$imageUrl;
        } catch (\Exception $e) {
            // Log or handle the exception accordingly
            return view('admin.error.error');
        }
    }

    public static function createSoftware($request)
    {
        try {
            self::$imageUrl = self::uploadImage($request);
            self::$logoUrl = self::uploadLogo($request);
            self::$software = new Software();
            self::saveBasicInfo(self::$software, $request, self::$imageUrl, self::$logoUrl);
            SoftwareCard::save(self::$software, $request);

            return self::$software;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function updateSoftware($request, $id)
    {
        try {
            self::$software = Software::find($id);

            if ($request->file('logo')) {
                if (file_exists(self::$software->logo)) {
                    unlink(self::$software->logo);
                }
                self::$logoUrl = self::uploadLogo($request);
            } else {
                self::$logoUrl = self::$software->logo;
            }

            if ($request->file('image')) {
                if (file_exists(self::$software->image)) {
                    unlink(self::$software->image);
                }
                self::$imageUrl = self::uploadImage($request);
            } else {
                self::$imageUrl = self::$software->image;
            }

            self::saveBasicInfo(self::$software, $request, self::$imageUrl, self::$logoUrl);
            SoftwareCard::save(self::$software, $request);

            return self::$software;
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    public static function boot()
    {
        parent::boot();
        self::creating(function ($software) {
            $software->software_slug ??= Str::slug($software->name);
        });
    }

    public static function deleteSoftware($id)
    {
        try {
            self::$software = Software::find($id);
            if (file_exists(self::$software->image)) {
                unlink(self::$software->image);
            }
            if (file_exists(self::$software->logo)) {
                unlink(self::$software->logo);
            }
            self::$software->delete();
            SoftwareCard::removeImages(SoftwareCard::images(self::$software->home_card ?? []));
        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }

    private static function saveBasicInfo($software, $request, $imageUrl, $logoUrl)
    {
        $software->image = $imageUrl;
        $software->alt = $request->alt;
        $software->logo = $logoUrl;
        $software->logo_alt = $request->logo_alt;
        $software->featured_description = $request->featured_description;
        $software->more_product_description = $request->more_product_description;
        $software->name = $request->name;
        $software->short_name = $request->short_name;
        $software->short_description = $request->short_description;
        $software->description = $request->description;
        $software->feature_one = $request->feature_one;
        $software->feature_two = $request->feature_two;
        $software->feature_three = $request->feature_three;
    }
}
