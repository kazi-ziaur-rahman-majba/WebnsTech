<?php

namespace App\Providers;

use App\Models\Admin\Pop\PopCategory;
use App\Models\Admin\Pop\PopMultiple;
use App\Models\Admin\Pop\PopUp;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const NAV_PRODUCTS_CACHE_KEY = 'webns_nav_products';
    public const HOME_SOFTWARE_CACHE_KEY = 'webns_home_software';
    public const CATALOG_SOFTWARE_CACHE_KEY = 'webns_catalog_software';
    public const POPUPS_CACHE_KEY = 'webns_popups_data';

    public function boot(): void
    {
        $clearNav = function () {
            Cache::forget(self::NAV_PRODUCTS_CACHE_KEY);
            Cache::forget(self::HOME_SOFTWARE_CACHE_KEY);
            Cache::forget(self::CATALOG_SOFTWARE_CACHE_KEY);
        };
        Software::saved($clearNav);
        Software::deleted($clearNav);
        ProductLandingPage::saved($clearNav);
        ProductLandingPage::deleted($clearNav);

        $clearPopups = fn () => Cache::forget(self::POPUPS_CACHE_KEY);
        PopCategory::saved($clearPopups);
        PopCategory::deleted($clearPopups);
        PopMultiple::saved($clearPopups);
        PopMultiple::deleted($clearPopups);
        PopUp::saved($clearPopups);
        PopUp::deleted($clearPopups);

        View::composer('webns.include.header', function ($view) {
            $navProducts = Cache::remember(self::NAV_PRODUCTS_CACHE_KEY, 600, function () {
                return Software::published()->orderBy('id')
                    ->get(['short_name', 'software_slug']);
            });
            $view->with('navProducts', $navProducts);
        });

        View::composer('webns.include.pop-up', function ($view) {
            $data = Cache::remember(self::POPUPS_CACHE_KEY, 600, function () {
                return [
                    'pop_categories' => PopCategory::all(),
                    'pop_multiples' => PopMultiple::where('status', 'Publish')->get(),
                    'pop_ups' => PopUp::where('status', 'Publish')->get(),
                ];
            });
            $view->with($data);
        });
    }
}
