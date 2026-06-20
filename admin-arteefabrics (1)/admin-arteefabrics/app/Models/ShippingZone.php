<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{

    protected $fillable = ['name', 'regions', 'rate'];

    protected $casts = ['regions' => 'array'];

    public function rate()
    {
        return $this->hasOne(ShippingRate::class);
    }

    public function shippingRates()
    {
        return $this->hasMany(ShippingRate::class);
    }
}
