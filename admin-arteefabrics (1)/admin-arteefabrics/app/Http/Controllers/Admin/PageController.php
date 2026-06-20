<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\DataTables\PageDataTable;

class PageController extends Controller
{
    /**
     * Display a listing of pages.
     */
    public function index(PageDataTable $dataTable)
    {
        return $dataTable->render('admin.pages.index');
    }

    /**
     * Show the form for creating a new page.
     */
    public function create()
    {
        $categories = \App\Models\PageCategory::all();
        return view('admin.pages.create', compact('categories'));
    }

    /**
     * Store a newly created page.
     */
    public function store(Request $request)
    {
        return $request->all();
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'status' => 'required|in:published,draft,archived',
            'is_homepage' => 'boolean',
            'show_in_menu' => 'boolean',
            'menu_title' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:page_categories,id',
            // 'type' => 'required',
        ]);

        $data = $request->all();
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Handle homepage setting
        if ($request->boolean('is_homepage')) {
            Page::where('is_homepage', true)->update(['is_homepage' => false]);
            $data['is_homepage'] = true;
            $data['type'] = 'homepage';
        }

        $page = Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    /**
     * Show the form for editing the specified page.
     */
    public function edit(Page $page)
    {
        $categories = \App\Models\PageCategory::all();
        return view('admin.pages.edit', compact('page', 'categories'));
    }

    /**
     * Update the specified page.
     */
    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'status' => 'required|in:published,draft,archived',
            'is_homepage' => 'boolean',
            'show_in_menu' => 'boolean',
            'menu_title' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:page_categories,id',
            // 'type' => 'required',
        ]);

        $data = $request->all();
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Handle homepage setting
        if ($request->boolean('is_homepage')) {
            Page::where('id', '!=', $page->id)
                ->where('is_homepage', true)
                ->update(['is_homepage' => false]);
            $data['is_homepage'] = true;
            $data['type'] = 'homepage';
        }

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    /**
     * Remove the specified page.
     */
    public function destroy(Page $page)
    {
        // Don't allow deletion of homepage if it's the only one
        if ($page->is_homepage && Page::where('is_homepage', true)->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete the only homepage. Please set another page as homepage first.'
            ]);
        }

        $page->delete();

        return response()->json([
            'success' => true,
            'message' => 'Page deleted successfully.'
        ]);
    }

    /**
     * Set page as homepage.
     */
    public function setAsHomepage(Page $page)
    {
        $page->setAsHomepage();

        return response()->json([
            'success' => true,
            'message' => 'Page set as homepage successfully.'
        ]);
    }

    /**
     * Toggle page menu visibility.
     */
    public function toggleMenu(Page $page)
    {
        $page->update(['show_in_menu' => !$page->show_in_menu]);

        return response()->json([
            'success' => true,
            'message' => 'Page menu visibility updated successfully.',
            'show_in_menu' => $page->show_in_menu
        ]);
    }

    /**
     * Update page order.
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'pages' => 'required|array',
            'pages.*.id' => 'required|exists:pages,id',
            'pages.*.sort_order' => 'required|integer|min:0'
        ]);

        foreach ($request->pages as $pageData) {
            Page::where('id', $pageData['id'])
                ->update(['sort_order' => $pageData['sort_order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Page order updated successfully.'
        ]);
    }

    /**
     * Update menu order.
     */
    // public function updateMenuOrder(Request $request)
    // {
    //     $request->validate([
    //         'pages' => 'required|array',
    //         'pages.*.id' => 'required|exists:pages,id',
    //         'pages.*.menu_order' => 'required|integer|min:0'
    //     ]);

    //     foreach ($request->pages as $pageData) {
    //         Page::where('id', $pageData['id'])
    //             ->update(['menu_order' => $pageData['menu_order']]);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Menu order updated successfully.'
    //     ]);
    // }
}
