<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PageSlug extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_name',
        'page_label',
        'default_slug',
        'custom_slug',
    ];

    public const CACHE_KEY = 'page_slugs_map';

    /**
     * Get the active slug for a given route name, falling back to $default.
     */
    public static function getSlug(string $routeName, string $default): string
    {
        try {
            $map = Cache::rememberForever(self::CACHE_KEY, function () {
                if (! Schema::hasTable('page_slugs')) {
                    return [];
                }

                return self::query()
                    ->pluck('custom_slug', 'route_name')
                    ->toArray();
            });

            $custom = $map[$routeName] ?? null;
            if (is_string($custom) && trim($custom) !== '') {
                return ltrim(trim($custom), '/');
            }
        } catch (\Throwable $e) {
            // Fallback safely during migrations/bootstrap if DB is unavailable
        }

        return ltrim($default, '/');
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Ensure all configurable menu pages exist in the database.
     */
    public static function syncDefaults(): void
    {
        $defaults = [
            ['route_name' => 'about',           'page_label' => 'About Us',     'default_slug' => 'about-webns-technology-ltd'],
            ['route_name' => 'home.product',    'page_label' => 'Softwares',    'default_slug' => 'softwares'],
            ['route_name' => 'home.industries', 'page_label' => 'Industry',     'default_slug' => 'industries'],
            ['route_name' => 'home.blog',       'page_label' => 'Blog',         'default_slug' => 'blog'],
            ['route_name' => 'contact',         'page_label' => 'Contact',      'default_slug' => 'contact'],
            ['route_name' => 'career',          'page_label' => 'Career',       'default_slug' => 'career'],
            ['route_name' => 'demo.request',    'page_label' => 'Book a Demo',  'default_slug' => 'demo-request'],
            ['route_name' => 'home.service',    'page_label' => 'Service',      'default_slug' => 'service'],
            ['route_name' => 'cashboi.home',    'page_label' => 'CashBoi',      'default_slug' => 'cashBoi'],
        ];

        foreach ($defaults as $item) {
            self::updateOrCreate(
                ['route_name' => $item['route_name']],
                ['page_label' => $item['page_label'], 'default_slug' => $item['default_slug']]
            );
        }
    }
}
