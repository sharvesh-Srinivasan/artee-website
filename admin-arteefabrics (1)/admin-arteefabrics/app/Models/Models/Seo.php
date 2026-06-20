<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    use HasFactory;

        protected $table = 'seo_settings';

    protected $guarded = [];

    protected $casts = [
        'meta' => 'array',
    ];


}
