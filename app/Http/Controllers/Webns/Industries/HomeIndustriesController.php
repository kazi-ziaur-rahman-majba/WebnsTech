<?php

namespace App\Http\Controllers\Webns\Industries;

use App\Http\Controllers\Controller;
use App\Models\Admin\Industry\IndustryClient;
use App\Models\Admin\Industry\IndustryFaq;
use App\Models\Admin\Industry\IndustryGroup;
use App\Models\Admin\Industry\IndustryPageSetting;
use App\Models\Admin\Industry\IndustrySolution;
use Illuminate\Support\Facades\Cache;

class HomeIndustriesController extends Controller
{
    public function index()
    {
        $data = Cache::remember(IndustryPageSetting::CACHE_KEY, now()->addMinutes(30), function () {
            $setting = IndustryPageSetting::current();
            $clients = IndustryClient::active()->ordered()->get();

            return [
                'setting' => $setting,
                'heroClients' => $clients->where('is_hero_showcase', true)->take(9)->values(),
                'featuredClients' => $clients->where('is_featured', true)->values(),
                'allClients' => $clients->values(),
                'sectorCounts' => [
                    'all' => $clients->count(),
                    'pharma' => $clients->where('sector_slug', 'pharma')->count(),
                    'hosp' => $clients->where('sector_slug', 'hosp')->count(),
                    'other' => $clients->where('sector_slug', 'other')->count(),
                ],
                'groups' => IndustryGroup::active()->ordered()->get(),
                'solutions' => IndustrySolution::active()->ordered()->get(),
                'faqs' => IndustryFaq::active()->ordered()->get(),
            ];
        });

        return view('webns.pages.industries.index', $data);
    }

    public function industriesSingle()
    {
        return view('webns.pages.industries.detail');
    }
}
