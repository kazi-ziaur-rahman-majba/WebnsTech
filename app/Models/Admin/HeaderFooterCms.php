<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class HeaderFooterCms extends Model
{
    use HasFactory;

    protected $table = 'header_footer_cms';

    protected $guarded = ['id'];

    private static ?self $cached = null;

    /**
     * Get the cached Header & Footer CMS settings, or a default instance.
     */
    public static function getSettings(): self
    {
        if (self::$cached !== null) {
            return self::$cached;
        }

        return self::$cached = Cache::rememberForever('header_footer_cms_settings', function () {
            if (! Schema::hasTable('header_footer_cms')) {
                return new self();
            }

            return self::first() ?? new self();
        });
    }

    public static function clearCache(): void
    {
        self::$cached = null;
        Cache::forget('header_footer_cms_settings');
    }
}
