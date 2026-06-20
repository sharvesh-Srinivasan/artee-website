<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class UpdateCategoryIdsFromApi extends Command
{
    protected $signature = 'products:update-categories-from-api';
    protected $description = 'Update all products with correct category IDs from Magento API';

    private $magentoBaseUrl = 'https://arteefabricsandhome.com/rest/V1';
    private $bearerToken = 'eyJraWQiOiIxIiwiYWxnIjoiSFMyNTYifQ.eyJ1aWQiOjksInV0eXBpZCI6MiwiaWF0IjoxNzYzODc4NDM1LCJleHAiOjE3NjM4ODIwMzV9.AnkQqylIo7CncqK5wKQCAyuTgALIrNifbz-hcVPfPao';

    public function handle()
    {
        $this->info('Updating product category IDs from API...');
        $this->info('====================================');

        $products = Product::all();
        $totalProducts = $products->count();
        $updatedCount = 0;
        $failedCount = 0;
        $counter = 1;

        // Create log file
        $logFile = storage_path('logs/category_update_api.log');
        file_put_contents($logFile, "Category Update from API Started at " . now() . "\n\n");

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

                    // Extract category IDs from extension_attributes
                    $categoryIds = [];
                    if (!empty($apiProduct['extension_attributes']['category_links'])) {
                        foreach ($apiProduct['extension_attributes']['category_links'] as $link) {
                            $categoryIds[] = (int)$link['category_id'];
                        }
                    }

                    // Update product with category IDs
                    if (!empty($categoryIds)) {
                        $product->update([
                            'category_id' => json_encode($categoryIds)
                        ]);
                        $updatedCount++;
                        
                        $logMessage = "[$counter/$totalProducts] ✓ {$product->sku} - Categories: " . implode(', ', $categoryIds);
                        $this->info($logMessage);
                        file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
                    } else {
                        $failedCount++;
                        $logMessage = "[$counter/$totalProducts] ✗ No categories: {$product->sku}";
                        $this->warn($logMessage);
                        file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);
                    }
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
        $this->info("====== Update Complete ======");
        $this->info("Total Products: $totalProducts");
        $this->info("✓ Updated: $updatedCount");
        $this->info("✗ Failed: $failedCount");
        $this->info("====================================");
        $this->info("Log file: storage/logs/category_update_api.log");

        $summary = "\n\n====== Complete ======\nTotal: $totalProducts | Updated: $updatedCount | Failed: $failedCount\nFinished at: " . now();
        file_put_contents($logFile, $summary . "\n", FILE_APPEND);

        return 0;
    }
}