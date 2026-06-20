<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [];
    // Cast sizes and colors

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });
        
        static::updating(function ($product) {
            if ($product->isDirty('title') && empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });
    }

    public function getImageUrl()
    {
        return $this->img_src ?: 'storage/products/default.jpg';
    }

    // Define the relationship with ProductVariant
    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Define the relationship with ProductImage
    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function img_src_media()
    {
        return $this->belongsTo(Media::class, 'img_src_media_id');
    }

    public function img_hover_media()
    {
        return $this->belongsTo(Media::class, 'img_hover_media_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }   
}
