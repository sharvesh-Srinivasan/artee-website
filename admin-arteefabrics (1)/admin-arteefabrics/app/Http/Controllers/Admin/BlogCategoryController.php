<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\DataTables\BlogCategoryDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
     public function index(BlogCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.blog_categories.index');
    }

    public function create()
    {
        return view('admin.blog_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_categories,slug',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:blog_categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'color_code' => 'nullable|string|max:7',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->all();
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        // Convert status to boolean (1 = true, 0 = false), default to published (true)
        $data['status'] = $request->has('status') ? (bool) $request->status : true;
        
        // Handle featured checkbox
        $data['is_featured'] = $request->has('is_featured');
        
        // Set defaults
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['color_code'] = $data['color_code'] ?? '#007bff';

        BlogCategory::create($data);

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Blog category created successfully.');
    }

    public function show(BlogCategory $blogCategory)
    {
        return view('admin.blog_categories.show', compact('blogCategory'));
    }

    public function edit(BlogCategory $blogCategory)
    {
        return view('admin.blog_categories.edit', compact('blogCategory'));
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_categories,slug,' . $blogCategory->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:blog_categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'color_code' => 'nullable|string|max:7',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'required|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->all();
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        // Convert status to boolean
        $data['status'] = (bool) $request->status;
        
        // Handle featured checkbox
        $data['is_featured'] = $request->has('is_featured');
        
        // Set defaults
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['color_code'] = $data['color_code'] ?? '#007bff';

        $blogCategory->update($data);

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Blog category updated successfully.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        $blogCategory->delete();

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Blog category deleted successfully.');
    }
}