<?php
// database/seeders/RouteSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    public function run()
    {
        $routes = [
            [
                'name' => 'home',
                'public_url' => '/',
                'component_path' => 'home',
                'route_type' => 'static',
                'include_in_sitemap' => true,
                'sitemap_priority' => 1.0,
                'sitemap_changefreq' => 'daily',
                'display_order' => 1,
                'meta' => [
                    'title' => 'Artee Fabrics & Home',
                    'description' => 'Premium fabrics and home decor',
                ],
            ],
            [
                'name' => 'blog',
                'public_url' => '/blogs',
                'component_path' => 'blog-list',
                'route_type' => 'listing',
                'include_in_sitemap' => true,
                'sitemap_priority' => 0.8,
                'sitemap_changefreq' => 'weekly',
                'display_order' => 2,
                'meta' => [
                    'title' => 'Blog - Artee Fabrics',
                    'description' => 'Latest news and articles',
                ],
            ],
            [
                'name' => 'shop',
                'public_url' => '/shop',
                'component_path' => 'shop',
                'route_type' => 'static',
                'include_in_sitemap' => true,
                'sitemap_priority' => 0.9,
                'sitemap_changefreq' => 'daily',
                'display_order' => 3,
            ],
            [
                'name' => 'products',
                'public_url' => '/products',
                'component_path' => 'products',
                'route_type' => 'listing',
                'include_in_sitemap' => true,
                'sitemap_priority' => 0.9,
                'sitemap_changefreq' => 'daily',
                'display_order' => 4,
            ],
            [
                'name' => 'categories',
                'public_url' => '/categories',
                'component_path' => 'categories',
                'route_type' => 'listing',
                'include_in_sitemap' => true,
                'sitemap_priority' => 0.8,
                'sitemap_changefreq' => 'weekly',
                'display_order' => 5,
            ],
            [
                'name' => 'about',
                'public_url' => '/about-us',
                'component_path' => 'about-us',
                'route_type' => 'static',
                'include_in_sitemap' => true,
                'sitemap_priority' => 0.7,
                'sitemap_changefreq' => 'monthly',
                'display_order' => 6,
            ],
            [
                'name' => 'contact',
                'public_url' => '/contact',
                'component_path' => 'contact-02',
                'route_type' => 'static',
                'include_in_sitemap' => true,
                'sitemap_priority' => 0.7,
                'sitemap_changefreq' => 'monthly',
                'display_order' => 7,
            ],
        ];

        foreach ($routes as $route) {
            Route::create($route);
        }
    }
}