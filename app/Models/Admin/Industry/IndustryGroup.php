<?php

namespace App\Models\Admin\Industry;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class IndustryGroup extends Model
{
    protected $fillable = [
        'name',
        'subtitle',
        'logo_path',
        'website_url',
        'entities',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'entities' => 'array',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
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

        if (str_starts_with($this->logo_path, 'industry-groups/')) {
            return asset('storage/' . ltrim($this->logo_path, '/'));
        }

        return asset($this->logo_path);
    }

    public function getDisplaySubtitleAttribute(): string
    {
        if (filled($this->subtitle)) {
            return $this->subtitle;
        }

        $count = is_array($this->entities) ? count($this->entities) : 0;

        return $count.' '.($count === 1 ? 'entity' : 'entities').' in our client list';
    }
}
