<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
public function index()
{
    try {
        $categories = Category::with('category_media')
            ->select([
                'id',
                'name',
                'slug',
                'image',
                'media_id',
                'image_alt',
                'meta_title',
                'meta_description',
                'description',
                'description_2',
                'created_at',
                'updated_at'
            ])
            ->selectSub(function ($query) {
                // JSON array میں categories.id تلاش کریں - MariaDB compatible
                $query->selectRaw('COUNT(*)')
                    ->from('products')
                    ->whereRaw("JSON_CONTAINS(products.category_id, CONCAT('\"', categories.id, '\"'))");
            }, 'products_count')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                $cdnUrl = null;
                if ($category->category_media && $category->category_media->custom_properties) {
                    $customProps = json_decode($category->category_media->custom_properties, true);
                    $cdnUrl = $customProps['cdn_url'] ?? null;
                }

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'image_url' => $category->image_url ?? null,
                    'cdn_url' => $cdnUrl,
                    'image_alt' => $category->image_alt,
                    'products_count' => (int)($category->products_count ?? 0),
                    'description' => $category->description,
                    'description_2' => $category->description_2,
                    'seo' => [
                        'meta_title' => $category->getMetaTitle(),
                        'meta_description' => $category->getMetaDescription(),
                        'canonical_url' => config('app.frontend_url') . '/categories/' . $category->slug
                    ],
                    'created_at' => $category->created_at,
                    'updated_at' => $category->updated_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $categories,
            'meta' => [
                'total' => $categories->count(),
                'timestamp' => now()->toISOString()
            ]
        ]);
    } catch (\Exception $e) {
        \Log::error('Category index error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch categories',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Display the specified category
     */
    public function show($id)
    {
        $category = Category::with('products')
            ->select([
                'id',
                'name',
                'slug',
                'image',
                'image_alt',
                'meta_title',
                'meta_description',
                'media_id',
                'created_at',
                'updated_at'
            ])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'image_url' => $category->image_url,
                'image_alt' => $category->image_alt,
                'products_count' => $category->products()->count(),
                'seo' => [
                    'meta_title' => $category->getMetaTitle(),
                    'meta_description' => $category->getMetaDescription(),
                    'canonical_url' => config('app.frontend_url') . '/categories/' . $category->slug,
                    'og_title' => $category->getMetaTitle(),
                    'og_description' => $category->getMetaDescription(),
                    'og_image' => $category->image_url,
                    'og_url' => config('app.frontend_url') . '/categories/' . $category->slug
                ],
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at,
            ]
        ]);
    }

    /**
     * Get category by slug
     */
    public function getBySlug($slug)
    {
        $category = Category::where('slug', $slug)
            ->select([
                'id',
                'name',
                'slug',
                'image',
                'image_alt',
                'meta_title',
                'meta_description',
                'media_id',
                'created_at',
                'updated_at'
            ])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'image_url' => $category->image_url,
                'image_alt' => $category->image_alt,
                'products_count' => $category->products()->count(),
                'seo' => [
                    'meta_title' => $category->getMetaTitle(),
                    'meta_description' => $category->getMetaDescription(),
                    'canonical_url' => config('app.frontend_url') . '/categories/' . $category->slug,
                    'og_title' => $category->getMetaTitle(),
                    'og_description' => $category->getMetaDescription(),
                    'og_image' => $category->image_url,
                    'og_url' => config('app.frontend_url') . '/categories/' . $category->slug
                ],
                'breadcrumbs' => [
                    [
                        'name' => 'Home',
                        'url' => config('app.url')
                    ],
                    [
                        'name' => 'Categories',
                        'url' => config('app.url') . '/categories'
                    ],
                    [
                        'name' => $category->name,
                        'url' => config('app.url') . '/categories/' . $category->slug,
                        'current' => true
                    ]
                ],
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at,
            ]
        ]);
    }

    /**
     * Get SEO data for a category
     */
    public function getSeoData($id)
    {
        $category = Category::select([
            'id',
            'name',
            'slug',
            'meta_title',
            'meta_description',
            'image'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'meta_title' => $category->getMetaTitle(),
                'meta_description' => $category->getMetaDescription(),
                'canonical_url' => config('app.frontend_url') . '/categories/' . $category->slug,
                'og_title' => $category->getMetaTitle(),
                'og_description' => $category->getMetaDescription(),
                'og_image' => $category->image_url,
                'og_url' => config('app.frontend_url') . '/categories/' . $category->slug,
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'twitter_title' => $category->getMetaTitle(),
                'twitter_description' => $category->getMetaDescription(),
                'twitter_image' => $category->image_url
            ]
        ]);
    }

    public function subCategories($slug)
    {
        try {
            $slugCatg = Category::where('slug', $slug)->firstOrFail();

        $categories = Category::where(function($query) use ($slugCatg) {
    $query->where('parent_id', $slugCatg->id)
          ->orWhere(function($q) use ($slugCatg) {
              $q->whereNull('parent_id')  // Check if parent_id is null
                ->where('id', $slugCatg->id);  // Then apply the condition for id
          });
})
->with('category_media')   // eager load the related 'category_media' relationship
            ->select([
                'id',
                'name',
                'slug',
                'image',
                'media_id',
                'image_alt',
                'meta_title',
                'meta_description',
                'description',
                'description_2',
                'created_at',
                'updated_at'
            ])
                ->withCount('products')
                ->orderBy('name')
                ->get()
                ->map(function ($category) {
                    $cdnUrl = null;
                    if ($category->category_media->custom_properties) {
                        $customProps = json_decode($category->category_media->custom_properties, true);
                        $cdnUrl = $customProps['cdn_url'];
                    }

                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'image_url' => $category->image_url ?? null,
                        'cdn_url' => $cdnUrl,
                        'image_alt' => $category->image_alt,
                        'products_count' => $category->products_count ?? 0,
                        'seo' => [
                            'meta_title' => $category->getMetaTitle(),
                            'meta_description' => $category->getMetaDescription(),
                            'description' => $category->description,
                            'description_2' => $category->description_2,
                            'canonical_url' => config('app.frontend_url') . '/categories/' . $category->slug
                        ],
                        'created_at' => $category->created_at,
                        'updated_at' => $category->updated_at,
                    ];
                });


            return response()->json([
                'success' => true,
                'data' => $categories,
                'meta' => [
                    'total' => $categories->count(),
                    'timestamp' => now()->toISOString()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function subCategory()
    {
        try {
            $categories = Category::where('parent_id', '!=', 0)->with('category_media')->select([
                'id',
                'name',
                'slug',
                'image',
                'media_id',
                'image_alt',
                'meta_title',
                'meta_description',
                'description',
                'description_2',
                'created_at',
                'updated_at'
            ])
                ->withCount('products')
                ->orderBy('name')
                ->get()
                ->map(function ($category) {
                    $cdnUrl = null;
                    if ($category->category_media->custom_properties) {
                        $customProps = json_decode($category->category_media->custom_properties, true);
                        $cdnUrl = $customProps['cdn_url'];
                    }

                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'image_url' => $category->image_url ?? null,
                        'cdn_url' => $cdnUrl,
                        'image_alt' => $category->image_alt,
                        'products_count' => $category->products_count ?? 0,
                        'seo' => [
                            'meta_title' => $category->getMetaTitle(),
                            'meta_description' => $category->getMetaDescription(),
                            'description' => $category->description,
                            'description_2' => $category->description_2,
                            'canonical_url' => config('app.frontend_url') . '/categories/' . $category->slug
                        ],
                        'created_at' => $category->created_at,
                        'updated_at' => $category->updated_at,
                    ];
                });
            return response()->json([
                'success' => true,
                'data' => $categories,
                'meta' => [
                    'total' => $categories->count(),
                    'timestamp' => now()->toISOString()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}