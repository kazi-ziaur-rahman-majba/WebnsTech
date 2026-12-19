<?php

namespace App\Providers;

use App\Models\Admin\Pop\PopCategory;
use App\Models\Admin\Pop\PopMultiple;
use App\Models\Admin\Pop\PopUp;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('webns.include.header', function ($view) {
            $view->with('navProducts', Software::where('status', 'active')
                ->whereNotIn('id', ProductLandingPage::where('is_active', false)->select('software_id'))
                ->get(['short_name', 'software_slug']));
        });

        View::composer('webns.include.pop-up', function ($view) {
            $view->with([
                'pop_categories' => PopCategory::all(),
                'pop_multiples' => PopMultiple::where('status', 'Publish')->get(),
                'pop_ups' => PopUp::where('status', 'Publish')->get(),
            ]);
        });
    }
}
