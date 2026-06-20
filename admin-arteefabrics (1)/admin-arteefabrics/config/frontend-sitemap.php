<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Frontend Sitemap Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration file contains settings for generating sitemaps
    | specifically for your React frontend application.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Frontend URL
    |--------------------------------------------------------------------------
    |
    | The base URL of your React frontend application.
    | This should be different from your Laravel backend URL.
    |
    */
    'frontend_url' => env('APP_FRONTEND_URL', 'https://arteefabrics.xyz'),

    /*
    |--------------------------------------------------------------------------
    | Static Pages
    |--------------------------------------------------------------------------
    |
    | Define static pages that should be included in the sitemap.
    | These are pages that don't change frequently.
    |
    */
    'static_pages' => [
        '/' => [
            'priority' => 1.0,
            'change_frequency' => 'daily',
            'description' => 'Homepage'
        ],
        '/about-us' => [
            'priority' => 0.7,
            'change_frequency' => 'monthly',
            'description' => 'About Us page'
        ],
        '/contact' => [
            'priority' => 0.7,
            'change_frequency' => 'monthly',
            'description' => 'Contact page'
        ],
        '/login' => [
            'priority' => 0.3,
            'change_frequency' => 'yearly',
            'description' => 'Login page'
        ],
        '/register' => [
            'priority' => 0.3,
            'change_frequency' => 'yearly',
            'description' => 'Registration page'
        ],
        '/term-of-use' => [
            'priority' => 0.3,
            'change_frequency' => 'yearly',
            'description' => 'Terms of Use page'
        ],
        '/privacy-policy' => [
            'priority' => 0.3,
            'change_frequency' => 'yearly',
            'description' => 'Privacy Policy page'
        ],
        '/products' => [
            'priority' => 0.9,
            'change_frequency' => 'daily',
            'description' => 'Products listing page'
        ],
        '/categories' => [
            'priority' => 0.8,
            'change_frequency' => 'weekly',
            'description' => 'Categories listing page'
        ],
        '/blog' => [
            'priority' => 0.7,
            'change_frequency' => 'weekly',
            'description' => 'Blog listing page'
        ],
        '/cart' => [
            'priority' => 0.5,
            'change_frequency' => 'daily',
            'description' => 'Shopping cart page'
        ],
        '/checkout' => [
            'priority' => 0.6,
            'change_frequency' => 'daily',
            'description' => 'Checkout page'
        ],
        '/account' => [
            'priority' => 0.4,
            'change_frequency' => 'monthly',
            'description' => 'User account page'
        ],
        '/wishlist' => [
            'priority' => 0.4,
            'change_frequency' => 'daily',
            'description' => 'Wishlist page'
        ],
        '/search' => [
            'priority' => 0.6,
            'change_frequency' => 'daily',
            'description' => 'Search page'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dynamic Content Models
    |--------------------------------------------------------------------------
    |
    | Define which models should be included in the sitemap and their
    | corresponding frontend routes.
    |
    */
    'dynamic_models' => [
        'App\Models\Product' => [
            'route' => '/product/{slug}',
            'priority' => 0.8,
            'change_frequency' => 'weekly',
            'slug_field' => 'slug',
            'last_modified_field' => 'updated_at'
        ],
        'App\Models\Category' => [
            'route' => '/category/{slug}',
            'priority' => 0.8,
            'change_frequency' => 'weekly',
            'slug_field' => 'slug',
            'last_modified_field' => 'updated_at'
        ],
        'App\Models\Page' => [
            'route' => '/{slug}',
            'priority' => 0.6,
            'change_frequency' => 'monthly',
            'slug_field' => 'slug',
            'last_modified_field' => 'updated_at'
        ],
        'App\Models\BlogPost' => [
            'route' => '/blog/{slug}',
            'priority' => 0.7,
            'change_frequency' => 'weekly',
            'slug_field' => 'slug',
            'last_modified_field' => 'updated_at'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sitemap Output Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for sitemap file generation.
    |
    */
    'output' => [
        'file_path' => public_path('sitemap.xml'),
        'max_urls_per_sitemap' => 50000, // Google's limit
        'compress' => false, // Set to true to create .xml.gz files
    ],

    /*
    |--------------------------------------------------------------------------
    | Excluded Paths
    |--------------------------------------------------------------------------
    |
    | Paths that should be excluded from the sitemap.
    | These are typically admin, API, or private pages.
    |
    */
    'excluded_paths' => [
        '/admin',
        '/api',
        '/backend',
        '/dashboard',
        '/_next',
        '/static',
        '/assets',
        '/images',
        '/css',
        '/js',
        '/fonts',
    ],

    /*
    |--------------------------------------------------------------------------
    | Crawler Settings
    |--------------------------------------------------------------------------
    |
    | Settings for the sitemap crawler if you want to crawl your frontend.
    |
    */
    'crawler' => [
        'enabled' => false, // Set to true if you want to crawl your frontend
        'respect_robots_txt' => true,
        'maximum_crawl_count' => 1000,
        'execute_javascript' => false, // Set to true if your React app needs JS to render
    ],
]; 