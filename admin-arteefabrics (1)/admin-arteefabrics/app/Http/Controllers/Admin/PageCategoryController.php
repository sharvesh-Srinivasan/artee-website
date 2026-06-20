<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageCategory;
use Illuminate\Support\Str;

class PageCategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:page_categories,slug',
            'description' => 'nullable|string|max:500',
        ]);

        $slug = $request->slug ?: Str::slug($request->name);
        $category = PageCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'category' => $category
        ]);
    }
}
