<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths
{
    public function collection()
    {
        return Product::with('images')->get();
    }

    public function headings(): array
    {
        return [
            'product_id', 'title', 'slug', 'category_id', 'stock',
            'small_description', 'big_description', 'price', 'old_price',
            'sale_percentage', 'sku', 'solds_item', 'is_featured', 'is_on_sale',
            'hot_sale', 'is_new_arrival', 'is_best_seller',
            'img_src_media_id', 'img_src_alt',
            'img_hover_media_id', 'img_hover_alt',
            'product_images'
        ];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->title,
            $product->slug,
            $product->category_id,
            $product->stock,
            $product->small_description,
            $product->big_description,
            $product->price,
            $product->old_price,
            $product->sale_percentage,
            $product->sku,
            $product->solds_item,
            $product->is_featured ? 1 : 0,
            $product->is_on_sale ? 1 : 0,
            $product->hot_sale ? 1 : 0,
            $product->is_new_arrival ? 1 : 0,
            $product->is_best_seller ? 1 : 0,
            $product->img_src_media_id,
            $product->img_src_alt,
            $product->img_hover_media_id,
            $product->img_hover_alt,
            json_encode($product->images->pluck('media_id')->toArray()),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, // product_id
            'B' => 30, // title
            'C' => 30, // slug
            'D' => 15, // category_id
            'E' => 10, // stock
            'F' => 40, // small_description
            'G' => 60, // big_description
            'H' => 12, // price
            'I' => 12, // old_price
            'J' => 18, // sale_percentage
            'K' => 20, // sku
            'L' => 15, // solds_item
            'M' => 12, // is_featured
            'N' => 12, // is_on_sale
            'O' => 12, // hot_sale
            'P' => 15, // is_new_arrival
            'Q' => 15, // is_best_seller
            'R' => 20, // img_src_media_id
            'S' => 25, // img_src_alt
            'T' => 20, // img_hover_media_id
            'U' => 25, // img_hover_alt
            'V' => 40, // product_images
        ];
    }
}
