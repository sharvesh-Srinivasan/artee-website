<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\BunnyCDNService;
use App\DataTables\CategoryDataTable;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function frontend()
    {
        // Fetch categories with count of related products
        $categories = Category::with('media')->withCount('products')
            ->paginate(8); // paginate by 8 per page, adjust as needed

        $categories->getCollection()->transform(function ($category) {
            return [
                'id' => $category->id,
                'title' => $category->name,
                'count' => $category->products_count,
                'imgSrc' => $category->image,
                'alt' => $category->image_alt ?: $category->name,
            ];
        });

        return response()->json($categories);
    }

    public function index(CategoryDataTable $dataTable)
    {
        $totalCategories = Category::count();
        return $dataTable->render('admin.categories.index' , compact('totalCategories'));
    }

    /**
     * Display categories with DataTables (alternative method)
     */
    public function datatable(CategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.categories.index');
    }

    public function create()
    {
        $data['categories'] = Category::where('parent_id' , 0)->latest()->get();
        return view('admin.categories.create' , $data);
    }

    public function store(Request $request)
    {
        \Log::info('Category store request:', $request->all());

        $validatedData = $request->validate([
            'parent_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
            'description_2' => 'nullable|string|max:500',
            'media_id' => 'nullable|integer',
            'image_alt' => 'nullable|string|max:255'
        ]);

        // Convert empty strings to null so the model can handle auto-generation
        if (empty($validatedData['meta_title'])) {
            $validatedData['meta_title'] = null;
        }
        if (empty($validatedData['meta_description'])) {
            $validatedData['meta_description'] = null;
        }

        \Log::info('Category store validated data:', $validatedData);

        $category = Category::create($validatedData);

        \Log::info('Category created:', $category->toArray());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        $categories = Category::where('parent_id' , 0)->where('id' , '!=' , $category->id)->latest()->get();
        return view('admin.categories.create', compact('category' , 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        \Log::info('Category update request:', $request->all());

        $validatedData = $request->validate([
            'parent_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
            'description_2' => 'nullable|string|max:500',
            'media_id' => 'nullable|integer',
            'image_alt' => 'nullable|string|max:255'
        ]);

        // Convert empty strings to null so the model can handle auto-generation
        if (empty($validatedData['meta_title'])) {
            $validatedData['meta_title'] = null;
        }
        if (empty($validatedData['meta_description'])) {
            $validatedData['meta_description'] = null;
        }

        \Log::info('Category update validated data:', $validatedData);

        $category->update($validatedData);

        \Log::info('Category updated:', $category->fresh()->toArray());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted');
    }

    /**
     * Display the specified category by slug (for frontend).
     */
    public function show($slug)
    {
        $category = Category::with('products')
            ->where('slug', $slug)
            ->firstOrFail();

        // Save SEO metadata
        \SEO\Seo::save($category, route('categories.show', $category->slug), [
            'title' => $category->name,
            'images' => [
                $category->getImageUrl()
            ]
        ]);

        // Return view for frontend display
        return view('categories.show', compact('category'));
    }

    public function getData(CategoryDataTable $dataTable)
    {

        $categories = Category::query();
        return $dataTable->dataTable($categories);
    }

    public function updateStock(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'stock' => 'required|integer|min:0'
    ]);

    try {
        $product = Product::findOrFail($request->product_id);
        $product->stock = $request->stock;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully',
            'new_stock' => $product->stock
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update stock: ' . $e->getMessage()
        ], 500);
    }
}
}
