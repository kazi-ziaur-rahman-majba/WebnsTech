<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSlug;
use App\Models\Admin\Software\Software;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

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
        $inputs = $request->input('custom_slugs', []);
        $normalized = [];

        foreach ($inputs as $id => $rawSlug) {
            $slug = trim((string) $rawSlug);
            if ($slug === '') {
                $normalized[$id] = null;
                continue;
            }

            $slug = ltrim($slug, '/');
            $slug = Str::slug($slug, '-');

            if ($slug === '' || in_array(strtolower($slug), self::RESERVED_SLUGS, true)) {
                return back()->withErrors([
                    'custom_slugs.' . $id => "The slug '{$rawSlug}' is invalid or reserved.",
                ])->withInput();
            }

            if (in_array($slug, array_filter($normalized), true)) {
                return back()->withErrors([
                    'custom_slugs.' . $id => "Duplicate slug '{$slug}' is not allowed.",
                ])->withInput();
            }

            $normalized[$id] = $slug;
        }

        foreach ($normalized as $id => $slug) {
            PageSlug::where('id', $id)->update(['custom_slug' => $slug]);
        }

        $softwareInputs = $request->input('software_slugs', []);
        $softwareNormalized = [];

        foreach ($softwareInputs as $id => $rawSlug) {
            $slug = trim((string) $rawSlug);
            if ($slug === '') {
                continue;
            }

            $slug = ltrim($slug, '/');
            $slug = Str::slug($slug, '-');

            if ($slug === '' || in_array(strtolower($slug), self::RESERVED_SLUGS, true)) {
                return back()->withErrors([
                    'software_slugs.' . $id => "The product slug '{$rawSlug}' is invalid or reserved.",
                ])->withInput();
            }

            if (in_array($slug, $softwareNormalized, true) || in_array($slug, array_filter($normalized), true)) {
                return back()->withErrors([
                    'software_slugs.' . $id => "Duplicate slug '{$slug}' is not allowed.",
                ])->withInput();
            }

            $softwareNormalized[$id] = $slug;
        }

        foreach ($softwareNormalized as $id => $slug) {
            Software::where('id', $id)->update(['software_slug' => $slug]);
        }

        PageSlug::clearCache();
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return back()->with('success', 'Page & product slugs updated successfully!');
    }
}
