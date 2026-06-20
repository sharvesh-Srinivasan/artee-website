<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavigationItem extends Model
{
    protected $fillable = [
        'parent_id', 'title', 'slug', 'type', 
        'reference_id', 'url', 'media_id', 'image', 'order', 'is_active'
    ];

    public function parent()
    {
        return $this->belongsTo(NavigationItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(NavigationItem::class, 'parent_id')->orderBy('order');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'reference_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'reference_id');
    }

    // Media Library relationship
    public function media()
    {
        return $this->belongsTo(\App\Models\Media::class, 'media_id');
    }

    // Get image URL
    public function getImageUrlAttribute()
    {
        if ($this->media_id && $this->media) {
            $customProperties = json_decode($this->media->custom_properties, true);
            return $customProperties['cdn_url'] ?? null;
        }
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    // Get all parent items
    public static function getMainNavigation()
    {
        return self::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->with(['children', 'media'])
            ->get();
    }
}