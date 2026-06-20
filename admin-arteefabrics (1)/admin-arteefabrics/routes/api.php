<?php

use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\PageBuilderController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\RouteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ShippingController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\WishlistController;

// Test API endpoint
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is working!',
        'timestamp' => now()->toISOString(),
        'env' => app()->environment(),
        'version' => app()->version()
    ]);
});
use App\Http\Controllers\Api\CompareProductController;
use App\Http\Controllers\Api\SquarePaymentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BlogApiController;
use App\Http\Controllers\Api\FooterApiController;
use App\Http\Controllers\Api\TaxApiController;
use App\Http\Controllers\Api\SitemapController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\TermsController;
use App\Http\Controllers\Api\AboutController;
use App\Http\Controllers\Api\MagentoTestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/




Route::prefix('magento')->group(function () {
    
    // Existing category routes...
    Route::get('/sync-categories', [MagentoTestController::class, 'syncCategories']);
    Route::get('/categories', [MagentoTestController::class, 'getCategories']);

    // ===== PRODUCTS ENDPOINTS =====
    
    Route::post('/sync-products', [MagentoTestController::class, 'syncProducts']);
    Route::get('/sync-products', [MagentoTestController::class, 'syncProducts']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('navigation' , [NavigationController::class, 'apiIndex']);
Route::get('/products/filtered', [ProductController::class, 'filtered']);
Route::apiResource('products', ProductController::class);
Route::get('products/slug/{slug}', [ProductController::class, 'showBySlugOrId']);
Route::get('special-products', [ProductController::class, 'specialProducts']);
Route::get('random-products', [ProductController::class, 'randomProducts']);
Route::get('search-products', [ProductController::class, 'searchProducts']);
Route::get('/products/{id}/related', [ProductController::class, 'related']);
Route::get('/categories/{id}/products', [ProductController::class, 'getByCategory']);
Route::get('/categories-with-products', [ProductController::class, 'withProducts']);
Route::get('sub-categories/{id}' , [\App\Http\Controllers\Api\CategoryController::class, 'subCategories']);
Route::get('subcategories' , [\App\Http\Controllers\Api\CategoryController::class, 'subCategory']);

Route::get('url' , [\App\Http\Controllers\Admin\PageUrlController::class, 'pageUrls']);

Route::get('page/{slug}' , [PageBuilderController::class, 'getPageData']);

// Route module endpoints
Route::get('/routes', [RouteController::class, 'index']);
Route::get('/routes/sitemap', [RouteController::class, 'sitemap']);
Route::get('/routes/resolve', [RouteController::class, 'resolve']);

// Sitemap endpoints
Route::get('/sitemap/stats', [SitemapController::class, 'stats']);
Route::post('/sitemap/generate', [SitemapController::class, 'generate']);

// Contact
Route::post('/contact', [ContactController::class, 'submitContactForm']);

// routes/api.php

Route::get('/recommended-products', function (Request $request) {
    $cartIds = explode(',', $request->query('cart_ids', ''));

    // Example logic: just return latest 5 excluding cart items
    $products = \App\Models\Product::whereNotIn('id', $cartIds)
        ->latest()
        ->take(5)
        ->get();

    return $products->map(function ($product) {
        return [
            'id' => $product->id,
            'title' => $product->title,
            'price' => $product->price,
            'imgSrc' => $product->img_src ?: asset('storage/products/default.jpg'),
        ];
    });
});



Route::post('/register', [AuthController::class, 'register']);


Route::post('/login', [AuthController::class, 'login']);

// routes/api.php
Route::get('/hero-slides', [HeroSliderController::class, 'apiIndex']);


Route::get('/categories', [CategoryController::class, 'frontend']);


Route::get('/seo/{slug}', [SeoController::class, 'getPageSeo']);


Route::prefix('coupons')->group(function () {
    Route::post('/apply', [CouponController::class, 'apply']);
    Route::post('/remove', [CouponController::class, 'remove']);
    Route::get('/available', [CouponController::class, 'available']);
    Route::post('/validate', [CouponController::class, 'validateCoupon']);
    Route::get('/applied', [CouponController::class, 'getApplied']);
});
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::get('/cart/update/{productId}', [CartController::class, 'update']);
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove']);
Route::delete('/cart/clear', [CartController::class, 'clear']);
Route::put('/cart/update-variants/{product_id}', [CartController::class, 'updateVariants']);
Route::get('/address', [UserController::class, 'getAddresses']);
Route::get('/default_address', [UserController::class, 'defaultAddress']);
Route::post('/address', [UserController::class, 'addAddress']);
Route::put('/address/{id}', [UserController::class, 'updateAddress']);
Route::get('shippings', [ShippingController::class, 'getShipping']);
Route::delete('/address/{id}', [UserController::class, 'deleteAddress']);



Route::middleware('auth:sanctum')->group(function () {
Route::post('/placeOrder', [CartController::class, 'placeOrder']);
Route::post('/orderPayment', [CartController::class, 'orderPayment']);
Route::get('/myOrders', [CartController::class, 'myOrders']);
Route::get('/orders/{id}', [CartController::class, 'getOrderDetails']);

    Route::post('/cart/merge', [CartController::class, 'merge']);

    // routes/api.php




    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user-profile', [UserController::class, 'userProfile']);
    Route::post('/update-profile', [UserController::class, 'updateProfileApi']);



    // User address management

    // Wishlist
    Route::get('wishlist', [WishlistController::class, 'index']);
    Route::post('wishlist', [WishlistController::class, 'store']);
    Route::delete('wishlist/{product}', [WishlistController::class, 'destroy']);

    // Compare Product
    Route::get('compare', [CompareProductController::class, 'index']);
    Route::post('compare', [CompareProductController::class, 'store']);
    Route::delete('compare/{product}', [CompareProductController::class, 'destroy']);
});

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::post('pay/square', [SquarePaymentController::class, 'pay']);
Route::any('square/webhook', [SquarePaymentController::class, 'webhook']);

Route::get('/pages/grouped-by-category', [PageController::class, 'apiPagesByCategory']);

Route::get('/pages/{slug}', [PageController::class, 'apiPageBySlug']);

Route::prefix('blog')->group(function () {
    Route::get('/posts', [BlogApiController::class, 'index']);
    Route::get('/category', [BlogApiController::class, 'category']);
    Route::get('/posts/{slug}', [BlogApiController::class, 'show']);
    Route::get('/posts/{slug}/gallery', [BlogApiController::class, 'gallery']);
});

// Customer reviews API
Route::get('/reviews', [\App\Http\Controllers\Api\ProductReviewController::class, 'index']);
Route::get('/reviews/product/{productId}', [\App\Http\Controllers\Api\ProductReviewController::class, 'getByProduct']);
Route::post('/reviews/store', [\App\Http\Controllers\Api\ProductReviewController::class, 'store']);

Route::get('/footer', [FooterApiController::class, 'show']);
Route::get('/support/session', [FooterApiController::class, 'supportSession']);

// Tax API
Route::get('/taxes', [TaxApiController::class, 'index']);
Route::get('/taxes/{state}', [TaxApiController::class, 'show']);

// Sitemap API - for React frontend
// Route::get('/sitemap', [SitemapController::class, 'index']);
// Route::get('/sitemap/stats', [SitemapController::class, 'stats']);
// Route::get('/sitemap/config', [SitemapController::class, 'config']);
// Route::post('/sitemap/generate', [SitemapController::class, 'generate']);
Route::get('/menu', [MenuController::class, 'index']);
Route::post('order-tracking', [MenuController::class, 'orderTracking']);
Route::get('/banner-collection', [MenuController::class, 'bannerCollection']);

// Settings API - Read-only endpoints
Route::get('settings', [SettingController::class, 'index']);
Route::get('settings/{key}', [SettingController::class, 'show']);
Route::get('settings/group/{prefix}', [SettingController::class, 'group']);

// Settings API - Update endpoints (protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('settings/update', [SettingController::class, 'update']);
    Route::post('settings/header-code', [SettingController::class, 'updateHeaderCode']);
    Route::post('settings/footer-code', [SettingController::class, 'updateFooterCode']);
});
// Product Category API
Route::prefix('categories')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\CategoryController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\Api\CategoryController::class, 'show']);
    Route::get('/slug/{slug}', [\App\Http\Controllers\Api\CategoryController::class, 'getBySlug']);
    Route::get('/{id}/seo', [\App\Http\Controllers\Api\CategoryController::class, 'getSeoData']);
});

