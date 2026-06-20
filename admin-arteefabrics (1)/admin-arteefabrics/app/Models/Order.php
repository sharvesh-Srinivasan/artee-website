<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [
       'id'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'final_amount' => 'decimal:2',
    ];

    /**
     * Get the address associated with the order.
     */
    public function address()
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    /**
     * Get the order details for the order.
     */
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transactions for this order.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function orderTracking()
    {
        return $this->hasOne(OrderTracking::class, 'order_id');
    }

    public function orderTrackingLog()
    {
        return $this->hasMany(OrderTrackingLog::class, 'order_id');
    }
    /**
     * Scope to find orders by Square payment ID
     */
    public function scopeBySquarePaymentId($query, $paymentId)
    {
        return $query->where('square_payment_id', $paymentId);
    }

    /**
     * Scope to find orders by Square order ID
     */
    public function scopeBySquareOrderId($query, $orderId)
    {
        return $query->where('square_order_id', $orderId);
    }
} 