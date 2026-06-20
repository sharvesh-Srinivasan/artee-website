<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'parent_id',
        'name',
        'ids',
        'slug',
        'image',
        'image_alt',
        'meta_title',
        'meta_description',
        'description',
        'description_2',
        'media_id'
    ];

    protected $appends = ['image_url'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            // Generate slug
            $category->slug = static::generateUniqueSlug($category->name);

            // Only auto-generate meta title if it's empty
            if (empty($category->meta_title)) {
                $category->meta_title = $category->name;
            }

            // Only auto-generate meta description if it's empty
            if (empty($category->meta_description)) {
                $category->meta_description = "Browse our {$category->name} collection and discover amazing products.";
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name')) {
                $category->slug = static::generateUniqueSlug($category->name, $category->id);

                // Only update meta title if it was auto-generated (matches old name)
                if ($category->meta_title === $category->getOriginal('name')) {
                    $category->meta_title = $category->name;
                }

                // Only update meta description if it was auto-generated
                $originalAutoDesc = "Browse our {$category->getOriginal('name')} collection and discover amazing products.";
                if ($category->meta_description === $originalAutoDesc) {
                    $category->meta_description = "Browse our {$category->name} collection and discover amazing products.";
                }
            }
        });
    }

    protected static function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        $query = static::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $count++;
            $query = static::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return $slug;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('category_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('category_image') ?: asset('storage/categories/default.jpg');
    }

    // Method for SEO compatibility
    public function getImageUrl()
    {
        return $this->image_url;
    }

    // Existing product relationship
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Category model now only handles product categories

    // Scope for active categories
    public function scopeActive($query)
    {
        return $query->where('status', 'active'); // Add status field if needed
    }

    // Scope for featured categories
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true); // Add is_featured field if needed
    }

    // SEO Methods
    public function getMetaTitle()
    {
        return $this->meta_title ?: $this->name;
    }

    public function getMetaDescription()
    {
        return $this->meta_description ?: "Browse our {$this->name} collection and discover amazing products.";
    }

    public function category_media(){
        return $this->belongsTo(Media::class, 'media_id' , 'id');
    }
    
    public function parent_category()
    {
    return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    public function children()
    {
    return $this->hasMany(Category::class, 'parent_id', 'id');
    }    

    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }
    
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

}