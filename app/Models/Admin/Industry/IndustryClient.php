<?php

namespace App\Models\Admin\Industry;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class IndustryClient extends Model
{
    public const SECTORS = [
        'pharma' => 'Pharmaceuticals',
        'hosp' => 'Hospitals & Diagnostics',
        'other' => 'Industry & Others',
    ];

    protected $fillable = [
        'name',
        'short_name',
        'monogram',
        'sector_slug',
        'sector_label',
        'logo_path',
        'website_url',
        'is_featured',
        'is_hero_showcase',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_hero_showcase' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $client) {
            if (blank($client->monogram) && filled($client->name)) {
                $client->monogram = self::makeMonogram($client->name);
            }
            if (blank($client->sector_label) && isset(self::SECTORS[$client->sector_slug])) {
                $client->sector_label = self::SECTORS[$client->sector_slug];
            }
        });

        static::saved(fn () => Cache::forget(IndustryPageSetting::CACHE_KEY));
        static::deleted(fn () => Cache::forget(IndustryPageSetting::CACHE_KEY));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (blank($this->logo_path)) {
            return null;
        }

        if (str_starts_with($this->logo_path, 'http://') || str_starts_with($this->logo_path, 'https://')) {
            return $this->logo_path;
        }

        if (str_starts_with($this->logo_path, 'industry-clients/')) {
            return asset('storage/' . ltrim($this->logo_path, '/'));
        }

        return asset($this->logo_path);
    }

    public function getDisplayShortNameAttribute(): string
    {
        return filled($this->short_name) ? $this->short_name : $this->name;
    }

    public static function makeMonogram(string $name): string
    {
        $words = preg_split('/[\s&()\-]+/', trim($name)) ?: [];
        $letters = '';
        foreach ($words as $word) {
            if ($word !== '') {
                $letters .= mb_strtoupper(mb_substr($word, 0, 1));
            }
            if (mb_strlen($letters) >= 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'CL';
    }
}
