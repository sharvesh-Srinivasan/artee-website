<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ProductReviewController extends Controller
{
    /**
     * Display a paginated listing of approved product reviews.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $page = $request->input('page', 1);
        
        // Cache reviews for 10 minutes
        $cacheKey = "reviews:all:page:{$page}:per_page:{$perPage}";
        
        $result = Cache::remember($cacheKey, 600, function () use ($perPage) {
            $reviews = ProductReview::with(['product', 'customerImageMedia', 'product.img_src_media'])
                ->where('status', 'approved')
                ->orderByDesc('review_date')
                ->paginate($perPage);

            $data = $reviews->getCollection()->transform(function ($review) {
                return $this->formatReview($review);
            });

            return [
                'data' => $data,
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
            ];
        });

        return response()->json($result);
    }

    /**
     * Get reviews for a specific product
     *
     * @param int $productId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByProduct($productId)
    {
        // Cache product-specific reviews for 10 minutes
        $cacheKey = "reviews:product:{$productId}";
        
        $result = Cache::remember($cacheKey, 600, function () use ($productId) {
            $reviews = ProductReview::with(['product', 'customerImageMedia', 'product.img_src_media'])
                ->where('product_id', $productId)
                ->where('status', 'approved')
                ->orderByDesc('review_date')
                ->get();

            $data = $reviews->map(function ($review) {
                return $this->formatReview($review);
            });

            // Calculate stats
            $totalReviews = $reviews->count();
            $averageRating = $totalReviews > 0 
                ? round($reviews->avg('rating'), 1) 
                : 0;

            $starCounts = [];
            for ($i = 5; $i >= 1; $i--) {
                $starCounts[$i] = $reviews->where('rating', $i)->count();
            }

            return [
                'data' => $data,
                'stats' => [
                    'total' => $totalReviews,
                    'average_rating' => $averageRating,
                    'star_counts' => $starCounts,
                ],
            ];
        });

        return response()->json($result);
    }

    /**
     * Format review data for API response
     */
    private function formatReview($review)
    {
        $imageData = json_decode(optional($review->customerImageMedia)->custom_properties, true);
        $imageUrl = $imageData['cdn_url'] ?? ($review->customer_image ? asset($review->customer_image) : null);

        $productImageData = json_decode(optional($review->product->img_src_media)->custom_properties, true);
        $productImageUrl = $productImageData['cdn_url'] ?? ($review->product->img_src_media ? asset($review->product->img_src_media) : null);

        return [
            'id' => $review->id,
            'customer_name' => $review->customer_name,
            'product_id' => $review->product_id,
            'product_title' => optional($review->product)->title,
            'product_slug' => optional($review->product)->slug,
            'rating' => $review->rating,
            'review' => $review->review,
            'review_date' => $review->review_date,
            'product_image' => $productImageUrl,
            'customer_image' => $imageUrl,
        ];
    }

 
    
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
        ]);

        $review = ProductReview::create([
            'customer_name' => $request->input('customer_name'),
            'product_id' => $request->input('product_id'),
            'rating' => $request->input('rating'),
            'review' => $request->input('review'),
            'review_date' => now(),
            'status' => 'pending', // New reviews are pending approval
        ]);

        return response()->json(['message' => 'Review submitted successfully and is pending approval.', 'review' => $review], 201);
    }
} 