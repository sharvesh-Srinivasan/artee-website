<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'type',
        'value',
        'product_id', // Add this to link with the product
    ];

}
