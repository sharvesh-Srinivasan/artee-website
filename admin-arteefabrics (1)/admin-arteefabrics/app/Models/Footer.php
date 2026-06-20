<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name', 'address', 'email', 'phone',
        'social_links', 'info_links', 'customer_links',
        'newsletter_text', 'copyright',
        'footer_color', 'header_color',
        'map_link', 'site_name', 'site_logo'
    ];

    protected $casts = [
        'social_links' => 'array',
        'info_links' => 'array',
        'customer_links' => 'array',
    ];
}
