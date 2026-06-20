<?php
// app/Services/FrontendSitemapService.php

namespace App\Services;

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Support\Facades\Log;
use App\Models\Route;
use App\Models\Product;
use App\Models\Category;
use App\Models\BlogPost;

class FrontendSitemapService
{
    protected $config;
    protected $frontendUrl;

    public function __construct()
    {
        $this->config = config('frontend-sitemap');
        $this->frontendUrl = $this->config['frontend_url'];
    }

    public function generate()
    {
        try {
            $sitemap = Sitemap::create();

            // Add routes from database
            $this->addRoutesFromDatabase($sitemap);

            // Add dynamic content (products, categories, blogs)
            $this->addDynamicContent($sitemap);

            // Write to file
            $sitemap->writeToFile($this->config['output']['file_path']);

            Log::info('Sitemap generated successfully');

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to generate sitemap', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Add routes from database
     */
    protected function addRoutesFromDatabase(Sitemap $sitemap)
    {
        Route::inSitemap()
            ->orderBy('sitemap_priority', 'desc')
            ->chunk(100, function ($routes) use ($sitemap) {
                foreach ($routes as $route) {
                    $fullUrl = rtrim($this->frontendUrl, '/') . $route->public_url;
                    
                    $sitemap->add(
                        Url::create($fullUrl)
                            ->setLastModificationDate($route->updated_at)
                            ->setChangeFrequency($this->getChangeFrequency($route->sitemap_changefreq))
                            ->setPriority($route->sitemap_priority)
                    );
                }
            });
    }

    /**
     * Add dynamic content (products, categories, blog posts)
     */
    protected function addDynamicContent(Sitemap $sitemap)
    {
        // Get blog route from database
        $blogRoute = Route::where('name', 'blog')->first();
        $blogBaseUrl = $blogRoute ? $blogRoute->public_url : '/blogs';

        // Add blog posts
        BlogPost::where('status', 'published')
            ->select('slug', 'updated_at')
            ->chunk(500, function ($posts) use ($sitemap, $blogBaseUrl) {
                foreach ($posts as $post) {
                    $fullUrl = rtrim($this->frontendUrl, '/') . $blogBaseUrl . '/' . $post->slug;
                    
                    $sitemap->add(
                        Url::create($fullUrl)
                            ->setLastModificationDate($post->updated_at)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                            ->setPriority(0.7)
                    );
                }
            });

        // Get product route
        $productRoute = Route::where('name', 'products')->first();
        $productBaseUrl = $productRoute ? $productRoute->public_url : '/products';

        // Add products
        Product::select('slug', 'updated_at')
            ->chunk(500, function ($products) use ($sitemap, $productBaseUrl) {
                foreach ($products as $product) {
                    $fullUrl = rtrim($this->frontendUrl, '/') . $productBaseUrl . '/' . $product->slug;
                    
                    $sitemap->add(
                        Url::create($fullUrl)
                            ->setLastModificationDate($product->updated_at)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                            ->setPriority(0.8)
                    );
                }
            });

        // Get category route
        $categoryRoute = Route::where('name', 'categories')->first();
        $categoryBaseUrl = $categoryRoute ? $categoryRoute->public_url : '/categories';

        // Add categories
        Category::select('slug', 'updated_at')
            ->chunk(500, function ($categories) use ($sitemap, $categoryBaseUrl) {
                foreach ($categories as $category) {
                    $fullUrl = rtrim($this->frontendUrl, '/') . $categoryBaseUrl . '/' . $category->slug;
                    
                    $sitemap->add(
                        Url::create($fullUrl)
                            ->setLastModificationDate($category->updated_at)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                            ->setPriority(0.8)
                    );
                }
            });
    }

    protected function getChangeFrequency(string $frequency): string
    {
        $frequencies = [
            'always' => Url::CHANGE_FREQUENCY_ALWAYS,
            'hourly' => Url::CHANGE_FREQUENCY_HOURLY,
            'daily' => Url::CHANGE_FREQUENCY_DAILY,
            'weekly' => Url::CHANGE_FREQUENCY_WEEKLY,
            'monthly' => Url::CHANGE_FREQUENCY_MONTHLY,
            'yearly' => Url::CHANGE_FREQUENCY_YEARLY,
            'never' => Url::CHANGE_FREQUENCY_NEVER,
        ];

        return $frequencies[$frequency] ?? Url::CHANGE_FREQUENCY_MONTHLY;
    }

    public function getSitemapStats(): array
    {
        $filePath = $this->config['output']['file_path'];
        
        if (!file_exists($filePath)) {
            return [
                'exists' => false,
                'url_count' => 0,
                'file_size' => 0,
                'last_modified' => null,
            ];
        }

        $content = file_get_contents($filePath);
        $urlCount = substr_count($content, '<url>');

        return [
            'exists' => true,
            'url_count' => $urlCount,
            'file_size' => filesize($filePath),
            'last_modified' => \Carbon\Carbon::createFromTimestamp(filemtime($filePath)),
            'frontend_url' => $this->frontendUrl,
        ];
    }
}