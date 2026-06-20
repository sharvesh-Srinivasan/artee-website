<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PageCategory;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the homepage.
     */
    public function home()
    {
        try {
            $page = Page::getHomepage();

            if (!$page) {
                // Return a simple welcome page if no homepage is configured
                return response()->view('welcome', [], 200);
            }

            return view('pages.show', compact('page'));
        } catch (\Exception $e) {
            // If database tables don't exist, show a simple welcome page
            return response()->view('welcome', [], 200);
        }
    }

    /**
     * Display the specified page.
     */
    public function show($slug)
    {
        $page = Page::findBySlug($slug);

        if (!$page) {
            abort(404, 'Page not found.');
        }

        return view('pages.show', compact('page'));
    }

    /**
     * Get menu pages for navigation.
     */
    public static function getMenuPages()
    {
        return Page::getMenuPages();
    }

    /**
     * Get homepage data.
     */
    public static function getHomepageData()
    {
        return Page::getHomepage();
    }

    /**
     * API: Get pages grouped by category
     */
    public function apiPagesByCategory()
    {
        try {
            $categories = PageCategory::with([
                'pages' => function ($q) {
                    $q->published()->select('id', 'title', 'slug', 'category_id', 'type');
                }
            ])->get();

            $result = [];
            foreach ($categories as $category) {
                $pages = $category->pages->map(function ($page) {
                    return [
                        'id' => $page->id,
                        'title' => $page->title,
                        'slug' => $page->slug,
                        'category_id' => $page->category_id,
                    ];
                });

                if ($pages->count() > 0) {
                    $result[] = [
                        'category_id' => $category->id,
                        'category_name' => $category->name,
                        'pages' => $pages
                    ];
                }
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load pages'], 500);
        }
    }

    /**
     * API: Get page details by slug
     */
    public function apiPageBySlug($slug)
    {
        try {
            $page = Page::where('slug', $slug)->first();

            if (!$page) {
                return response()->json(['message' => 'Page not found'], 404);
            }

            return response()->json($page);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load page'], 500);
        }
    }
}
