<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncProductImagesFromApi extends Command
{
    protected $signature = 'products:sync-images-from-api';
    protected $description = 'Sync product images (hover and gallery) from Magento API for all existing products';

    private $magentoBaseUrl = 'https://arteefabricsandhome.com/rest/V1';
    private $magentoImageBaseUrl = 'https://arteefabricsandhome.com/media/catalog/product/cache/b02fe2ac6e9130cf4d90ffd1a4c1fc85';
    private $bearerToken = 'eyJraWQiOiIxIiwiYWxnIjoiSFMyNTYifQ.eyJ1aWQiOjksInV0eXBpZCI6MiwiaWF0IjoxNzYzODk4NDkwLCJleHAiOjE3NjM5MDIwOTB9.R5zNXAX6jwtDDgDnQHO6xLYolNbUjkJ5rBUDOkhsDwo';

    public function handle()
    {
        $this->info('Starting to sync product images from API...');
        $this->info('====================================');

        $products = Product::all();
        $totalProducts = $products->count();
        $updatedCount = 0;
        $failedCount = 0;
        $counter = 1;

        // Create log file
        $logFile = storage_path('logs/image_sync.log');
        file_put_contents($logFile, "Image Sync Started at " . now() . "\n\n");

        foreach ($products as $product) {
            try {
                // Fetch product from API using SKU
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->bearerToken,
                ])->timeout(30)->get(
                    $this->magentoBaseUrl . '/products/' . urlencode($product->sku)
                );

                if ($response->successful()) {
                    $apiProduct = $response->json();

                    // Get hover image (position 1) - skip if already exists
                    if (!empty($apiProduct['media_gallery_entries']) && isset($apiProduct['media_gallery_entries'][1])) {
                        if ($product->img_hover_media_id === null) {
                            $hoverImageUrl = $this->buildImageUrl($apiProduct['media_gallery_entries'][1]['file']);
                            if ($hoverImageUrl) {
                                $hoverMediaId = $this->uploadImageToBunny($hoverImageUrl, $product->sku . '-hover');
                                if ($hoverMediaId) {
                                    $product->update(['img_hover_media_id' => $hoverMediaId]);
                                    $logMessage = "[$counter/$totalProducts] ✓ Hover image synced: {$product->sku}";
                                    $this->info($logMessage);
                                    file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
                                }
                            }
                        } else {
                            $logMessage = "[$counter/$totalProducts] ⊘ Hover image already exists: {$product->sku}";
                            $this->line($logMessage);
                            file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
                        }
                    }

                    // Sync gallery images (position 2+) - skip if already exist
                    $existingGalleryCount = \App\Models\ProductImage::where('product_id', $product->id)->count();
                    if (!empty($apiProduct['media_gallery_entries']) && $existingGalleryCount === 0) {
                        $this->syncGalleryImages($product->id, $apiProduct['media_gallery_entries'], $product->sku);
                    } elseif ($existingGalleryCount > 0) {
                        $logMessage = "[$counter/$totalProducts] ⊘ Gallery images already synced: {$product->sku} ($existingGalleryCount images)";
                        $this->line($logMessage);
                        file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
                    }

                    $updatedCount++;

                } else {
                    $failedCount++;
                    $logMessage = "[$counter/$totalProducts] ✗ API Error ({$response->status()}): {$product->sku}";
                    $this->warn($logMessage);
                    file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
                }

            } catch (\Exception $e) {
                $failedCount++;
                $logMessage = "[$counter/$totalProducts] ✗ Exception: {$product->sku} - " . $e->getMessage();
                $this->error($logMessage);
                file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
            }

            // Progress
            $percentage = round(($counter / $totalProducts) * 100, 2);
            $this->line("Progress: $percentage% ($counter/$totalProducts)");

            // Small delay
            usleep(100000);
            $counter++;
        }

        // Final summary
        $this->newLine();
        $this->info("====== Image Sync Complete ======");
        $this->info("Total Products: $totalProducts");
        $this->info("✓ Updated: $updatedCount");
        $this->info("✗ Failed: $failedCount");
        $this->info("====================================");
        $this->info("Log file: storage/logs/image_sync.log");

        $summary = "\n\n====== Complete ======\nTotal: $totalProducts | Updated: $updatedCount | Failed: $failedCount\nFinished at: " . now();
        file_put_contents($logFile, $summary . "\n", FILE_APPEND);

        return 0;
    }

    /**
     * Build complete image URL
     */
    private function buildImageUrl($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }
        $imagePath = ltrim($imagePath, '/');
        return $this->magentoImageBaseUrl . '/' . $imagePath;
    }

    /**
     * Upload image to Bunny CDN
     */
    private function uploadImageToBunny($imageUrl, $name)
    {
        try {
            $imageResponse = Http::timeout(30)->get($imageUrl);
            if (!$imageResponse->successful()) {
                \Log::error('Failed to download image: ' . $imageUrl);
                return null;
            }

            // Get file extension
            $urlPath = parse_url($imageUrl, PHP_URL_PATH);
            $extension = pathinfo($urlPath, PATHINFO_EXTENSION);
            if (empty($extension)) {
                $extension = 'jpg';
            }

            // Create temp file
            $tempFileName = uniqid('product_') . '.' . $extension;
            $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $tempFileName;
            file_put_contents($tempPath, $imageResponse->body());

            // Upload to Bunny
            $client = new \Bunny\Storage\Client(
                env('BUNNY_API_KEY'),
                env('BUNNY_STORAGE_ZONE'),
                env('BUNNY_STORAGE_REGION', 'de')
            );

            $bunnyPath = '/products/' . $tempFileName;
            $client->upload($tempPath, $bunnyPath);

            // Build CDN URL
            $cdnUrl = rtrim(env('BUNNY_CDN_URL'), '/') . $bunnyPath;

            // Save to media table
            $media = Media::create([
                'name' => $name,
                'file_name' => $tempFileName,
                'mime_type' => 'image/jpeg',
                'disk' => 'bunnycdn',
                'size' => strlen($imageResponse->body()),
                'custom_properties' => json_encode([
                    'cdn_url' => $cdnUrl,
                    'original_url' => $imageUrl,
                    'upload_date' => now()->format('Y-m-d H:i:s'),
                    'file_type' => 'image',
                ]),
            ]);

            // Clean up
            @unlink($tempPath);

            return $media->id;

        } catch (\Exception $e) {
            \Log::error('Image upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Sync gallery images (position 2+)
     */
    private function syncGalleryImages($productId, $mediaGallery, $sku)
    {
        try {
            // Delete old product images
            ProductImage::where('product_id', $productId)->delete();

            // Start from position 2 (skip 0 and 1)
            foreach ($mediaGallery as $index => $entry) {
                if ($index < 2) {
                    continue;
                }

                try {
                    $imageUrl = $this->buildImageUrl($entry['file']);
                    $mediaId = $this->uploadImageToBunny($imageUrl, $sku . '-gallery-' . $index);

                    if ($mediaId) {
                        ProductImage::create([
                            'product_id' => $productId,
                            'media_id' => $mediaId,
                            'image_alt' => $entry['label'] ?? '',
                        ]);
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        } catch (\Exception $e) {
            \Log::error('Product images sync failed for SKU ' . $sku . ': ' . $e->getMessage());
        }
    }
}