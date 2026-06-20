<?php
// app/Http/Controllers/Admin/RouteManagementController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\RouteRedirect;
use App\Services\FrontendSitemapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RouteManagementController extends Controller
{
    protected $sitemapService;

    public function __construct(FrontendSitemapService $sitemapService)
    {
        $this->sitemapService = $sitemapService;
    }

    /**
     * Display route listing page
     */
    public function indexWeb()
    {
        $routes = Route::orderBy('display_order')
            ->orderBy('name')
            ->get();

        return view('admin.routes.index', compact('routes'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.routes.create');
    }

    /**
     * Store new route
     */
    public function storeWeb(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:routes,name',
            'public_url' => 'required|string|unique:routes,public_url',
            'component_path' => 'required|string',
            'route_type' => 'required|in:static,dynamic,listing',
            'include_in_sitemap' => 'boolean',
            'sitemap_priority' => 'nullable|numeric|between:0,1',
            'sitemap_changefreq' => 'nullable|in:always,hourly,daily,weekly,monthly,yearly,never',
            'is_active' => 'boolean',
            'display_order' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
            'og_image' => 'nullable|url',
        ]);

        // Prepare meta data
        $meta = [];
        if ($request->meta_title) $meta['title'] = $request->meta_title;
        if ($request->meta_description) $meta['description'] = $request->meta_description;
        if ($request->meta_keywords) $meta['keywords'] = $request->meta_keywords;
        if ($request->og_image) $meta['og_image'] = $request->og_image;

        $validated['meta'] = !empty($meta) ? $meta : null;
        $validated['include_in_sitemap'] = $request->has('include_in_sitemap');
        $validated['is_active'] = $request->has('is_active');

        Route::create($validated);

        // Clear cache and regenerate sitemap
        Cache::forget('routes:all');
        Cache::forget('routes:sitemap');
        $this->sitemapService->generate();

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Route created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $route = Route::findOrFail($id);
        return view('admin.routes.edit', compact('route'));
    }

    /**
     * Update route
     */
    public function updateWeb(Request $request, $id)
    {
        $route = Route::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|unique:routes,name,' . $id,
            'public_url' => 'required|string|unique:routes,public_url,' . $id,
            'component_path' => 'required|string',
            'route_type' => 'required|in:static,dynamic,listing',
            'include_in_sitemap' => 'boolean',
            'sitemap_priority' => 'nullable|numeric|between:0,1',
            'sitemap_changefreq' => 'nullable|in:always,hourly,daily,weekly,monthly,yearly,never',
            'is_active' => 'boolean',
            'display_order' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
            'og_image' => 'nullable|url',
        ]);

        // Store old URL for redirect
        $oldUrl = $route->public_url;
        $newUrl = $validated['public_url'];

        // Prepare meta data
        $meta = [];
        if ($request->meta_title) $meta['title'] = $request->meta_title;
        if ($request->meta_description) $meta['description'] = $request->meta_description;
        if ($request->meta_keywords) $meta['keywords'] = $request->meta_keywords;
        if ($request->og_image) $meta['og_image'] = $request->og_image;

        $validated['meta'] = !empty($meta) ? $meta : null;
        $validated['include_in_sitemap'] = $request->has('include_in_sitemap');
        $validated['is_active'] = $request->has('is_active');

        $route->update($validated);

        // Create redirect if URL changed
        if ($oldUrl !== $newUrl) {
            RouteRedirect::create([
                'route_id' => $route->id,
                'old_url' => $oldUrl,
                'new_url' => $newUrl,
                'status_code' => 301,
            ]);
        }

        // Clear cache and regenerate sitemap
        Cache::forget('routes:all');
        Cache::forget('routes:sitemap');
        $this->sitemapService->generate();

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Route updated successfully!');
    }

    /**
     * Delete route
     */
    public function destroyWeb($id)
    {
        $route = Route::findOrFail($id);

        if ($route->name === 'home') {
            return redirect()
                ->route('admin.routes.index')
                ->with('error', 'Cannot delete home route!');
        }

        $route->delete();

        Cache::forget('routes:all');
        Cache::forget('routes:sitemap');
        $this->sitemapService->generate();

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Route deleted successfully!');
    }

    /**
     * Show redirects for a route
     */
    public function showRedirects($id)
    {
        $route = Route::findOrFail($id);
        $redirects = $route->redirects()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.routes.redirects', compact('route', 'redirects'));
    }
}