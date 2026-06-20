<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncProductOldPrice extends Command
{
    protected $signature = 'products:sync-old-price';
    protected $description = 'Sync old_price from special_price of Magento API for all products';

    private $magentoBaseUrl = 'https://arteefabricsandhome.com/rest/V1';
    private $bearerToken = 'eyJraWQiOiIxIiwiYWxnIjoiSFMyNTYifQ.eyJ1aWQiOjksInV0eXBpZCI6MiwiaWF0IjoxNzY0MjcyMzg5LCJleHAiOjE3NjQyNzU5ODl9.yiZBEaKPr3msirqN6Ygd1CnK0GfVmoPuZZdBN0RgKYc';

    public function handle()
    {
        $this->info('Starting to sync old_price from special_price...');
        $this->info('====================================');

        $products = Product::all();
        $totalProducts = $products->count();
        $updatedCount = 0;
        $skippedCount = 0;
        $failedCount = 0;
        $counter = 1;

        // Create log file
        $logFile = storage_path('logs/old_price_sync.log');
        file_put_contents($logFile, "Old Price Sync Started at " . now() . "\n\n");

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

                    // Check if special_price exists in custom_attributes
                    $specialPrice = $this->getAttributeValue($apiProduct['custom_attributes'], 'special_price');

                    if (!empty($specialPrice) && $specialPrice > 0) {
                        // Convert to float
                        $oldPrice = floatval($specialPrice);

                        // Update product with old_price
                        $product->update(['old_price' => $oldPrice]);
                        
                        $updatedCount++;
                        $logMessage = "[$counter/$totalProducts] ✓ Updated: {$product->sku} | old_price: {$oldPrice}";
                        $this->info($logMessage);
                        file_put_contents($logFile, $logMessage . "\n", FILE_APPEND);

                    } else {
                        $skippedCount++;
                        $logMessage = "[$counter/$totalProducts] ⊘ No special_price found: {$product->sku}";
                        $this->line($logMessage);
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

            // Small delay to avoid API throttling
            usleep(100000);
            $counter++;
        }

        // Final summary
        $this->newLine();
        $this->info("====== Old Price Sync Complete ======");
        $this->info("Total Products: $totalProducts");
        $this->info("✓ Updated: $updatedCount");
        $this->info("⊘ Skipped: $skippedCount");
        $this->info("✗ Failed: $failedCount");
        $this->info("====================================");
        $this->info("Log file: storage/logs/old_price_sync.log");

        $summary = "\n\n====== Complete ======\nTotal: $totalProducts | Updated: $updatedCount | Skipped: $skippedCount | Failed: $failedCount\nFinished at: " . now();
        file_put_contents($logFile, $summary . "\n", FILE_APPEND);

        return 0;
    }

    /**
     * Helper function to get attribute value from custom_attributes array
     */
    private function getAttributeValue($customAttributes, $attributeCode)
    {
        if (empty($customAttributes)) {
            return null;
        }

        foreach ($customAttributes as $attribute) {
            if ($attribute['attribute_code'] === $attributeCode) {
                return $attribute['value'];
            }
        }

        return null;
    }
}