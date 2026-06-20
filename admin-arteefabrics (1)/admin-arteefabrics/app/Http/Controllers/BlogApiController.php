<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\BlogPostResource;
use App\Http\Resources\BlogPostCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BlogApiController extends Controller
{
    /**
     * Get paginated list of published blog posts
     */
    public function index(Request $request): JsonResponse
    {
     try {
        $request->validate([
            'per_page' => 'integer|min:1|max:50',
            'search' => 'string|max:255',
            'author' => 'string|max:255',
            'sort' => Rule::in(['latest', 'oldest', 'title']),
            'image_size' => Rule::in(['thumb', 'medium', 'large', 'original']),
            'category' => 'string|max:255', // Add category filter
        ]);

        $perPage = $request->input('per_page', 12);
        $search = $request->input('search');
        $author = $request->input('author');
        $sort = $request->input('sort', 'latest');
        $imageSize = $request->input('image_size', 'medium');
        $category = $request->input('category');

        $query = BlogPost::published()
            ->with(['user:id,username', 'categories:id,name,slug'])
            ->with('media');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($author) {
            $query->whereHas('user', function ($q) use ($author) {
                $q->where('username', 'like', "%{$author}%");
            });
        }

        if ($category) {
            $query->whereHas('categories', function($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        switch ($sort) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'latest':
            default:
                $query->orderByDesc('published_at');
                break;
        }

        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Blog posts retrieved successfully',
            'data' => new BlogPostCollection($posts, $imageSize),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
                'last_page' => $posts->lastPage(),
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
                'message' => 'Failed to retrieve blog posts',
                'details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function category(Request $request): JsonResponse
    {
        try {
            $categories = \App\Models\BlogCategory::where('status' , true)->latest()->take(5)->get();

            return response()->json([
                'success' => true,
                'message' => 'Blog categories retrieved successfully',
                'data' => $categories,
            ]);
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
     * Get single blog post by slug
     */
    public function show(Request $request, string $slug): JsonResponse
    {
       
    try {
        $request->validate([
            'image_size' => Rule::in(['thumb', 'medium', 'large', 'original']),
            'include_gallery' => 'boolean',
        ]);

        $imageSize = $request->input('image_size', 'large');
        $includeGallery = $request->boolean('include_gallery', true);

        $post = BlogPost::where('slug', $slug)
            ->published()
            ->with(['user:id,username', 'categories:id,name,slug']) // Add categories here
            ->with('media')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => 'Blog post retrieved successfully',
            'data' => new BlogPostResource($post, $imageSize, $includeGallery)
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
                'message' => 'Blog post not found',
                'details' => 'The requested blog post does not exist',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error_code' => 500,
                'message' => 'Failed to retrieve blog post',
                'details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get blog post gallery images
     */
    public function gallery(Request $request, string $slug): JsonResponse
    {
        try {
            $request->validate([
                'image_size' => Rule::in(['thumb', 'medium', 'large', 'original']),
            ]);

            $imageSize = $request->input('image_size', 'medium');

            $post = BlogPost::where('slug', $slug)
                ->published()
                ->firstOrFail();

            $galleryImages = $post->getGalleryImages()->map(function ($media) use ($imageSize) {
                return [
                    'id' => $media->id,
                    'name' => $media->name,
                    'file_name' => $media->file_name,
                    'mime_type' => $media->mime_type,
                    'size' => $media->size,
                    'url' => $imageSize === 'original' ? $media->getUrl() : $media->getUrl($imageSize),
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
                    'created_at' => $media->created_at->toISOString(),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Gallery images retrieved successfully',
                'data' => $galleryImages,
                'meta' => [
                    'count' => $galleryImages->count(),
                ]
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
                'message' => 'Blog post not found',
                'details' => 'The requested blog post does not exist',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error_code' => 500,
                'message' => 'Failed to retrieve gallery images',
                'details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}