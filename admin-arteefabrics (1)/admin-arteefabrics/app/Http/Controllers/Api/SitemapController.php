<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FrontendSitemapService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    protected $sitemapService;

    public function __construct(FrontendSitemapService $sitemapService)
    {
        $this->sitemapService = $sitemapService;
    }

    /**
     * Serve the sitemap XML file
     */
    public function index()
    {
        if (!$this->sitemapService->sitemapExists()) {
            return response()->json([
                'error' => 'Sitemap not found. Please generate it first.',
                'message' => 'Run php artisan sitemap:generate to create the sitemap.'
            ], 404);
        }

        $sitemapPath = $this->sitemapService->getSitemapPath();
        $content = file_get_contents($sitemapPath);

        return response($content, 200, [
            'Content-Type' => 'application/xml',
            'Content-Length' => strlen($content),
        ]);
    }

    /**
     * Get sitemap statistics
     */
    public function stats()
    {
        $stats = $this->sitemapService->getSitemapStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Generate sitemap via API
     */
    public function generate(Request $request)
    {
        try {
            $this->sitemapService->generate();

            $stats = $this->sitemapService->getSitemapStats();

            return response()->json([
                'success' => true,
                'message' => 'Sitemap generated successfully',
                'data' => [
                    'sitemap_url' => $this->sitemapService->getSitemapUrl(),
                    'file_path' => $this->sitemapService->getSitemapPath(),
                    'stats' => $stats
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate sitemap',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sitemap configuration
     */
    public function config()
    {
        $config = config('frontend-sitemap');

        return response()->json([
            'success' => true,
            'data' => [
                'frontend_url' => $config['frontend_url'],
                'static_pages' => array_keys($config['static_pages']),
                'dynamic_models' => array_keys($config['dynamic_models']),
                'excluded_paths' => $config['excluded_paths'],
            ]
        ]);
    }
} 