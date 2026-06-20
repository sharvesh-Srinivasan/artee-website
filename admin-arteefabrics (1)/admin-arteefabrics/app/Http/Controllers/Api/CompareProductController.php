<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompareProduct;
use App\Models\Product;

class CompareProductController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $compare = CompareProduct::with('product')->where('user_id', $user->id)->get();
        return response()->json($compare);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $request->validate(['product_id' => 'required|exists:products,id']);
        $compare = CompareProduct::firstOrCreate([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
        ]);
        $compare->load('product');
        return response()->json(['message' => 'Added to compare list', 'compare' => $compare]);
    }

    public function destroy(Request $request, $productId)
    {
        $user = $request->user();
        CompareProduct::where('user_id', $user->id)->where('product_id', $productId)->delete();
        return response()->json(['message' => 'Removed from compare list']);
    }
} 