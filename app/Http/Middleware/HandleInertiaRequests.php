<?php

namespace App\Http\Middleware;

use App\Models\Admin\PageSeo;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'webns.inertia';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            // Admin-managed SEO for the current page (Admin > Page SEO), or null.
            'seo' => fn () => PageSeo::forRequest($request)?->toMeta(),
            // Admin-managed Header & Footer for CashBoi pages.
            'cashboiBase' => fn () => $request->routeIs('cashboi.*') ? route('cashboi.index', [], false) : null,
            'cashboiLayout' => fn () => $request->routeIs('cashboi.*')
                ? (\App\Models\CashboiHomeSection::where('section_key', 'layout')->value('content') ?? [])
                : null,
        ];
    }
}
