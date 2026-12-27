<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PageSeo extends Model
{
    use HasFactory;

    public const ROBOTS_OPTIONS = [
        'index, follow',
        'noindex, follow',
        'index, nofollow',
        'noindex, nofollow',
    ];

    protected $fillable = [
        'page_name',
        'route_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots',
        'og_title',
        'og_description',
        'status',
    ];

    /**
     * Find the active SEO entry for a request.
     *
     * The "route_name" column holds either a Laravel route name (e.g. "home.product")
     * or a URL path starting with "/" (e.g. "/software/detail/protekta").
     * An exact path match wins over a route-name match, so a single slug page
     * can override the SEO of its shared route.
     */
    public static function forRequest(Request $request): ?self
    {
        $path = '/'.ltrim($request->path(), '/');
        $routeName = $request->route()?->getName();

        // Keep the stored software key usable across both current URL formats.
        $productKey = $request->routeIs('home.software.single', 'home.product.landing')
            ? self::softwareKey($request->route('software_slug'))
            : null;
        $keys = array_values(array_unique(array_filter([rawurldecode($path), $path, $productKey, $routeName])));

        return static::query()
            ->where('status', 1)
            ->whereIn('route_name', $keys)
            ->get()
            ->sortBy(fn (self $seo) => array_search($seo->route_name, $keys, true))
            ->first();
    }

    /** Validation rules for the SEO fields in admin forms (resources/views/admin/include/seo-fields.blade.php). */
    public const FIELD_RULES = [
        'meta_title' => 'nullable|string|max:255',
        'meta_description' => 'nullable|string|max:1000',
    ];

    /** Key of a software detail page (route home.software.single). */
    public static function softwareKey(string $slug): string
    {
        return '/software/detail/'.$slug;
    }

    /** SEO entry for a page key, or an empty one for the form. */
    public static function forKey(string $key): self
    {
        return static::firstWhere('route_name', $key) ?? new static();
    }

    /**
     * Save the meta title/description of a page from an admin form.
     * Both fields empty removes the entry, so the page falls back to its default title.
     */
    public static function saveFor(string $key, string $pageName, ?string $metaTitle, ?string $metaDescription): void
    {
        if (blank($metaTitle) && blank($metaDescription)) {
            static::where('route_name', $key)->delete();

            return;
        }

        static::updateOrCreate(['route_name' => $key], [
            'page_name' => $pageName,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'status' => 1,
        ]);
    }

    /** Move a page's SEO to a new key, e.g. after its slug changed. */
    public static function rekey(string $oldKey, string $newKey): void
    {
        if ($oldKey === $newKey) {
            return;
        }

        static::where('route_name', $newKey)->delete();
        static::where('route_name', $oldKey)->update(['route_name' => $newKey]);
    }

    /**
     * Data shared with the front end. Empty fields are dropped.
     *
     * @return array<string, string>
     */
    public function toMeta(): array
    {
        return array_filter([
            'title' => $this->meta_title,
            'description' => $this->meta_description,
            'keywords' => $this->meta_keywords,
            'robots' => $this->meta_robots,
            'og_title' => $this->og_title ?: $this->meta_title,
            'og_description' => $this->og_description ?: $this->meta_description,
        ], fn ($value) => filled($value));
    }
}
