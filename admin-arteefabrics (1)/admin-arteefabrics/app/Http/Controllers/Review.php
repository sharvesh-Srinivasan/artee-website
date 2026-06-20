<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductReview;
use App\Models\Product;
class Review extends Controller
{
    //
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
        ]);
        return $request->all();
        ProductReview::create($request->all());
        return redirect()->route('admin.reviews.index')->with('success', 'Review added');
    }
}
