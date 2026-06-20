<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;

class WishlistController extends Controller
{
   public function index(Request $request)
    {
        $user = $request->user();

        $wishlist = Wishlist::with(['product.img_src_media'])
            ->where('user_id', auth()->id())
            ->get()
            ->map(function ($item) {
                $product = $item->product;

                // Default null
                $cdnUrl = null;

                if ($product && $product->img_src_media) {
                    $customProperties = json_decode($product->img_src_media->custom_properties, true);
                    $cdnUrl = $customProperties['cdn_url'] ?? null;
                }

                return [
                    'product' => [
                        'id' => $product->id,
                        'title' => $product->title,
                        'slug' => $product->slug,
                        'price' => $product->price,
                        'oldPrice' => $product->old_price,
                        'imgSrc' => $cdnUrl, 
                        'imgSrcAlt' => $product->img_src_alt,
                        'imgHover' => $product->hover_img,
                        'imgHoverAlt' => $product->hover_img_alt,
                        'isOnSale' => $product->is_on_sale,
                        'salePercentage' => $product->sale_percentage,
                        'hotSale' => $product->hot_sale,
                        'small_description' => $product->small_description,
                        'big_description' => $product->big_description,
                        'newer_product' => $product->newer_product,
                        'bestSeller' => $product->best_seller,
                        'countdown' => $product->countdown,
                        'category' => $product->category,
                        'parent_category' => $product->parent,
                        'colors' => $product->colors,
                        'sizes' => $product->sizes,
                    ]
                ];
            });

        return response()->json([
            'wishlist' => $wishlist
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $request->validate(['product_id' => 'required|exists:products,id']);
        $wishlist = Wishlist::firstOrCreate([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
        ]);
        return response()->json(['message' => 'Added to wishlist', 'wishlist' => $wishlist]);
    }

    public function destroy(Request $request, $productId)
    {
        $user = $request->user();
        Wishlist::where('user_id', $user->id)->where('product_id', $productId)->delete();
        return response()->json(['message' => 'Removed from wishlist']);
    }
} 