<?php

namespace App\Models\Admin\Blog;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'alt', 'language', 'category_id', 'meta_title',
        'meta_description', 'short_description', 'description', 'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class)->as('tags');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
