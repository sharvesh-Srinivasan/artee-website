<?php
// app/Http/Controllers/Api/RouteController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use App\Models\Route;
use App\Models\RouteRedirect;
use Illuminate\Support\Facades\Cache;

class RouteController extends Controller
{
    /**
     * Get all active routes for Next.js
     * GET /api/routes
     */
    public function index()
    {
        $routes = Cache::remember('routes:all', 3600, function () {
            return Route::active()
                ->orderBy('display_order')
                ->get()
                ->map(function ($route) {
                    return [
                        'name' => $route->name,
                        'public_url' => $route->public_url,
                        'component_path' => $route->component_path,
                        'route_type' => $route->route_type,
                        'meta' => $route->meta,
                    ];
                });
        });

        return response()->json([
            'success' => true,
            'data' => $routes,
        ]);
    }

    /**
     * Get routes for sitemap
     * GET /api/routes/sitemap
     */

    public function sitemap()
    {
        $routes = Cache::remember('routes:sitemap', 3600, function () {
            $sitemapData = [];

            // 1. Add static routes from database
            $dbRoutes = Route::inSitemap()
                ->orderBy('sitemap_priority', 'desc')
                ->get();

            foreach ($dbRoutes as $route) {
                $sitemapData[] = [
                    'url' => $route->public_url,
                    'priority' => $route->sitemap_priority,
                    'changefreq' => $route->sitemap_changefreq,
                    'lastmod' => $route->updated_at->toIso8601String(),
                ];
            }

            // 2. Get the productDetails route
            $productRoute = Route::where('component_path', 'product-details')->first();

            if ($productRoute) {
                $baseUrl = $productRoute->public_url;
                $priority = $productRoute->sitemap_priority;
                $changefreq = $productRoute->sitemap_changefreq;
                
                // Add all products with parent category slug
                Product::with(['category', 'category.parent'])
                    ->select('id', 'slug', 'category_id', 'updated_at')
                    ->chunk(500, function ($products) use (&$sitemapData, $baseUrl, $priority, $changefreq) {
                        foreach ($products as $product) {
                            $url = $baseUrl;
                            
                            if ($product->category) {
                                // Agar category ke parent ho
                                if ($product->category->parent_id) {
                                    $parentCategory = $product->category->parent;
                                    $url .= '/' . $parentCategory->slug;
                                }
                                
                                $url .= '/' . $product->category->slug;
                            }
                            
                            $url .= '/' . $product->slug;
                            
                            $sitemapData[] = [
                                'url' => $url,
                                'priority' => $priority,
                                'changefreq' => $changefreq,
                                'lastmod' => $product->updated_at->toIso8601String(),
                            ];
                        }
                    });
            }

            // 3. Get shopSubCategoryCollection route - Sirf parent categories ke liye
            $categoryRoute = Route::where('component_path', 'shop-category-collection')->first();

            if ($categoryRoute) {
                $baseUrl = $categoryRoute->public_url;
                $priority = $categoryRoute->sitemap_priority;
                $changefreq = $categoryRoute->sitemap_changefreq;
                
                // Add only parent categories (where parent_id is NULL/0)
                Category::select('id', 'slug', 'parent_id', 'updated_at')
                    ->where('parent_id', 0)
                    ->orWhereNull('parent_id')
                    ->chunk(500, function ($categories) use (&$sitemapData, $baseUrl, $priority, $changefreq) {
                        foreach ($categories as $category) {
                            $url = $baseUrl . '/' . $category->slug;
                            
                            $sitemapData[] = [
                                'url' => $url,
                                'priority' => $priority,
                                'changefreq' => $changefreq,
                                'lastmod' => $category->updated_at->toIso8601String(),
                            ];
                        }
                    });
            }

            // 4. Add blog posts
            $blogRoute = Route::where('component_path', 'blog-detail')->first();

            if ($blogRoute) {
                $baseUrl = $blogRoute->public_url;
                $priority = $blogRoute->sitemap_priority;
                $changefreq = $blogRoute->sitemap_changefreq;
                
                BlogPost::where('status', 'published')
                    ->select('slug', 'updated_at')
                    ->chunk(500, function ($posts) use (&$sitemapData, $baseUrl, $priority, $changefreq) {
                        foreach ($posts as $post) {
                            $sitemapData[] = [
                                'url' => $baseUrl . '/' . $post->slug,
                                'priority' => $priority,
                                'changefreq' => $changefreq,
                                'lastmod' => $post->updated_at->toIso8601String(),
                            ];
                        }
                    });
            }

            return $sitemapData;
        });

        return response()->json([
            'success' => true,
            'data' => $routes,
        ]);
    }

    /**
     * Resolve a specific route
     * GET /api/routes/resolve?path=/blogs
     */
    public function resolve()
    {
        $path = request()->query('path', '/');
        $path = '/' . trim($path, '/');

        // Check for redirect first
        $redirect = RouteRedirect::where('old_url', $path)->first();
        if ($redirect) {
            $redirect->recordHit();
            
            return response()->json([
                'success' => true,
                'type' => 'redirect',
                'redirect_to' => $redirect->new_url,
                'status_code' => $redirect->status_code,
            ]);
        }

        // Find active route
        $route = Route::where('public_url', $path)
            ->where('is_active', true)
            ->first();

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'public_url' => $route->public_url,
                'component_path' => $route->component_path,
                'route_type' => $route->route_type,
                'meta' => $route->meta,
            ],
        ]);
    }
}