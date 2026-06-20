<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Media;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Bunny\Storage\Client as BunnyClient;

class SyncProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $magentoBaseUrl = 'https://arteefabricsandhome.com/rest/V1';
    private $magentoImageBaseUrl = 'https://arteefabricsandhome.com/media/catalog/product/cache/b02fe2ac6e9130cf4d90ffd1a4c1fc85';
    private $bearerToken = 'eyJraWQiOiIxIiwiYWxnIjoiSFMyNTYifQ.eyJ1aWQiOjksInV0eXBpZCI6MiwiaWF0IjoxNzYzODIwNzk3LCJleHAiOjE3NjM4MjQzOTd9.yW1u_2BErlgtHv_nkJATehs3IxtGbubnmpLkUlP4tvo';

    public $timeout = 3600; // 1 hour timeout
    public $tries = 3;
    public $backoff = [10, 60, 300]; // Retry delays

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $page = 1,
        public int $pageSize = 50
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $url = $this->magentoBaseUrl . '/products?' . http_build_query([
                'searchCriteria[pageSize]' => $this->pageSize,
                'searchCriteria[currentPage]' => $this->page,
            ]);

            // Try without token first
            $response = Http::timeout(60)->get($url);
            
            if ($response->status() === 401) {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->bearerToken,
                ])->timeout(60)->get($url);
            }

            if (!$response->successful()) {
                $this->fail(new \Exception('Failed to fetch products: ' . $response->status()));
                return;
            }

            $data = $response->json();
            $items = $data['items'] ?? [];

            foreach ($items as $item) {
                try {
                    // Skip if product already exists (for resume functionality)
                    if (Product::find($item['id'])) {
                        \Log::info('Skipping already synced product ID: ' . $item['id'] . ' SKU: ' . $item['sku']);
                        continue;
                    }

                    $this->syncSingleProduct($item);
                    // Add small delay to avoid hammering
                    usleep(100000); // 100ms delay
                } catch (\Exception $e) {
                    \Log::error('Product sync failed for ' . ($item['sku'] ?? 'unknown') . ': ' . $e->getMessage());
                    continue;
                }
            }

            // Dispatch next page if there are more items
            $totalCount = $data['total_count'] ?? 0;
            $nextPage = $this->page + 1;
            $totalPages = ceil($totalCount / $this->pageSize);

            if ($nextPage <= $totalPages) {
                SyncProductsJob::dispatch($nextPage, $this->pageSize)->delay(now()->addSeconds(5));
                \Log::info("Dispatched next page: $nextPage of $totalPages");
            } else {
                \Log::info("Product sync completed! Total pages processed: $totalPages");
            }

        } catch (\Exception $e) {
            \Log::error('SyncProductsJob failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sync single product
     */
    private function syncSingleProduct($item): void
    {
        $productId = $item['id'];
        $existing = Product::find($productId);

        // Extract product data - matching your Product model structure
        $productData = [
            'title' => $item['name'] ?? '',
            'sku' => $item['sku'] ?? '',
            'slug' => Str::slug($item['name'] ?? ''),
            'price' => $item['price'] ?? 0,
            'is_featured' => $this->getCustomAttribute($item, 'sw_featured') == 1 ? 1 : 0,
            'small_description' => $this->getCustomAttribute($item, 'short_description') ?? '',
            'big_description' => $this->getCustomAttribute($item, 'description') ?? '',
            'status' => $item['status'] ?? 1,
            'category_id' => $item['extension_attributes']['category_links'][0]['category_id'] ?? null,
            'stock' => $this->getCustomAttribute($item, 'quantity') ?? 0,
            'solds_item' => 0,
        ];

        // Get main image and upload to Bunny CDN
        $mainImageUrl = $this->getMainImage($item);
        if ($mainImageUrl) {
            $mediaId = $this->uploadImageToBunny($mainImageUrl, $item['sku']);
            if ($mediaId) {
                // Store media ID instead of URL
                $productData['img_src_media_id'] = $mediaId;
            }
        }

        if ($existing) {
            $existing->update($productData);
        } else {
            Product::create(array_merge(['id' => $productId], $productData));
        }

        // Sync product images to ProductImage table
        if (!empty($item['media_gallery_entries'])) {
            $this->syncProductImages($productId, $item['media_gallery_entries'], $item['sku']);
        }
    }

    /**
     * Get main product image
     */
    private function getMainImage($item)
    {
        $image = $this->getCustomAttribute($item, 'image');
        if ($image) {
            return $this->buildImageUrl($image);
        }

        if (!empty($item['media_gallery_entries'])) {
            foreach ($item['media_gallery_entries'] as $entry) {
                if (in_array('image', $entry['types'] ?? [])) {
                    return $this->buildImageUrl($entry['file']);
                }
            }
            return $this->buildImageUrl($item['media_gallery_entries'][0]['file']);
        }

        return null;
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
     * Get custom attribute value
     */
    private function getCustomAttribute($item, $attributeCode)
    {
        if (empty($item['custom_attributes'])) {
            return null;
        }

        foreach ($item['custom_attributes'] as $attr) {
            if ($attr['attribute_code'] === $attributeCode) {
                return $attr['value'] ?? null;
            }
        }
        return null;
    }

    /**
     * Upload image to Bunny CDN and save to Media table
     */
    private function uploadImageToBunny($imageUrl, $sku)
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

            // Create temp file with proper name (WordPress style)
            $tempFileName = uniqid('product_') . '.' . $extension;
            $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $tempFileName;
            
            // Write image to temp file
            file_put_contents($tempPath, $imageResponse->body());

            // Upload to Bunny using correct credentials
            $client = new \Bunny\Storage\Client(
                env('BUNNY_API_KEY'),
                env('BUNNY_STORAGE_ZONE'),
                env('BUNNY_STORAGE_REGION', 'de')
            );

            // Upload to Bunny
            $bunnyPath = '/products/' . $tempFileName;
            $client->upload($tempPath, $bunnyPath);

            // Build CDN URL
            $cdnUrl = rtrim(env('BUNNY_CDN_URL'), '/') . $bunnyPath;

            // Save to media table using YOUR exact structure
            // Note: CDN URL stored in custom_properties JSON
            $media = \App\Models\Media::create([
                'name' => $sku,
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

            // Clean up temp file
            @unlink($tempPath);

            \Log::info('Image uploaded successfully', [
                'media_id' => $media->id,
                'cdn_url' => $cdnUrl,
                'sku' => $sku
            ]);

            return $media->id;

        } catch (\Exception $e) {
            \Log::error('Image upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Sync product images
     */
    private function syncProductImages($productId, $mediaGallery, $sku): void
    {
        try {
            ProductImage::where('product_id', $productId)->delete();

            foreach ($mediaGallery as $index => $entry) {
                try {
                    $imageUrl = $this->buildImageUrl($entry['file']);
                    $mediaId = $this->uploadImageToBunny($imageUrl, $sku . '-' . $index);

                    if ($mediaId) {
                        ProductImage::create([
                            'product_id' => $productId,
                            'media_id' => $mediaId,
                            'image_path' => $entry['file'],
                            'image_alt' => $entry['label'] ?? '',
                        ]);
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        } catch (\Exception $e) {
            \Log::error('Product images sync failed: ' . $e->getMessage());
        }
    }
}