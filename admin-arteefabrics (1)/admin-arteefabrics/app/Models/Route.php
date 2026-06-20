<?php
// app/Models/Route.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Route extends Model
{
    protected $fillable = [
        'name',
        'public_url',
        'component_path',
        'route_type',
        'include_in_sitemap',
        'sitemap_priority',
        'sitemap_changefreq',
        'is_active',
        'display_order',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'is_active' => 'boolean',
        'include_in_sitemap' => 'boolean',
        'sitemap_priority' => 'decimal:1',
    ];

    public function redirects()
    {
        return $this->hasMany(RouteRedirect::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInSitemap($query)
    {
        return $query->where('include_in_sitemap', true)
                     ->where('is_active', true);
    }

    // Clear cache when route changes
    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('routes:all');
            Cache::forget('routes:sitemap');
        });

        static::deleted(function () {
            Cache::forget('routes:all');
            Cache::forget('routes:sitemap');
        });
    }
}