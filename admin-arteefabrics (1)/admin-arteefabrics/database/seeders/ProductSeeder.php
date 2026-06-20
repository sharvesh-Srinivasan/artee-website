<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title' => 'Asher Recycled Rings 4-in-1',
                'price' => 39.99,
                'img_src' => '/images/products/jewelry/jewelry-1.jpg',
                'img_hover' => '/images/products/jewelry/jewelry-2.jpg',
                'is_on_sale' => false,
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => [
                    ['bgColor' => 'bg-light-pink', 'imgSrc' => '/images/products/jewelry/jewelry-1.jpg'],
                    ['bgColor' => 'bg-dark-grey', 'imgSrc' => '/images/products/jewelry/jewelry-2.jpg'],
                ],
            ],
            [
                'title' => 'Charm Recycled Small Hoop Earrings',
                'price' => 79.99,
                'old_price' => 98.00,
                'is_on_sale' => true,
                'sale_percentage' => 25,
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'img_src' => '/images/products/jewelry/jewelry-3.jpg',
                'img_hover' => '/images/products/jewelry/jewelry-4.jpg',
                'sizes' => null,
                'colors' => [
                    ['bgColor' => 'bg-light-pink', 'imgSrc' => '/images/products/jewelry/jewelry-3.jpg'],
                    ['bgColor' => 'bg-dark-grey', 'imgSrc' => '/images/products/jewelry/jewelry-4.jpg'],
                    ['bgColor' => 'bg-main', 'imgSrc' => '/images/products/jewelry/jewelry-5.jpg'],
                ],
            ],
            [
                'title' => 'Mia Amalfi Bracelet Gold',
                'price' => 129.99,
                'old_price' => 149.99,
                'is_on_sale' => false,
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'img_src' => '/images/products/jewelry/jewelry-6.jpg',
                'img_hover' => '/images/products/jewelry/jewelry-7.jpg',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => [
                    ['bgColor' => 'bg-light-green', 'imgSrc' => '/images/products/jewelry/jewelry-6.jpg'],
                    ['bgColor' => 'bg-light-grey', 'imgSrc' => '/images/products/jewelry/jewelry-7.jpg'],
                ],
            ],
            // Add more if needed
        ];

        foreach ($products as $data) {
            $product = Product::create([
                'title' => $data['title'],
                'price' => $data['price'],
                'old_price' => $data['old_price'] ?? null,
                'img_src' => $data['img_src'],
                'img_hover' => $data['img_hover'],
                'is_on_sale' => $data['is_on_sale'] ?? false,
                'sale_percentage' => $data['sale_percentage'] ?? null,
                'is_new_arrival' => $data['is_new_arrival'] ?? false,
                'is_best_seller' => $data['is_best_seller'] ?? false,
                'sizes' => json_encode($data['sizes']),
                'colors' => json_encode($data['colors']),
            ]);

            // Insert color variants
            if (!empty($data['colors'])) {
                foreach ($data['colors'] as $color) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'type' => 'color',
                        'value' => $color['bgColor'],
                    ]);
                }
            }

            // Insert size variants
            if (!empty($data['sizes'])) {
                foreach ($data['sizes'] as $size) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'type' => 'size',
                        'value' => $size,
                    ]);
                }
            }
        }
    }
}
