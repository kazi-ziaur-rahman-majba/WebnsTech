<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSeo;
use App\Models\Admin\PageSlug;
use App\Models\Admin\Software\Software;
use App\Support\Slug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PageSlugController extends Controller
{
    private const RESERVED_SLUGS = [
        'admin', 'api', 'login', 'logout', 'register', 'password',
        'dashboard', 'cashboi-cms', 'sitemap.xml',
    ];

    public function index()
    {
        PageSlug::syncDefaults();
        $pageSlugs = PageSlug::orderBy('id')->get();
        $softwareSlugs = Software::where('status', 'active')->orderBy('id')->get();

        return view('admin.page_slugs.index', compact('pageSlugs', 'softwareSlugs'));
    }

    public function update(Request $request)
    {
        $input = $request->validate([
            'custom_slugs' => ['sometimes', 'array'],
            'custom_slugs.*' => ['nullable', 'string', 'max:255'],
            'software_slugs' => ['sometimes', 'array'],
            'software_slugs.*' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($input) {
            $pages = PageSlug::lockForUpdate()->get()->keyBy('id');
            $products = Software::lockForUpdate()->get()->keyBy('id');
            $used = array_fill_keys(self::RESERVED_SLUGS, true);
            $configurable = $pages->pluck('route_name')->push('cashboi.index');
            foreach (Route::getRoutes() as $route) {
                if (! $configurable->contains($route->getName()) && ! str_contains($route->uri(), '/')) {
                    $used[strtolower($route->uri())] = true;
                }
            }

            foreach (['custom_slugs' => $pages, 'software_slugs' => $products] as $group => $records) {
                $changes = $input[$group] ?? [];
                if (array_diff(array_keys($changes), $records->keys()->all())) {
                    throw ValidationException::withMessages([$group => 'Refresh the page and try again.']);
                }

                foreach ($records as $id => $record) {
                    $isPage = $record instanceof PageSlug;
                    $field = $isPage ? 'custom_slug' : 'software_slug';
                    $raw = $changes[$id] ?? null;
                    $changed = array_key_exists($id, $changes) && $raw !== $record->$field;
                    if ($changed && ($isPage || filled($raw))) {
                        $record->$field = filled($raw) ? Slug::fromInput($raw) : null;
                    }
                    $slug = $record->$field ?? ($isPage ? $record->default_slug : null);
                    if (blank($slug) || isset($used[strtolower($slug)])) {
                        throw ValidationException::withMessages([
                            $group.'.'.$id => 'The URL is empty, reserved or already in use: '.$slug,
                        ]);
                    }
                    $used[strtolower($slug)] = true;
                }
            }

            // Release unique keys first so two custom page URLs can be swapped.
            $dirty = $pages->filter(fn ($page) => $page->isDirty('custom_slug'));
            PageSlug::whereKey($dirty->keys()->all())->update(['custom_slug' => null]);
            foreach ($dirty as $page) {
                $page->save();
            }

            $moves = [];
            foreach ($products as $product) {
                if (! $product->isDirty('software_slug')) {
                    continue;
                }

                $old = PageSeo::softwareKey($product->getOriginal('software_slug'));
                $temporary = 'move-'.Str::uuid();
                PageSeo::where('route_name', $old)->update(['route_name' => $temporary]);
                $moves[$temporary] = PageSeo::softwareKey($product->software_slug);
                $product->save();
            }
            foreach ($moves as $temporary => $key) {
                PageSeo::where('route_name', $temporary)->update(['route_name' => $key]);
            }
        });

        PageSlug::clearCache();
        if (app()->routesAreCached()) {
            Artisan::call('route:clear');
        }

        return back()->with('success', 'Page and product URLs updated.');
    }
}
