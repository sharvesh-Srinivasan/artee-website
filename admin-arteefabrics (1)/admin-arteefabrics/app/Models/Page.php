<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\HasCommonMediaConversions;

class Page extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasCommonMediaConversions;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_description',
        'meta_keywords',
        'meta_title',
        'status',
        'sort_order',
        'is_homepage',
        'show_in_menu',
        'menu_title',
        'settings',
        'category_id',
        'type',
    ];

    protected $casts = [
        'is_homepage' => 'boolean',
        'show_in_menu' => 'boolean',
        'settings' => 'array',
        'sort_order' => 'integer',
    ];

    /**
     * Boot the model and add event listeners
     */
    protected static function boot()
    {
        parent::boot();

        // Generate slug from title if not provided
        static::creating(function ($page) {
            if (empty($page->slug)) {
                $page->slug = static::generateUniqueSlug($page->title);
            }
        });

        // Also handle updates
        static::updating(function ($page) {
            if (empty($page->slug)) {
                $page->slug = static::generateUniqueSlug($page->title, $page->id);
            }
        });

        // Ensure only one homepage exists
        static::saving(function ($page) {
            if ($page->is_homepage) {
                static::where('id', '!=', $page->id)
                    ->where('is_homepage', true)
                    ->update(['is_homepage' => false]);
            }
        });
    }

    /**
     * Generate unique slug
     */
    public static function generateUniqueSlug($title, $id = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($id, function ($query, $id) {
                    return $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Scope for published pages
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for draft pages
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope for homepage
     */
    public function scopeHomepage($query)
    {
        return $query->where('is_homepage', true);
    }

    /**
     * Scope for menu pages
     */
    public function scopeMenuPages($query)
    {
        return $query->where('show_in_menu', true)
            ->where('status', 'published');
    }

    /**
     * Scope for regular pages
     */
    public function scopeRegularPages($query)
    {
        return $query->where('type', 'page');
    }

    /**
     * Get the homepage
     */
    public static function getHomepage()
    {
        return static::homepage()->published()->first();
    }

    /**
     * Get menu pages
     */
    public static function getMenuPages()
    {
        return static::menuPages()->get();
    }

    /**
     * Find page by slug
     */
    public static function findBySlug($slug)
    {
        return static::where('slug', $slug)
            ->where('status', 'published')
            ->first();
    }

    /**
     * Set as homepage
     */
    public function setAsHomepage()
    {
        // Remove homepage from other pages
        static::where('id', '!=', $this->id)
            ->update(['is_homepage' => false]);

        // Set this page as homepage
        $this->update([
            'is_homepage' => true,
            'type' => 'homepage'
        ]);
    }

    /**
     * Get the URL for this page
     */
    public function getUrlAttribute()
    {
        if ($this->is_homepage) {
            return route('home');
        }

        return route('page.show', $this->slug);
    }

    /**
     * Get the menu title or fallback to page title
     */
    public function getMenuTitleAttribute($value)
    {
        return $value ?: $this->title;
    }

    /**
     * Check if page is published
     */
    public function isPublished()
    {
        return $this->status === 'published';
    }

    /**
     * Check if page is draft
     */
    public function isDraft()
    {
        return $this->status === 'draft';
    }

    /**
     * Check if page is archived
     */
    public function isArchived()
    {
        return $this->status === 'archived';
    }

    /**
     * Get setting value
     */
    public function getSetting($key, $default = null)
    {
        $settings = $this->settings ?? [];
        return $settings[$key] ?? $default;
    }

    /**
     * Set setting value
     */
    public function setSetting($key, $value)
    {
        $settings = $this->settings ?? [];
        $settings[$key] = $value;
        $this->update(['settings' => $settings]);
    }

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile();

        $this->addMediaCollection('gallery')
            ->multipleFiles();
    }

    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->registerCommonMediaConversions($media);
    }

    /**
     * Relationship with PageCategory
     */
    public function category()
    {
        return $this->belongsTo(\App\Models\PageCategory::class, 'category_id');
    }
}
