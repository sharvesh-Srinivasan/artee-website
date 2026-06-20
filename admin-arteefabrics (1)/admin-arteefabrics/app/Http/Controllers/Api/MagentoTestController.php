<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SyncProductsJob;
use Illuminate\Http\Request;

class MagentoTestController extends Controller
{
    /**
     * Start product sync in background
     */
    public function syncProducts(Request $request)
    {
        try {
            $pageSize = $request->query('page_size', 50); // Smaller batches
            $startPage = $request->query('start_page', 1);

            // Dispatch first job
            SyncProductsJob::dispatch($startPage, $pageSize);

            return response()->json([
                'status' => 'success',
                'message' => 'Product sync started in background',
                'page_size' => $pageSize,
                'start_page' => $startPage,
                'info' => 'Check logs or database for progress. Queue worker must be running.',
                'next_steps' => [
                    'Run queue worker: php artisan queue:work',
                    'Check logs: tail -f storage/logs/laravel.log',
                    'Monitor database: SELECT COUNT(*) FROM products;'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to start sync',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check sync progress
     */
    public function syncProgress(Request $request)
    {
        try {
            $totalProducts = \App\Models\Product::count();
            $totalMedia = \App\Models\Media::count();
            $totalImages = \App\Models\ProductImage::count();

            return response()->json([
                'status' => 'success',
                'progress' => [
                    'products' => $totalProducts,
                    'media_files' => $totalMedia,
                    'product_images' => $totalImages,
                ],
                'message' => 'Sync in progress'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error checking progress',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}