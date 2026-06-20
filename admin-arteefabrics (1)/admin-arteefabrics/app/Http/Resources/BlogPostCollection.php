<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class BlogPostCollection extends ResourceCollection
{
    protected $imageSize;

    public function __construct($resource, string $imageSize = 'medium')
    {
        parent::__construct($resource);
        $this->imageSize = $imageSize;
    }

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function ($post) {
                return new BlogPostResource($post, $this->imageSize, false); // Don't include gallery in listings
            }),
            'links' => [
                'first' => $this->resource->url(1),
                'last' => $this->resource->url($this->resource->lastPage()),
                'prev' => $this->resource->previousPageUrl(),
                'next' => $this->resource->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $this->resource->currentPage(),
                'from' => $this->resource->firstItem(),
                'last_page' => $this->resource->lastPage(),
                'per_page' => $this->resource->perPage(),
                'to' => $this->resource->lastItem(),
                'total' => $this->resource->total(),
                'image_size' => $this->imageSize,
                'available_categories' => $this->getAvailableCategories(),
            ],
        ];
    }

    protected function getAvailableCategories(): array
    {
        return $this->collection->flatMap(function ($post) {
            return $post->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    // Add any other category fields you want to expose
                ];
            });
        })
        ->unique('id')
        ->sortBy('name')
        ->values()
        ->toArray();
    }
}