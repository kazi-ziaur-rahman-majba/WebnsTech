<?php

namespace App\Http\Controllers\Webns\Industries;

use App\Http\Controllers\Controller;
use App\Models\Admin\DemoRequest\DemoRequest;
use App\Models\Admin\Industry\IndustryClient;
use App\Models\Admin\Industry\IndustryFaq;
use App\Models\Admin\Industry\IndustryGroup;
use App\Models\Admin\Industry\IndustryPageSetting;
use App\Models\Admin\Industry\IndustrySolution;
use Illuminate\Http\Request;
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

    public function storeDemoRequest(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(\+?88)?01[3-9][0-9]{8}$/'],
            'company' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:120'],
            'wants_reference' => ['nullable', 'in:yes,1,on'],
            'message' => ['nullable', 'string', 'max:3000'],
        ], [
            'phone.regex' => 'Please enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        ]);

        $referenceNote = ! empty($validated['wants_reference'])
            ? ' [Wants reference call in industry: '.$validated['industry'].']'
            : '';

        $demo = new DemoRequest();
        $demo->full_name = $validated['name'];
        $demo->company_name = $validated['company'];
        $demo->designation = 'Not provided';
        $demo->email = 'not-provided@webnstech.net';
        $demo->number = $validated['phone'];
        $demo->choose_product = 'Industry Page — '.$validated['industry'];
        $demo->date = now()->toDateString();
        $demo->time = now()->format('H:i');
        $demo->comment = trim(($validated['message'] ?? '').$referenceNote) ?: 'Requested via Industry page.';
        $demo->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you. Our team will contact you shortly.',
            ]);
        }

        return back()->with('message', 'Thank you. Our team will contact you shortly.');
    }
}
