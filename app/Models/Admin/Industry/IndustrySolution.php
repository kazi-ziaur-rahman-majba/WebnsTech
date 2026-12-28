<?php

namespace App\Models\Admin\Industry;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class IndustrySolution extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'description',
        'url',
        'sort_order',
        'status',
    ];

    protected $casts = [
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
}
