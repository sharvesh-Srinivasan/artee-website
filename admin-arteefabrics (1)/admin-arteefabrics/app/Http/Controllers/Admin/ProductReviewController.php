<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Models\Product;
use Illuminate\Http\Request;
use App\DataTables\ProductReviewDataTable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
class ProductReviewController extends Controller
{
    public function index(ProductReviewDataTable $dataTable)
    {
        return $dataTable->render('admin.reviews.index');
    }

    public function create()
    {
        $products = Product::all();
        // return $products;
        return view('admin.reviews.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required',
            'review' => 'required',
            'status' => 'required',
            'review_date' => 'required',
            'customer_image_media_id' => 'nullable',
        ]);
        // return $request->all();

        $products = ProductReview::create($request->all());
        $products->customer_image = $file ?? null;
        $products->save();
        
        // Clear reviews cache for this product
        Cache::forget("reviews:product:{$request->product_id}");
        
        return redirect()->route('admin.reviews.index')->with('success', 'Review added');
    }

    public function edit(ProductReview $review)
    {
        $products = Product::all();
        return view('admin.reviews.create', compact('review', 'products'));
    }

    public function update(Request $request, ProductReview $review)
    {
        $request->validate([
            'customer_name' => 'required',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required',
            'review' => 'required',
            'status' => 'required',
            'review_date' => 'required',
        ]);
        
        // Clear reviews cache for this product so updated review appears immediately
        Cache::forget("reviews:product:{$review->product_id}");
        
        $review->update($request->all());
        
        // Also clear cache for new product if product was changed
        if ($request->product_id != $review->product_id) {
            Cache::forget("reviews:product:{$request->product_id}");
        }
        
        return redirect()->route('admin.reviews.index')->with('success', 'Review updated');
    }

    public function destroy(ProductReview $review)
    {
        $productId = $review->product_id;
        $review->delete();
        
        // Clear reviews cache for this product
        Cache::forget("reviews:product:{$productId}");
        
        return back()->with('success', 'Review deleted');
    }
} 