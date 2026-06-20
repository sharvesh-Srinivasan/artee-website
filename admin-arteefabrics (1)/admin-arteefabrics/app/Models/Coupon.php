<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'expires_at',
    ];

    protected $casts = ['expires_at' => 'datetime'];

    public function canBeUsedByUser($userId)
    {
        // Check if there is a usage limit
        if ($this->usage_limit) {
            $usageCount = \App\Models\CouponUsage::where('id', $this->id)
                ->where('user_id', $userId)
                ->count();
            return $usageCount < $this->usage_limit;
        }
        return true;
    }

    public function canBeUsedByGuest($guestId)
    {
        // Check if there is a usage limit
        if ($this->usage_limit) {
            $usageCount = \App\Models\CouponUsage::where('id', $this->id)
                ->where('guest_id', $guestId)
                ->count();
            return $usageCount < $this->usage_limit;
        }
        return true;
    }

    public function appliesToCart($cartItems, $userId = null, $guestId = null)
    {
        // Check coupon usage for user or guest
        if ($userId) {
            $used = \App\Models\CouponUsage::where('coupon_id', $this->id)
                ->where('user_id', $userId)
                ->exists();
            if ($used) {
                return false;
            }
        } elseif ($guestId) {
            $used = \App\Models\CouponUsage::where('coupon_id', $this->id)
                ->where('guest_id', $guestId)
                ->exists();
            if ($used) {
                return false;
            }
        }

        return true;
    }

    public function calculateDiscount($subtotal)
    {
        if ($this->discount_type === 'percent') {
            // e.g., 10% off
            return round($subtotal * ($this->discount_value / 100), 2);
        } elseif ($this->discount_type === 'fixed') {
            // e.g., $20 off
            
            return $subtotal - $this->discount_value; // Don't discount more than subtotal
        }
        return 0;
    }

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class);
    }
}
