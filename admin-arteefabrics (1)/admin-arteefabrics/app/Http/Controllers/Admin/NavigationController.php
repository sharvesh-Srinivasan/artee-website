<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class NavigationController extends Controller
{
    public function index()
    {
        $items = NavigationItem::whereNull('parent_id')
            ->with(['children', 'media'])
            ->orderBy('order')
            ->get();
            
        return view('admin.navigation.index', compact('items'));
    }

    public function searchProducts(Request $request)
    {
        $search = $request->get('search', '');
        $page = $request->get('page', 1);
        $perPage = 20;

        $products = Product::where('title', 'LIKE', "%{$search}%")
            ->select('id', 'title', 'slug')
            ->paginate($perPage);

        return response()->json($products);
    }

    public function searchCategories(Request $request)
    {
        $search = $request->get('search', '');
        $page = $request->get('page', 1);
        $perPage = 20;

        $categories = Category::where('name', 'LIKE', "%{$search}%")
            ->select('id', 'name', 'slug')
            ->paginate($perPage);

        return response()->json($categories);
    }

    public function save(Request $request)
    {
        $items = $request->input('items', []);

        // Delete all existing items
        NavigationItem::query()->delete();

        // Save new items
        $this->saveItemsRecursive($items, null);

        return response()->json(['success' => true, 'message' => 'Navigation saved successfully']);
    }

    private function saveItemsRecursive($items, $parentId, $order = 0)
    {
        foreach ($items as $index => $item) {
            $navigationItem = NavigationItem::create([
                'parent_id' => $parentId,
                'title' => $item['title'],
                'slug' => $item['slug'] ?? null,
                'type' => $item['type'],
                'reference_id' => $item['reference_id'] ?? null,
                'url' => $item['url'] ?? null,
                'media_id' => $item['media_id'] ?? null,
                'image' => $item['image'] ?? null,
                'order' => $order + $index,
                'is_active' => true,
            ]);

            if (!empty($item['children'])) {
                $this->saveItemsRecursive($item['children'], $navigationItem->id);
            }
        }
    }

    // Yeh method ab remove kar sakte hain ya optional rakh sakte hain
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $path = $request->file('image')->store('navigation', 'public');
        
        return response()->json([
            'success' => true,
            'url' => Storage::url($path),
            'path' => $path
        ]);
    }
    public function apiIndex()
    {
        try {
            // Cache navigation for 30 minutes
            $result = Cache::remember('navigation:api', 1800, function () {
                // Load navigation with nested relationships
                $items = NavigationItem::with([
                    'media',
                    'children' => function($query) {
                        $query->where('is_active', true)
                              ->orderBy('order')
                              ->with([
                                  'media',
                                  'children' => function($subQuery) {
                                      $subQuery->where('is_active', true)
                                               ->orderBy('order')
                                               ->with('media');
                                  }
                              ]);
                    }
                ])
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('order')
                ->get();

                // Transform data to include additional info
                $transformedItems = $items->map(function($item) {
                    return $this->transformNavigationItem($item);
                });

                return [
                    'success' => true,
                    'data' => $transformedItems,
                    'meta' => [
                        'total_items' => $items->count(),
                        'timestamp' => now()->toISOString()
                    ]
                ];
            });

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching navigation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Transform navigation item with proper URLs and children
     */
    private function transformNavigationItem($item)
    {
        $data = [
            'id' => $item->id,
            'title' => $item->title,
            'type' => $item->type,
            'url' => $this->getNavigationUrl($item),
            'image_url' => $item->image_url,
            'order' => $item->order,
            'has_children' => $item->children->isNotEmpty(),
        ];

        // Add children recursively if they exist
        if ($item->children->isNotEmpty()) {
            $data['children'] = $item->children->map(function($child) {
                return $this->transformNavigationItem($child);
            });
        }

        return $data;
    }

    /**
     * Get proper URL based on navigation item type
     */
    private function getNavigationUrl($item)
    {
        switch ($item->type) {
            case 'product':
                return $item->slug ? "/products/{$item->slug}" : null;
            
            case 'category':
                return $item->slug ? "/category/{$item->slug}" : null;
            
            case 'custom':
                return $item->url;
            
            default:
                return null;
        }
    }
}