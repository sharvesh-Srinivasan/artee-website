<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BlogCategoryApiController extends Controller
{
    /**
     * Get paginated list of blog categories
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'per_page' => 'integer|min:1|max:50',
                'search' => 'string|max:255',
                'status' => Rule::in(['active', 'inactive']),
                'featured' => 'boolean',
                'parent_only' => 'boolean',
                'include_children' => 'boolean',
                'sort' => Rule::in(['name', 'created_at', 'sort_order']),
                'direction' => Rule::in(['asc', 'desc']),
            ]);

            $perPage = $request->input('per_page', 20);
            $search = $request->input('search');
            $status = $request->input('status', 'active');
            $featured = $request->boolean('featured');
            $parentOnly = $request->boolean('parent_only');
            $includeChildren = $request->boolean('include_children', true);
            $sort = $request->input('sort', 'sort_order');
            $direction = $request->input('direction', 'asc');

            $query = BlogCategory::query();

            // Apply filters
            if ($status) {
                $query->where('status', $status);
            }

            if ($featured) {
                $query->featured();
            }

            if ($parentOnly) {
                $query->parentOnly();
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Include relationships
            $with = ['media'];
            if ($includeChildren && !$parentOnly) {
                $with[] = 'children';
            }
            if (!$parentOnly) {
                $with[] = 'parent';
            }

            $query->with($with);

            // Apply sorting
            $query->orderBy($sort, $direction);

            $categories = $query->paginate($perPage);

            // Transform the data
            $transformedCategories = $categories->map(function ($category) use ($includeChildren) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'status' => $category->status,
                    'is_featured' => $category->is_featured,
                    'sort_order' => $category->sort_order,
                    'color_code' => $category->color_code,
                    'full_name' => $category->full_name,
                    'thumbnail_url' => $category->thumbnail_url,
                    'parent' => $category->parent ? [
                        'id' => $category->parent->id,
                        'name' => $category->parent->name,
                        'slug' => $category->parent->slug,
                    ] : null,
                    'children' => $includeChildren ? $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'thumbnail_url' => $child->thumbnail_url,
                        ];
                    }) : null,
                    'posts_count' => $category->blogPosts()->count(),
                    'created_at' => $category->created_at->toISOString(),
                    'updated_at' => $category->updated_at->toISOString(),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Blog categories retrieved successfully',
                'data' => $transformedCategories,
                'meta' => [
                    'current_page' => $categories->currentPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                    'last_page' => $categories->lastPage(),
                ]
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error_code' => 422,
                'message' => 'Validation failed',
                'details' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error_code' => 500,
                'message' => 'Failed to retrieve blog categories',
                'details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get single blog category by slug
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        try {
            $request->validate([
                'include_posts' => 'boolean',
                'posts_per_page' => 'integer|min:1|max:50',
            ]);

            $includePosts = $request->boolean('include_posts', false);
            $postsPerPage = $request->input('posts_per_page', 10);

            $category = BlogCategory::where('slug', $slug)
                ->with(['media', 'parent', 'children'])
                ->firstOrFail();

            $data = [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'meta_title' => $category->meta_title,
                'meta_description' => $category->meta_description,
                'status' => $category->status,
                'is_featured' => $category->is_featured,
                'sort_order' => $category->sort_order,
                'color_code' => $category->color_code,
                'full_name' => $category->full_name,
                'thumbnail_url' => $category->thumbnail_url,
                'parent' => $category->parent ? [
                    'id' => $category->parent->id,
                    'name' => $category->parent->name,
                    'slug' => $category->parent->slug,
                ] : null,
                'children' => $category->children->map(function ($child) {
                    return [
                        'id' => $child->id,
                        'name' => $child->name,
                        'slug' => $child->slug,
                        'thumbnail_url' => $child->thumbnail_url,
                        'posts_count' => $child->blogPosts()->count(),
                    ];
                }),
                'posts_count' => $category->blogPosts()->count(),
                'created_at' => $category->created_at->toISOString(),
                'updated_at' => $category->updated_at->toISOString(),
            ];

            // Include posts if requested
            if ($includePosts) {
                $posts = $category->blogPosts()
                    ->published()
                    ->with(['user:id,username', 'media'])
                    ->paginate($postsPerPage);

                $data['posts'] = [
                    'data' => $posts->items(),
                    'meta' => [
                        'current_page' => $posts->currentPage(),
                        'per_page' => $posts->perPage(),
                        'total' => $posts->total(),
                        'last_page' => $posts->lastPage(),
                    ]
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Blog category retrieved successfully',
                'data' => $data
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error_code' => 422,
                'message' => 'Validation failed',
                'details' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error_code' => 404,
                'message' => 'Blog category not found',
                'details' => 'The requested blog category does not exist',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error_code' => 500,
                'message' => 'Failed to retrieve blog category',
                'details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get category tree structure
     */
    public function tree(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'status' => Rule::in(['active', 'inactive']),
            ]);

            $status = $request->input('status', 'active');

            $categories = BlogCategory::parentOnly()
                ->where('status', $status)
                ->with([
                    'children' => function ($query) use ($status) {
                        $query->where('status', $status)->ordered();
                    },
                    'media'
                ])
                ->ordered()
                ->get();

            $tree = $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'thumbnail_url' => $category->thumbnail_url,
                    'posts_count' => $category->blogPosts()->count(),
                    'children' => $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'thumbnail_url' => $child->thumbnail_url,
                            'posts_count' => $child->blogPosts()->count(),
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Category tree retrieved successfully',
                'data' => $tree
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error_code' => 422,
                'message' => 'Validation failed',
                'details' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error_code' => 500,
                'message' => 'Failed to retrieve category tree',
                'details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
