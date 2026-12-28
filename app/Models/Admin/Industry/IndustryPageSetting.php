<?php

namespace App\Models\Admin\Industry;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class IndustryPageSetting extends Model
{
    public const CACHE_KEY = 'industry_page_data';

    protected $fillable = [
        'eyebrow',
        'hero_title',
        'hero_subtitle',
        'hero_primary_cta_label',
        'hero_primary_cta_url',
        'hero_secondary_cta_label',
        'hero_secondary_cta_url',
        'hero_badge_top_number',
        'hero_badge_top_label',
        'hero_badge_bottom_number',
        'hero_badge_bottom_label',
        'stats',
        'featured_title',
        'featured_subtitle',
        'directory_title',
        'directory_subtitle',
        'groups_title',
        'groups_subtitle',
        'solutions_title',
        'solutions_subtitle',
        'faq_title',
        'cta_title',
        'cta_subtitle',
        'cta_phone',
        'cta_email',
        'cta_address',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'stats' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'eyebrow' => 'Our Prestigious Clients',
            'hero_title' => 'Trusted by 51 organisations across pharma, healthcare and industry',
            'hero_subtitle' => 'From leading pharmaceutical manufacturers and hospitals to industrial groups, these are the organisations that run their business on WEBNS ERP.',
            'hero_primary_cta_label' => 'See all clients',
            'hero_primary_cta_url' => '#featured',
            'hero_secondary_cta_label' => 'Request a Demo',
            'hero_secondary_cta_url' => '#demo',
            'hero_badge_top_number' => '51',
            'hero_badge_top_label' => 'organisations',
            'hero_badge_bottom_number' => '22',
            'hero_badge_bottom_label' => 'pharma companies',
            'stats' => [
                ['number' => '51', 'label' => 'organisations in our client list'],
                ['number' => '22', 'label' => 'pharmaceutical companies'],
                ['number' => '7', 'label' => 'hospitals and diagnostics'],
                ['number' => '20+', 'label' => 'years of ICT experience'],
            ],
            'featured_title' => 'Our Trusted Clients',
            'featured_subtitle' => "Bangladesh's pharmaceutical sector meets 98% of domestic medicine demand and is aiming for \$5 billion in exports. Many of the companies behind that growth run on Steps ERP.",
            'directory_title' => 'Our complete client list',
            'directory_subtitle' => 'Search by name, or filter by sector.',
            'groups_title' => 'Groups that run several companies with us',
            'groups_subtitle' => 'Many of our clients are company groups. These families have multiple entities in our client list.',
            'solutions_title' => 'Solutions built for these sectors',
            'solutions_subtitle' => 'The same team and the same platform, tuned to how each industry works.',
            'faq_title' => 'Questions buyers ask',
            'cta_title' => 'Join the companies that run on Steps ERP',
            'cta_subtitle' => 'Tell us your industry and what you want to fix. We will show you the system, and can connect you with a client in your sector.',
            'cta_phone' => '+88 01988-000800',
            'cta_email' => 'info@webnstech.net',
            'cta_address' => 'Suite #7-B, Level 7, Chandrashila Suvastu Tower, 69/1 Green Road, Panthapath, Dhaka-1205',
            'meta_title' => 'Our Prestigious Clients & Industries | WEBNS Technology Ltd.',
            'meta_description' => '51 organisations trust WEBNS Technology Ltd.: 22 pharmaceutical companies, 7 hospitals and diagnostics, and 22 industrial and group companies.',
        ]);
    }
}
