<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Added: We need to import BlogCategoryResource for proper category formatting
class BlogPostResource extends JsonResource
{
    protected $imageSize;
    protected $includeGallery;

    public function __construct($resource, string $imageSize = 'medium', bool $includeGallery = false)
    {
        parent::__construct($resource);
        $this->imageSize = $imageSize;
        $this->includeGallery = $includeGallery;
    }

    public function toArray(Request $request): array
    {
        $featuredImage = $this->getFeaturedImage();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt, // This will use the accessor
            'content' => $this->content,
            'status' => $this->status,
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Author information
            'author' => [
                'id' => $this->user?->id,
                'username' => $this->user?->username,
                'name' => $this->user?->name,
            ],
            'categories' => \App\Http\Resources\BlogCategoryResource::collection($this->whenLoaded('categories')),

            // Featured image using Spatie methods
            'featured_image' => $featuredImage ? [
                'id' => $featuredImage->id,
                'name' => $featuredImage->name,
                'file_name' => $featuredImage->file_name,
                'mime_type' => $featuredImage->mime_type,
                'size' => $featuredImage->size,
                'url' => $this->imageSize === 'original'
                    ? $featuredImage->getUrl()
                    : $featuredImage->getUrl($this->imageSize),
                'urls' => [
                    'original' => $featuredImage->getUrl(),
                    'large' => $featuredImage->getUrl('large'),
                    'medium' => $featuredImage->getUrl('medium'),
                    'thumb' => $featuredImage->getUrl('thumb'),
                ],
                'webp_urls' => [
                    'medium' => $featuredImage->getUrl('medium-webp'),
                    'thumb' => $featuredImage->getUrl('thumb-webp'),
                ],
                'alt_text' => $featuredImage->getCustomProperty('alt_text'),
                'caption' => $featuredImage->getCustomProperty('caption'),
            ] : null,

            // Legacy featured image fallback
            'legacy_featured_image' => $this->featuredMedia ? [
                'id' => $this->featuredMedia->id,
                'url' => $this->featuredMedia->getUrl(),
                'name' => $this->featuredMedia->name,
                'mime_type' => $this->featuredMedia->mime_type,
            ] : null,

            // Gallery images (conditional)
            'gallery' => $this->when($this->includeGallery, function () {
                return $this->getGalleryImages()->map(function ($media) {
                    return [
                        'id' => $media->id,
                        'name' => $media->name,
                        'file_name' => $media->file_name,
                        'mime_type' => $media->mime_type,
                        'size' => $media->size,
                        'url' => $this->imageSize === 'original'
                            ? $media->getUrl()
                            : $media->getUrl($this->imageSize),
                        'urls' => [
                            'original' => $media->getUrl(),
                            'large' => $media->getUrl('large'),
                            'medium' => $media->getUrl('medium'),
                            'thumb' => $media->getUrl('thumb'),
                        ],
                        'webp_urls' => [
                            'medium' => $media->getUrl('medium-webp'),
                            'thumb' => $media->getUrl('thumb-webp'),
                        ],
                        'alt_text' => $media->getCustomProperty('alt_text'),
                        'caption' => $media->getCustomProperty('caption'),
                        'order' => $media->order_column,
                    ];
                })->sortBy('order')->values();
            }),

            // SEO and meta information
            'meta' => [
                'word_count' => str_word_count(strip_tags($this->content)),
                'reading_time' => ceil(str_word_count(strip_tags($this->content)) / 200), // minutes
                'has_featured_image' => !is_null($featuredImage),
                'gallery_count' => $this->getGalleryImages()->count(),
            ],
        ];
    }

    protected function getFeaturedImage()
    {
        // $this->resource is the BlogPost model
        if (method_exists($this->resource, 'getFeaturedImage')) {
            return $this->resource->getFeaturedImage();
        }
        // Fallback: get first media from 'featured' collection
        return $this->resource->getFirstMedia('featured');
    }

    protected function getGalleryImages()
    {
        if (method_exists($this->resource, 'getGalleryImages')) {
            return $this->resource->getGalleryImages();
        }
        // Fallback: get all media from 'gallery' collection
        return $this->resource->getMedia('gallery');
    }
}
