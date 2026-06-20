<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use HasFactory;

    protected $table = 'seo_settings';
    protected  $guarded = [];
    
    // protected $fillable = [
    //     'robots_txt', 'htaccess', 
    //     'google_verification', 
    //     'bing_verification',
    //     'yandex_verification', 'baidu_verification',
    //     'company_name', 'company_logo',
    //     'company_phone', 'company_email', 'company_address'
    // ];
} 