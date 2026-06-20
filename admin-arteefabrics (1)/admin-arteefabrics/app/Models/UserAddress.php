<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'guest_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'street',
        'postal_code',
        'note',
        'is_default'
    ];

    /**
     * Get the user that owns the address.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the guest that owns the address.
     */
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Get the orders for this address.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'address_id');
    }
} 