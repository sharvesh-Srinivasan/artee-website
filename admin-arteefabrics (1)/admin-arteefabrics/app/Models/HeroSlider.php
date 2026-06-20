<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

// app/Models/HeroSlider.php
class HeroSlider extends Model
{
    protected $fillable = ['subheading', 'heading', 'slug', 'button_text', 'image_media_id', 'image_alt'];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($slider) {
            if (empty($slider->slug)) {
                $slider->slug = Str::slug($slider->heading);
            }
        });
        
        static::updating(function ($slider) {
            if ($slider->isDirty('heading') && empty($slider->slug)) {
                $slider->slug = Str::slug($slider->heading);
            }
        });
    }

    public function getImageUrl()
    {
        return $this->image ?: 'storage/sliders/default.jpg';
    }

    public function image_media()
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }
}


