<?php

namespace App\Models\Admin\Client;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'client_category_id', 'company_name', 'website_url', 'company_logo',
        'company_logo_alt', 'description', 'status',
    ];

    public function getLogoUrlAttribute(): string
    {
        return str_starts_with($this->company_logo, 'clients/')
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->company_logo)
            : asset($this->company_logo);
    }

    public function category()
    {
        return $this->belongsTo(ClientCategory::class, 'client_category_id');
    }
}
