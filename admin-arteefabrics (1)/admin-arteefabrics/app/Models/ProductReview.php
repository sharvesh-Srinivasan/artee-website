<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_image_media_id',
        'product_id',
        'rating',
        'review',
        'status',
        'review_date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customerImageMedia()
    {
        return $this->belongsTo(Media::class, 'customer_image_media_id');
    }
}
