<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Create or update product
            $product = Product::updateOrCreate(
                ['sku' => $row['sku']],
                [
                    'title'            => $row['title'],
                    'slug'             => $row['slug'],
                    'category_id'      => $row['category_id'],
                    'stock'            => $row['stock'] ?? 0,
                    'small_description'=> $row['small_description'],
                    'big_description'  => $row['big_description'],
                    'price'            => $row['price'] ?? 0,
                    'old_price'        => $row['old_price'] ?? 0,
                    'sale_percentage'  => $row['sale_percentage'] ?? 0,
                    'solds_item'       => $row['solds_item'] ?? 0,
                    'is_featured'      => $row['is_featured'] ?? 0,
                    'is_on_sale'       => $row['is_on_sale'] ?? 0,
                    'hot_sale'         => $row['hot_sale'] ?? 0,
                    'is_new_arrival'   => $row['is_new_arrival'] ?? 0,
                    'is_best_seller'   => $row['is_best_seller'] ?? 0,
                    'img_src_media_id' => $row['img_src_media_id'],
                    'img_src_alt'      => $row['img_src_alt'],
                    'img_hover_media_id' => $row['img_hover_media_id'],
                    'img_hover_alt'      => $row['img_hover_alt'],
                ]
            );

            // ✅ Handle product_images JSON array
            if (!empty($row['product_images'])) {
                $mediaIds = json_decode($row['product_images'], true);

                if (is_array($mediaIds)) {
                    // Clear old images
                    ProductImage::where('product_id', $product->id)->delete();

                    // Insert new images
                    foreach ($mediaIds as $mediaId) {
                        ProductImage::create([
                            'product_id' => $product->id,
                            'media_id'   => $mediaId,
                        ]);
                    }
                }
            }
        }
    }
}
