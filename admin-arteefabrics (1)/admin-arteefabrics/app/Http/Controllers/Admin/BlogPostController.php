<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\DataTables\BlogPostDataTable;
use App\Http\Requests\Admin\BlogPostRequest;

class BlogPostController extends Controller
{
    public function __construct()
    {
        // Temporarily disabled permission middleware for testing
        // Apply permission middleware only if user is not super admin
        if (auth()->user() && !auth()->user()->hasRole('super admin')) {
            $this->middleware(['permission:view blog posts'])->only(['index', 'show']);
            $this->middleware(['permission:create blog posts'])->only(['create', 'store']);
            $this->middleware(['permission:edit blog posts'])->only(['edit', 'update']);
            $this->middleware(['permission:delete blog posts'])->only(['destroy']);
        }
    }

    public function index(BlogPostDataTable $dataTable)
    {
        return $dataTable->render('admin.blog_posts.index');
    }

    public function data()
    {
        // This method is needed for DataTable AJAX calls
        // It should return the DataTable response
        $dataTable = app(BlogPostDataTable::class);
        return $dataTable->dataTable($dataTable->query(new BlogPost))->make(true);
    }

    public function show(BlogPost $blogPost)
    {
        return view('admin.blog_posts.show', compact('blogPost'));
    }

    public function create()
    {
        $categories = \App\Models\BlogCategory::active()->ordered()->get(); // Use BlogCategory instead of Category
        return view('admin.blog_posts.create', compact('categories'));
    }

    public function store(BlogPostRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($request->slug);

        // Create the blog post
        $blog = BlogPost::create($data);

        // Attach categories
        if ($request->has('categories')) {
            $blog->categories()->sync($request->input('categories'));
        }

        // Handle featured image with Spatie Media Library
        if ($request->has('media_id') && $request->media_id) {
            // Find the existing media and attach it to the blog post
            $existingMedia = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($request->media_id);

            if ($existingMedia) {
                // Copy the media to the blog post's featured collection
                $blog->addMediaFromUrl($existingMedia->getUrl())
                    ->withCustomProperties([
                        'alt_text' => $request->input('featured_alt_text'),
                        'caption' => $request->input('featured_caption'),
                    ])
                    ->toMediaCollection('featured');
            }
        }

        // Handle gallery images if provided
        if ($request->has('gallery_media_ids') && is_array($request->gallery_media_ids)) {
            foreach ($request->gallery_media_ids as $index => $mediaId) {
                $existingMedia = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($mediaId);

                if ($existingMedia) {
                    $blog->addMediaFromUrl($existingMedia->getUrl())
                        ->withCustomProperties([
                            'alt_text' => $request->input("gallery_alt_text.{$index}"),
                            'caption' => $request->input("gallery_caption.{$index}"),
                            'order' => $index,
                        ])
                        ->toMediaCollection('gallery');
                }
            }
        }

        return redirect()
            ->route('admin.blog-posts.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blogPost)
    {
        $categories = \App\Models\BlogCategory::active()->ordered()->get(); // Use BlogCategory instead of Category
        $selectedCategories = $blogPost->categories->pluck('id')->toArray(); // Get selected categories

        return view('admin.blog_posts.edit', compact('blogPost', 'categories', 'selectedCategories'));
    }
    public function update(BlogPostRequest $request, BlogPost $blogPost)
    {
        $data = $request->validated();

        // Only update slug if it's different from the original
        if ($request->slug !== $blogPost->slug) {
            $data['slug'] = Str::slug($request->slug);
        } else {
            // Remove slug from data so it won't trigger validation
            unset($data['slug']);
        }

        // Update the blog post with the modified data
        $blogPost->update($data);

        // Sync categories
        $blogPost->categories()->sync($request->input('categories', []));

        // Handle featured image update
        if ($request->has('media_id')) {
            $blogPost->clearMediaCollection('featured');

            if ($request->media_id) {
                $existingMedia = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($request->media_id);

                if ($existingMedia) {
                    $blogPost->addMediaFromUrl($existingMedia->getUrl())
                        ->withCustomProperties([
                            'alt_text' => $request->input('featured_alt_text'),
                            'caption' => $request->input('featured_caption'),
                        ])
                        ->toMediaCollection('featured');
                }
            }
        }

        // Handle gallery images update
        if ($request->has('gallery_media_ids')) {
            $blogPost->clearMediaCollection('gallery');

            if (is_array($request->gallery_media_ids)) {
                foreach ($request->gallery_media_ids as $index => $mediaId) {
                    $existingMedia = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($mediaId);

                    if ($existingMedia) {
                        $blogPost->addMediaFromUrl($existingMedia->getUrl())
                            ->withCustomProperties([
                                'alt_text' => $request->input("gallery_alt_text.{$index}"),
                                'caption' => $request->input("gallery_caption.{$index}"),
                                'order' => $index,
                            ])
                            ->toMediaCollection('gallery');
                    }
                }
            }
        }

        return redirect()
            ->route('admin.blog-posts.index')
            ->with('success', 'Blog post updated successfully.');
    }
    public function destroy(BlogPost $blogPost)
    {
        $blogPost->delete();
        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog post deleted successfully.');
    }

    public function checkSlug(Request $request)
    {
        $title = $request->input('title');
        $ignoreId = $request->input('ignoreId');

        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        // Build the query to check for existing slugs
        $query = BlogPost::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        // Keep checking until we find a unique slug
        while ($query->exists()) {
            $slug = $originalSlug . '-' . $count++;
            $query = BlogPost::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return response()->json(['slug' => $slug]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while ($this->slugExists($slug, $ignoreId)) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    private function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $query = BlogPost::where('slug', $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }
}