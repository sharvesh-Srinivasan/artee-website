<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Navigation;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\BunnyCDNSerrvice;
use App\DataTables\ProductDataTable;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Coupon;
use App\Models\Media;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{

    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    // Unique cache key per filter combination — cached for 2 minutes
    $cacheKey = 'products_index_' . md5(json_encode($request->query()));

    $result = Cache::remember($cacheKey, 120, function () use ($request) {
        $query = Product::where('status', 1)->with(['productImages', 'productVariants', 'category']);

        // Price filter
        if ($request->has('min_price') && $request->has('max_price')) {
            $min = (float) $request->min_price;
            $max = (float) $request->max_price;
            $query->whereBetween('price', [$min, $max]);
        }

        // Category filter
        if ($request->has('category') && $request->category !== 'all') {
            $categorySlug = $request->category;
            $category = \App\Models\Category::where('slug', $categorySlug)->first();
            if ($category) {
                $categoryId = (int) $category->id;
                $query->whereRaw("JSON_CONTAINS(category_id, JSON_ARRAY(?))", [$categoryId]);
            }
        }

        // Availability filter
        if ($request->has('availability') && $request->availability !== 'all') {
            if ($request->availability == '1') {
                $query->where('stock', '>', 0);
            } else {
                $query->where(function ($q) {
                    $q->where('stock', '=', 0)->orWhereNull('stock');
                });
            }
        }

        // On Sale filter
        if ($request->has('on_sale') && $request->on_sale == '1') {
            $query->where('is_on_sale', 1);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low_high': $query->orderBy('price', 'asc'); break;
                case 'price_high_low': $query->orderBy('price', 'desc'); break;
                case 'newest':         $query->orderBy('created_at', 'desc'); break;
                case 'oldest':         $query->orderBy('created_at', 'asc'); break;
                default:               $query->latest();
            }
        } else {
            $query->latest();
        }

        $perPage  = $request->get('per_page', 12);
        $page     = $request->get('page', 1);
        $products = $query->paginate($perPage, ['*'], 'page', $page);

        $products->getCollection()->transform(function ($product) {
            return [
                'id'               => $product->id,
                'title'            => $product->title,
                'slug'             => $product->slug,
                'price'            => (float) $product->price,
                'oldPrice'         => (float) $product->old_price,
                'imgSrc'           => optional(json_decode(optional($product->img_src_media)->custom_properties, true))['cdn_url']
                                        ?? asset('storage/products/default.jpg'),
                'imgSrcAlt'        => $product->img_src_alt ?: $product->title,
                'imgHover'         => optional(json_decode(optional($product->img_hover_media)->custom_properties, true))['cdn_url']
                                        ?? null,
                'imgHoverAlt'      => $product->img_hover_alt ?: $product->title,
                'isOnSale'         => $product->is_on_sale,
                'salePercentage'   => $product->sale_percentage,
                'hotSale'          => $product->hot_sale,
                'small_description'=> $product->small_description,
                'big_description'  => $product->big_description,
                'newer_product'    => $product->is_new_arrival,
                'bestSeller'       => $product->is_best_seller,
                'countdown'        => $product->countdown,
                'category_id'      => $product->category_id,
                'parent_category'  => $product->parent,
                'category'         => $product->category,
                'colors'           => $product->colors,
                'sizes'            => $product->sizes,
                'images'           => $product->productImages,
                'variants'         => $product->productVariants,
                'stock'            => $product->stock ?? 0,
                'in_stock'         => ($product->stock ?? 0) > 0,
            ];
        });

        return [
            'data'       => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
                'from'         => $products->firstItem(),
                'to'           => $products->lastItem(),
            ],
        ];
    });

    return response()->json($result);
}


public function specialProducts()
{
    $query = Product::where('status' , 1)->with(['productImages', 'productVariants', 'category']);

    // Filter logic based on request parameter
    if (request()->has('type')) {
        switch (request()->type) {
            case 'on_sale':
                $query->where('is_on_sale', true);
                break;
            case 'new_arrivals':
                $query->where('is_new_arrival', true);
                break;
            case 'best_sellers':
                $query->where('is_best_seller', true);
                break;
            case 'all_special':
                // Sabhi special products (sale, new, bestseller)
                $query->where(function($q) {
                    $q->where('is_on_sale', true)
                      ->orWhere('is_new_arrival', true)
                      ->orWhere('is_best_seller', true);
                });
                break;
            default:
                // Default: all special products
                $query->where(function($q) {
                    $q->where('is_on_sale', true)
                      ->orWhere('is_new_arrival', true)
                      ->orWhere('is_best_seller', true);
                });
        }
    } else {
        // Agar type nahi specify kiya, toh sabhi special products
        $query->where(function($q) {
            $q->where('is_on_sale', true)
              ->orWhere('is_new_arrival', true)
              ->orWhere('is_best_seller', true);
        });
    }

    // Price filter (optional)
    if (request()->has('min_price') && request()->has('max_price')) {
        $min = (float) request()->min_price;
        $max = (float) request()->max_price;
        $query->whereBetween('price', [$min, $max]);
    }

    // Category filter (optional)
    if (request()->has('category') && request()->category !== 'all') {
        $categoryId = (int) request()->category;
        $query->whereRaw("JSON_CONTAINS(category_id, JSON_ARRAY(?))", [$categoryId]);
    }

    // Sorting
    if (request()->has('sort')) {
        switch (request()->sort) {
            case 'price_low_high':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->latest();
        }
    } else {
        $query->latest();
    }

    // Pagination
    $perPage = request()->get('per_page', 60);
    $page = request()->get('page', 1);

    $products = $query->paginate($perPage, ['*'], 'page', $page);

    // Transform data - SAME FORMAT as index method
    $products->getCollection()->transform(function ($product) {
        return [
            'id' => $product->id,
            'title' => $product->title,
            'slug' => $product->slug,
            'price' => (float) $product->price,
            'oldPrice' => (float) $product->old_price,
            'imgSrc' => optional(json_decode(optional($product->img_src_media)->custom_properties, true))['cdn_url'] 
                ?? asset('storage/products/default.jpg'),
            'imgSrcAlt' => $product->img_src_alt ?: $product->title,
            'imgHover' => optional(json_decode(optional($product->img_hover_media)->custom_properties, true))['cdn_url'] 
                ?? null,
            'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
            'isOnSale' => $product->is_on_sale,
            'salePercentage' => $product->sale_percentage,
            'hotSale' => $product->hot_sale,
            'small_description' => $product->small_description,
            'big_description' => $product->big_description,
            'newer_product' => $product->is_new_arrival,
            'bestSeller' => $product->is_best_seller,
            'countdown' => $product->countdown,
            'category_id' => $product->category_id,
            'parent_category' => $product->parent,
            'category' => $product->category,
            'colors' => $product->colors,
            'sizes' => $product->sizes,
            'images' => $product->productImages,
            'variants' => $product->productVariants,
        ];
    });

    // SAME response format
    return response()->json([
        'data' => $products->items(),
        'pagination' => [
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total(),
        ],
    ]);
}


public function randomProducts()
{
    $query = Product::where('status' , 1)->with(['productImages', 'productVariants', 'category']);

    // ✅ Filter out products with empty or null titles
    $query->where('title', '!=', '')
          ->whereNotNull('title');

    // Optional: Only show active/published products
    // $query->where('status', 'active'); // Uncomment if you have status field

    // ✅ Get random products - limit to 4
    $perPage = request()->get('per_page', 4);
    $products = $query->inRandomOrder()->limit($perPage)->get();

    // ✅ Fetch all categories at once (performance optimization)
    $allCategoryIds = [];
    foreach ($products as $product) {
        $ids = json_decode($product->category_id, true) ?? [];
        $allCategoryIds = array_merge($allCategoryIds, $ids);
    }
    $allCategoryIds = array_unique($allCategoryIds);
    
    $categories = \App\Models\Category::whereIn('id', $allCategoryIds)
        ->pluck('name', 'id')
        ->toArray();

    // Transform data
    $transformedProducts = $products->map(function ($product) use ($categories) {
        // Calculate sale percentage if not set
        $salePercentage = $product->sale_percentage;
        if (!$salePercentage && $product->is_on_sale && $product->old_price > $product->price) {
            $salePercentage = round((($product->old_price - $product->price) / $product->old_price) * 100);
        }

        // Get category names
        $categoryIds = json_decode($product->category_id, true) ?? [];
        $categoryNames = [];
        foreach ($categoryIds as $id) {
            if (isset($categories[$id])) {
                $categoryNames[] = $categories[$id];
            }
        }

        return [
            'id' => $product->id,
            'title' => $product->title,
            'slug' => $product->slug,
            'price' => (float) $product->price,
            'oldPrice' => (float) $product->old_price,
            'imgSrc' => optional(json_decode(optional($product->img_src_media)->custom_properties, true))['cdn_url'] 
                ?? asset('storage/products/default.jpg'),
            'imgSrcAlt' => $product->img_src_alt ?: $product->title,
            'imgHover' => optional(json_decode(optional($product->img_hover_media)->custom_properties, true))['cdn_url'] 
                ?? null,
            'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
            'isOnSale' => $product->is_on_sale,
            'salePercentage' => $salePercentage,
            'hotSale' => $product->hot_sale,
            'small_description' => $product->small_description,
            'big_description' => $product->big_description,
            'newer_product' => $product->is_new_arrival,
            'bestSeller' => $product->is_best_seller,
            'countdown' => $product->countdown,
            'category_id' => $product->category_id,
            'category_name' => implode(', ', $categoryNames),
            'parent_category' => $product->parent,
            'category' => $product->category,
            'colors' => $product->colors,
            'sizes' => $product->sizes,
            'images' => $product->productImages,
            'variants' => $product->productVariants,
        ];
    });

    return response()->json([
        'data' => $transformedProducts,
        'total' => $transformedProducts->count(),
    ]);
}


public function searchProducts()
{
    $query = Product::where('status' , 1)->with(['productImages', 'productVariants', 'category']);

    // ✅ Search query parameter
    $searchTerm = request()->get('q', '');

    if ($searchTerm) {
        $query->where(function($q) use ($searchTerm) {
            $q->where('title', 'LIKE', "%{$searchTerm}%")
              ->orWhere('small_description', 'LIKE', "%{$searchTerm}%")
              ->orWhere('big_description', 'LIKE', "%{$searchTerm}%")
              ->orWhere('slug', 'LIKE', "%{$searchTerm}%");
        });
    }

    // ✅ Filter out empty titles
    $query->where('title', '!=', '')
          ->whereNotNull('title');

    // Optional filters
    if (request()->has('min_price') && request()->has('max_price')) {
        $min = (float) request()->min_price;
        $max = (float) request()->max_price;
        $query->whereBetween('price', [$min, $max]);
    }

    if (request()->has('category') && request()->category !== 'all') {
        $categoryId = (int) request()->category;
        $query->whereRaw("JSON_CONTAINS(category_id, JSON_ARRAY(?))", [$categoryId]);
    }

    // Sorting
    if (request()->has('sort')) {
        switch (request()->sort) {
            case 'price_low_high':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->latest();
        }
    } else {
        // Default: most relevant (by title match)
        if ($searchTerm) {
            $query->orderByRaw("
                CASE 
                    WHEN title LIKE ? THEN 1
                    WHEN title LIKE ? THEN 2
                    ELSE 3
                END
            ", ["{$searchTerm}%", "%{$searchTerm}%"]);
        } else {
            $query->latest();
        }
    }

    // Pagination
    $perPage = request()->get('per_page', 8);
    $page = request()->get('page', 1);

    $products = $query->paginate($perPage, ['*'], 'page', $page);

    // ✅ Fetch all categories at once
    $allCategoryIds = [];
    foreach ($products as $product) {
        $ids = json_decode($product->category_id, true) ?? [];
        $allCategoryIds = array_merge($allCategoryIds, $ids);
    }
    $allCategoryIds = array_unique($allCategoryIds);
    
    $categories = \App\Models\Category::whereIn('id', $allCategoryIds)
        ->pluck('name', 'id')
        ->toArray();

    // Transform data
    $products->getCollection()->transform(function ($product) use ($categories) {
        // Calculate sale percentage
        $salePercentage = $product->sale_percentage;
        if (!$salePercentage && $product->is_on_sale && $product->old_price > $product->price) {
            $salePercentage = round((($product->old_price - $product->price) / $product->old_price) * 100);
        }

        // Get category names
        $categoryIds = json_decode($product->category_id, true) ?? [];
        $categoryNames = [];
        foreach ($categoryIds as $id) {
            if (isset($categories[$id])) {
                $categoryNames[] = $categories[$id];
            }
        }

        return [
            'id' => $product->id,
            'title' => $product->title,
            'slug' => $product->slug,
            'price' => (float) $product->price,
            'oldPrice' => (float) $product->old_price,
            'imgSrc' => optional(json_decode(optional($product->img_src_media)->custom_properties, true))['cdn_url'] 
                ?? asset('storage/products/default.jpg'),
            'imgSrcAlt' => $product->img_src_alt ?: $product->title,
            'imgHover' => optional(json_decode(optional($product->img_hover_media)->custom_properties, true))['cdn_url'] 
                ?? null,
            'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
            'isOnSale' => $product->is_on_sale,
            'salePercentage' => $salePercentage,
            'hotSale' => $product->hot_sale,
            'small_description' => $product->small_description,
            'big_description' => $product->big_description,
            'newer_product' => $product->is_new_arrival,
            'bestSeller' => $product->is_best_seller,
            'countdown' => $product->countdown,
            'category_id' => $product->category_id,
            'category_name' => implode(', ', $categoryNames),
            'parent_category' => $product->parent,
            'category' => $product->category,
            'colors' => $product->colors,
            'sizes' => $product->sizes,
            'images' => $product->productImages,
            'variants' => $product->productVariants,
        ];
    });

    return response()->json([
        'data' => $products->items(),
        'pagination' => [
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total(),
        ],
        'search_query' => $searchTerm,
    ]);
}

    /**
     * Display a listing of the resource with DataTables.
     */
    public function indexDataTable(ProductDataTable $dataTable)
    {
        return $dataTable->render('product-management');
    }

    /**
     * Display products with DataTables (alternative method)
     */
    public function datatable(ProductDataTable $dataTable)
    {
        return $dataTable->render('product-management');
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        // Validate incoming request
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'is_on_sale' => 'nullable|boolean',
            'sale_percentage' => 'nullable|numeric',
            'hot_sale' => 'nullable|boolean',
            'img_src' => 'nullable|string',
            'img_hover' => 'nullable|string',
            'sizes' => 'nullable|string',
            'colors' => 'nullable|string',
            'countdown' => 'nullable|integer',
        ]);

        // Create product
        $product = Product::create($validatedData);

        // Handle product variants (sizes/colors)
        $sizes = array_filter(array_map('trim', explode(',', $request->input('sizes', ''))));
        foreach ($sizes as $size) {
            ProductVariant::create([
                'product_id' => $product->id,
                'type' => 'Size',
                'value' => $size,
            ]);
        }
        $colors = array_filter(array_map('trim', explode(',', $request->input('colors', ''))));
        foreach ($colors as $color) {
            ProductVariant::create([
                'product_id' => $product->id,
                'type' => 'Color',
                'value' => $color,
            ]);
        }

        $product->save();

        return response()->json($product, 201);
    }

    /**
     * Display the specified product.
     */
    public function show($id)
    {
        $product = Product::with(['productImages', 'productVariants', 'category'])->findOrFail($id);

        // First image and hover fallback
        $imgSrc = $product->img_src ?: 'storage/products/default.jpg';
        $imgHover = $product->img_hover ?: $imgSrc;
        // $images = $product->productImages->map(fn($img) => asset('storage/' . $img->image_path));
        // dd($images);
        return response()->json([
            'id' => $product->id,
            'title' => $product->title,
            'price' => (float) $product->price,
            'small_description' => $product->small_description,
            'big_description' => $product->big_description,
            'oldPrice' => (float) $product->old_price,
            'imgSrc' => optional(json_decode(optional($product->img_src_media)->custom_properties, true))['cdn_url'] 
                ?? asset('storage/products/default.jpg'),
            'imgSrcAlt' => $product->img_src_alt ?: $product->title,
            'soldItem' => $product->solds_item,
            'category' => $product->category,

            'quantity' => $product->stock,
            'sku' => $product->sku,
            'vendor' => $product->vendor,
            'imgHover' => optional(json_decode(optional($product->img_hover_media)->custom_properties, true))['cdn_url'] 
                ?? asset('storage/products/default.jpg'),
            'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
            'isOnSale' => $product->is_on_sale,
            'salePercentage' => $product->sale_percentage,
            'hotSale' => $product->hot_sale,
            'newer_product' => $product->is_new_arrival,
            'bestSeller' => $product->is_best_seller,
            'countdown' => $product->countdown,
            'colors' => $product->colors,
            'sizes' => $product->sizes,
'images' => $product->productImages->map(function ($img) {
    $cdnUrl = optional(json_decode(optional($img->media)->custom_properties, true))['cdn_url'] 
        ?? asset('storage/products/default.jpg');

    return $cdnUrl;
}),

            'variants' => $product->productVariants->map(fn($variant) => [
                'type' => $variant->type,
                'value' => $variant->value,
            ]),
        ]);
    }

    /**
     * Display the specified product by slug (for frontend).
     */
        public function showBySlugOrId($value)
        {
            // Cache product for 5 minutes
            $cacheKey = "product:slug:{$value}";
            
            $product = Cache::remember($cacheKey, 300, function () use ($value) {
                return Product::with(['productImages', 'productImages.media', 'productVariants', 'category', 'img_src_media', 'img_hover_media'])
                    ->where('slug', $value)
                    ->orWhere('id', $value)
                    ->firstOrFail();
            });

            return $this->formatProductResponse($product);
        }


// ✅ Shared response formatter
    private function formatProductResponse($product)
    {
        $imgSrc = $product->img_src ?: 'storage/products/default.jpg';
        $imgHover = $product->img_hover ?: $imgSrc;

        $categoryIds = json_decode($product->category_id, true) ?? [];
        $categoryNames = [];
        
        if (is_array($categoryIds) && count($categoryIds) > 0) {
            $categoryNames = \App\Models\Category::whereIn('id', $categoryIds)
                ->pluck('name')
                ->toArray();
        }


        return response()->json([
            'success' => true,
            'data' => [
                'id' => $product->id,
                'slug' => $product->slug,
                'title' => $product->title,
                'price' => (float) $product->price,
                'small_description' => $product->small_description,
                'big_description' => $product->big_description,
                'oldPrice' => (float) $product->old_price,
                'imgSrc' => optional(json_decode(optional($product->img_src_media)->custom_properties, true))['cdn_url'] 
                    ?? asset('storage/products/default.jpg'),
                'imgSrcAlt' => $product->img_src_alt ?: $product->title,
                'soldItem' => $product->solds_item,
                'stock' => $product->stock,
                'sku' => $product->sku,
                'vendor' => $product->vendor,
                'imgHover' => optional(json_decode(optional($product->img_hover_media)->custom_properties, true))['cdn_url'] 
                    ?? null,
                'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
                'category_name' => implode(', ', $categoryNames),
                'isOnSale' => $product->is_on_sale,
                'weight' => $product->weight,
                'sample_price' => $product->sample_price,
                'salePercentage' => $product->sale_percentage,
                'hotSale' => $product->hot_sale,
                'newer_product' => $product->is_new_arrival,
                'bestSeller' => $product->is_best_seller,
                'countdown' => $product->countdown,
                'colors' => $product->colors,
                'sizes' => $product->sizes,
                'images' => $product->productImages->map(function ($img) {
                    $cdnUrl = optional(json_decode(optional($img->media)->custom_properties, true))['cdn_url'] 
                        ?? asset('storage/products/default.jpg');
                    return $cdnUrl;
                }),
                'variants' => $product->productVariants->map(fn($variant) => [
                    'type' => $variant->type,
                    'value' => $variant->value,
                ]),
            ]
        ]);
    }
    public function showBySlug($slug)
    {
        $product = Product::with(['productImages', 'productVariants', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Save SEO metadata
        \SEO\Seo::save($product, route('products.show', $product->slug), [
            'title' => $product->title,
            'images' => [
                $product->getImageUrl()
            ]
        ]);

        // Return view for frontend display
        return view('products.show', compact('product'));
    }

    public function frontindex()
    {
        $products = Product::with('productImages', 'productVariants')->get();
        return view('product-magement', compact('products'));
    }

    public function getChildren(Request $request)
    {
        try {
            $parentId = $request->input('parent_id');
            
            if (!$parentId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parent ID is required',
                    'data' => []
                ], 400);
            }
            
            $children = Category::where('parent_id', $parentId)
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);
            
            return response()->json([
                'success' => true,
                'data' => $children
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching categories: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    // Show form to add a product
    public function frontcreate()
    {

        $categories = Category::latest()->get();

        $part1 = strtoupper(Str::random(3));           // FPU
        $part2 = rand(10000, 99999) . Str::upper(Str::random(2)); // 62276GG
        $part3 = strtoupper(Str::random(2)) . rand(1, 9); // CO1

        $sku = $part1 . '-' . $part2 . '-' . $part3;


        // $sku = Str::random(10); // Generate a random SKU
        return view('product-create', compact('categories', 'sku'));

    }

    // Store new product with variants and images
    public function frontstore(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'is_on_sale' => 'nullable|boolean',
            'sale_percentage' => 'nullable|numeric',
            'hot_sale' => 'nullable|boolean',
            'sku' => 'required|unique:products,sku',
            'img_src_media_id' => 'nullable|exists:media,id', // Assuming you have a media table
            'img_hover_media_id' => 'nullable|exists:media,id',
            'img_src_alt' => 'nullable|string|max:255',
            'img_hover_alt' => 'nullable|string|max:255',
            'additional_images_media_ids' => 'nullable|string', // JSON string of media IDs
            'sizes' => 'nullable|string',
            'colors' => 'nullable|string',
            'countdown' => 'nullable|integer',
            'status' => 'integer',
            'is_new_arrival' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
            'weight' => 'nullable',
            'sample_price' => 'nullable',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Get media URLs if media IDs are provided
        $imgSrcPath = null;
        $imgHoverPath = null;

        if ($request->img_src_media_id) {
            $media = \App\Models\Media::find($request->img_src_media_id);
            $imgSrcPath = $media ? $media->url : null;
        }

        if ($request->img_hover_media_id) {
            $media = \App\Models\Media::find($request->img_hover_media_id);
            $imgHoverPath = $media ? $media->url : null;
        }

        // Create product with media IDs
        $product = Product::create([
            'title' => $request->title,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'is_on_sale' => $request->boolean('is_on_sale'),
            'sale_percentage' => $request->sale_percentage,
            'hot_sale' => $request->boolean('hot_sale'),
            // 'img_src' => $imgSrcPath,
            'img_src_media_id' => $request->img_src_media_id,
            'img_src_alt' => $request->img_src_alt,
            // 'img_hover' => $imgHoverPath,
            'img_hover_media_id' => $request->img_hover_media_id,
            'img_hover_alt' => $request->img_hover_alt,
            // 'sizes' => $request->sizes,
            // 'colors' => $request->colors,
            // 'countdown' => $request->countdown,
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'big_description' => $request->big_description,
            'small_description' => $request->small_description,
            'weight' => $request->weight,
            'status' => $request->status,
            'sample_price' => $request->sample_price,
            'stock' => $request->stock,
            'sku' => $request->sku,
            // 'vendor' => $request->vendor,
            'solds_item' => $request->solds_item,
            'category_id' => json_encode($request->category_id),
        ]);

        // Save SEO metadata
        \SEO\Seo::save($product, route('products.show', $product->slug), [
            'title' => $product->title,
            'images' => [
                $product->getImageUrl()
            ]
        ]);

        // Save product variants (Sizes)
        if ($request->sizes) {
            $sizes = explode(",", $request->sizes);
            foreach ($sizes as $size) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'type' => 'Size',
                    'value' => trim($size),
                ]);
            }
        }

        // Save product variants (Colors)
        if ($request->colors) {
            $colors = explode(",", $request->colors);
            foreach ($colors as $color) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'type' => 'Color',
                    'value' => trim($color),
                ]);
            }
        }

        // Handle additional images from media library
        if ($request->additional_images_media_ids) {
            $additionalMediaIds = json_decode($request->additional_images_media_ids, true);
            
            if (is_array($additionalMediaIds) && !empty($additionalMediaIds)) {
                // Filter out invalid IDs and get valid media IDs in one query
                $validMediaIds = \App\Models\Media::whereIn('id', $additionalMediaIds)
                                                ->pluck('id')
                                                ->toArray();
                
                // Bulk insert for better performance
                $productImages = [];
                foreach ($validMediaIds as $mediaId) {
                    $productImages[] = [
                        'product_id' => $product->id,
                        'media_id' => $mediaId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                
                if (!empty($productImages)) {
                    ProductImage::insert($productImages);
                }
            }
        }
        // Return JSON response for AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product created successfully!',
                'product' => $product
            ]);
        }

        return redirect()->route('product.index')
            ->with('message', 'Product created successfully!');
    }



    public function related($id)
    {
        $product = Product::findOrFail($id);

        // Get other random products (excluding the current one)
        $related = Product::where('id', '!=', $id)
            ->inRandomOrder()
            ->take(8)
            ->get();

        return response()->json($related);
    }

    public function filtered(Request $request)
    {
        $tab = $request->query('tab');

        $query = Product::with(['productImages', 'productVariants']);

        if ($tab === 'New Arrivals') {
            $query->where('is_new_arrival', true);
        } elseif ($tab === 'Best Seller') {
            $query->where('is_best_seller', true);
        } elseif ($tab === 'On Sale') {
            $query->where('is_on_sale', true);
        }

        return $query->paginate(10)->through(function ($product) {
            $imgSrc = $product->img_src ?: 'storage/products/default.jpg';
            $imgHover = $product->img_hover ?: $imgSrc;

            return [
                'id' => $product->id,
                'title' => $product->title,
                'price' => (float) $product->price,
                'oldPrice' => (float) $product->old_price,
                'imgSrc' => $imgSrc,
                'imgSrcAlt' => $product->img_src_alt ?: $product->title,
                'imgHover' => $imgHover,
                'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
                'small_description' => $product->small_description,
                'big_description' => $product->big_description,
                'isOnSale' => $product->is_on_sale,
                'newer_product' => $product->is_new_arrival,
                'bestSeller' => $product->is_best_seller,
                'salePercentage' => $product->sale_percentage,
                'hotSale' => $product->hot_sale,
                'countdown' => $product->countdown,
                'colors' => $product->colors,
                'sizes' => $product->sizes,
            ];
        });
    }


    // ProductController.php

    public function adminedit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::latest()->get();
        return view('product-create', compact('product', 'categories'));
    }

    public function adminupdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validate the input fields (excluding images for now)
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255|unique:products,sku,' . $product->id, // Allow the current SKU
            'small_description' => 'nullable|string',
            'big_description' => 'nullable|string',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'sale_percentage' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'solds_item' => 'nullable|integer',
            'is_on_sale' => 'nullable|boolean',
            'hot_sale' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sample_price' => 'nullable',
            'weight' => 'nullable',
            'status' => 'required',
            // 'vendor' => 'nullable|string',
            'slug' => 'nullable|string',
            'img_src_media_id' => 'nullable|exists:media,id', // For image media ID
            'img_hover_media_id' => 'nullable|exists:media,id', // For hover image media ID
        ]);

        // Separate variables for image paths
        $imgSrcPath = null;
        $imgHoverPath = null;

        // Handle image upload if provided
        if ($request->hasFile('img_src')) {
            $cdn = new BunnyCDNService();
            $imgSrcPath = $cdn->upload($request->file('img_src'), 'products');
        }

        if ($request->hasFile('img_hover')) {
            $cdn = new BunnyCDNService();
            $imgHoverPath = $cdn->upload($request->file('img_hover'), 'products');
        }

        // Prepare the data for update, including image media IDs
        $productData = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'sku' => $validated['sku'],
            'small_description' => $validated['small_description'],
            'big_description' => $validated['big_description'],
            'price' => $validated['price'],
            'old_price' => $validated['old_price'],
            'sale_percentage' => $validated['sale_percentage'],
            'stock' => $validated['stock'],
            'solds_item' => $validated['solds_item'],
            'sample_price' => $validated['sample_price'],
            'weight' => $validated['weight'],
            'status' => $validated['status'],
            'is_on_sale' => $request->boolean('is_on_sale'),
            'hot_sale' => $request->boolean('hot_sale'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_featured' => $request->boolean('is_featured'),
            // 'vendor' => $validated['vendor'],
            'slug' => $validated['slug'],
            'img_src_media_id' => $validated['img_src_media_id'],
            'img_hover_media_id' => $validated['img_hover_media_id'],
        ];

        // Update image paths if uploaded
        if ($imgSrcPath) {
            $productData['img_src'] = $imgSrcPath;
        }

        if ($imgHoverPath) {
            $productData['img_hover'] = $imgHoverPath;
        }

        // Update product details with the prepared data
        $product->update($productData);

        // Handle product variants (sizes/colors)
        \App\Models\ProductVariant::where('product_id', $product->id)->whereIn('type', ['Size', 'Color'])->delete();

        if ($request->sizes) {
            $sizes = array_filter(array_map('trim', explode(',', $request->input('sizes', ''))));
            foreach ($sizes as $size) {
                \App\Models\ProductVariant::create([
                    'product_id' => $product->id,
                    'type' => 'Size',
                    'value' => $size,
                ]);
            }
        }

        if ($request->colors) {
            $colors = array_filter(array_map('trim', explode(',', $request->input('colors', ''))));
            foreach ($colors as $color) {
                \App\Models\ProductVariant::create([
                    'product_id' => $product->id,
                    'type' => 'Color',
                    'value' => $color,
                ]);
            }
        }

        // Handle additional images from media library (JSON)
        if ($request->additional_images_media_ids) {
            $additionalMediaIds = json_decode($request->additional_images_media_ids, true);

            if (is_array($additionalMediaIds) && !empty($additionalMediaIds)) {
                // Delete old additional images
                \App\Models\ProductImage::where('product_id', $product->id)->delete();

                // Filter out invalid IDs and get valid media IDs in one query
                $validMediaIds = \App\Models\Media::whereIn('id', $additionalMediaIds)
                                                ->pluck('id')
                                                ->toArray();

                // Bulk insert for better performance
                $productImages = [];
                foreach ($validMediaIds as $mediaId) {
                    $productImages[] = [
                        'product_id' => $product->id,
                        'media_id' => $mediaId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (!empty($productImages)) {
                    ProductImage::insert($productImages);
                }
            }
        }

        // Save SEO metadata (using the same SEO handling logic from your frontstore method)
        \SEO\Seo::save($product, route('products.show', $product->slug), [
            'title' => $product->title,
            'images' => [$product->getImageUrl()]
        ]);

        return redirect()->route('product.index')->with('success', 'Product updated successfully!');
    }



    public function admindestroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('product.index')->with('success', 'Product deleted successfully!');
    }

    /**
     * DataTable AJAX endpoint for products
     */
    public function getData(ProductDataTable $dataTable)
    {
        return $dataTable->ajax();
    }


    public function getByCategory($id)
    {
        $page = request()->input('page', 1); // Default to page 1
        $perPage = request()->input('per_page', 10); // Default to 10 items per page
        $skip = ($page - 1) * $perPage;

        $products = Product::with(['productImages', 'productVariants', 'category'])
            ->where('category_id', $id)
            ->skip($skip)
            ->take($perPage)
            ->get()
            ->map(function ($product) {
                $imgSrc = $product->img_src ?: 'storage/products/default.jpg';
                $imgHover = $product->img_hover ?: $imgSrc;

                return [
                    'id' => $product->id,
                    'title' => $product->title,
                    'price' => (float) $product->price,
                    'oldPrice' => (float) $product->old_price,
                    'small_description' => $product->small_description,
                    'big_description' => $product->big_description,
                    'imgSrc' => $imgSrc,
                    'imgSrcAlt' => $product->img_src_alt ?: $product->title,
                    'imgHover' => $imgHover,
                    'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
                    'soldItem' => $product->solds_item,
                    'stock' => $product->stock,
                    'sku' => $product->sku,
                    'vendor' => $product->vendor,
                    'isOnSale' => $product->is_on_sale,
                    'salePercentage' => $product->sale_percentage,
                    'hotSale' => $product->hot_sale,
                    'newer_product' => $product->is_new_arrival,
                    'bestSeller' => $product->is_best_seller,
                    'countdown' => $product->countdown,
                    'category' => $product->category,
                    'colors' => $product->colors,
                    'sizes' => $product->sizes,
                    'images' => $product->productImages->map(fn($img) => asset('storage/' . $img->image_path)),
                    'variants' => $product->productVariants->map(fn($variant) => [
                        'type' => $variant->type,
                        'value' => $variant->value,
                    ]),
                ];
            });

        return response()->json([
            'data' => $products,
            'page' => (int) $page,
            'per_page' => (int) $perPage,
            'total' => Product::where('category_id', $id)->count(), // for frontend pagination
        ]);
    }

    public function withProducts()
    {
        // pehle navigation record nikal lo
        $navigation = Navigation::first();
        $navCategories = collect($navigation->categories ?? []);

        $categories = Category::with([
            'products' => function ($q) {
                $q->latest()->take(5); // limit products per category
            },
            'category_media'
        ])->get()
        ->map(function ($category) use ($navCategories) {
            $cdnUrl = null;

            if ($category->category_media && $category->category_media->custom_properties) {
                $customProps = json_decode($category->category_media->custom_properties, true);
                $cdnUrl = $customProps['cdn_url'] ?? null;
            }

            // navigation table se is category ka record nikal lo
            $navCat = $navCategories->firstWhere('id', (string) $category->id);

            return [
                'id'       => $category->id,
                'name'     => $category->name,
                'slug'     => $category->slug,
                'cdn_url'  => $cdnUrl,
                'active'   => $navCat['active'] ?? "false",
                'order'    => $navCat['order'] ?? 999,
                'products' => $category->products->map(function ($product) {
                    return [
                        'id'    => $product->id,
                        'title' => $product->title,
                    ];
                })
            ];
        })
        // sirf active categories hi lo
        ->filter(fn ($cat) => $cat['active'] === "true")
        // order ke hisaab se sort karo
        ->sortBy('order')
        ->values();

        return response()->json([
            'data' => $categories
        ]);
    }




    private function transformProduct($product)
    {
        return [
            'id' => $product->id,
            'title' => $product->title,
            'price' => (float) $product->price,
            'oldPrice' => (float) $product->old_price,
            'imgSrc' => $product->img_src ?: 'storage/products/default.jpg',
            'imgSrcAlt' => $product->img_src_alt ?: $product->title,
            'imgHover' => $product->img_hover ?: $product->img_src,
            'imgHoverAlt' => $product->img_hover_alt ?: $product->title,
            'isOnSale' => $product->is_on_sale,
            'salePercentage' => $product->sale_percentage,
            'hotSale' => $product->hot_sale,
            'small_description' => $product->small_description,
            'big_description' => $product->big_description,
            'newer_product' => $product->is_new_arrival,
            'bestSeller' => $product->is_best_seller,
            'countdown' => $product->countdown,
            'category' => $product->category,
            'colors' => $product->colors,
            'sizes' => $product->sizes,
            'images' => $product->productImages,
            'variants' => $product->productVariants,
        ];
    }

// Add these methods in your ProductController

/**
 * Get Log File Storage Size
 */
public function getLogStorageSize()
{
    try {
        $logFile = storage_path('logs/laravel.log');
        
        if(file_exists($logFile)) {
            $size = filesize($logFile);
            $sizeInMB = round($size / (1024 * 1024), 2);
            $sizeInKB = round($size / 1024, 2);
            
            $displaySize = $sizeInMB > 0 ? $sizeInMB . ' MB' : $sizeInKB . ' KB';
            
            return response()->json([
                'success' => true,
                'size' => $displaySize,
                'bytes' => $size
            ]);
        }
        
        return response()->json([
            'success' => true,
            'size' => '0 KB',
            'bytes' => 0
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Clear Cache Inline (Wrapper for existing method)
 */
public function clearCacheInline()
{
    try {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        
        return response()->json([
            'success' => true, 
            'message' => 'Cache cleared successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Clear Logs Inline (Wrapper for existing method)
 */
public function clearLogsInline()
{
    try {
        $logFile = storage_path('logs/laravel.log');
        
        if(file_exists($logFile)) {
            file_put_contents($logFile, '');
            
            return response()->json([
                'success' => true, 
                'message' => 'Logs cleared successfully'
            ]);
        }
        
        return response()->json([
            'success' => false, 
            'message' => 'Log file not found'
        ], 404);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

}

class CouponController extends Controller
{
    public function index()
    {
        return response()->json(Coupon::all());
    }
}
