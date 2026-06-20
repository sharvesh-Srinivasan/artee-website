<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageUrl extends Model
{
    use HasFactory;

     protected $fillable = ['type', 'url'];
}
