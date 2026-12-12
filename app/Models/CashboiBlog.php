<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashboiBlog extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'author',
        'image',
        'alt',
        'short_description',
        'description',
        'reading_minutes',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'reading_minutes' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(CashboiBlogCategory::class, 'category_id');
    }
}
