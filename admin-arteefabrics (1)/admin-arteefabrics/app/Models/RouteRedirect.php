<?php
// app/Models/RouteRedirect.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteRedirect extends Model
{
    protected $fillable = [
        'route_id',
        'old_url',
        'new_url',
        'status_code',
        'hit_count',
        'last_hit_at',
    ];

    protected $casts = [
        'last_hit_at' => 'datetime',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function recordHit()
    {
        $this->increment('hit_count');
        $this->update(['last_hit_at' => now()]);
    }
}