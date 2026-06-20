<?php


use App\Http\Controllers\Admin\AbondaneController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\OldRedirectController;
use App\Http\Controllers\Admin\PageBuilderController;
use App\Http\Controllers\Admin\PageUrlController;
use App\Http\Controllers\Admin\RouteManagementController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\BunnyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Api\SitemapController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SupportSessionController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\SMTPController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\BanncerCollectionController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\Admin\SettingController;



// Login and logout routes (public)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');


// Route::post('/admin/backup/run', function () {
//     Artisan::call('backup:run');
//     return back()->with('success', 'Backup created successfully!');
// })->name('admin.backup.run');


Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
// Sitemap route (public) - for search engines
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');

// Redirect root to login if not authenticated, dashboard if authenticated
Route::get('/', function() {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('login');
    }
});

// All other routes require authentication
Route::middleware(['web', 'auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('abondon' , [AbondaneController::class, 'index'])->name('admin.abondon.index');

    Route::get('bunny' , [BunnyController::class, 'index'])->name('admin.bunny.index');
    Route::post('bunny/save' , [BunnyController::class, 'save'])->name('admin.bunny.save');

    Route::get('/admin', function() {
        return redirect()->route('admin.dashboard');
    });


    Route::get('/order/incomplete', [OrderController::class, 'incomplete'])->name('admin.cart.index');
    Route::get('/order/returns', function () {
        return view('returnorder');
    });
    Route::get('/order/shipment', function () {
        return view('shipments');
    });
    Route::get('/order/invoices', function () {
        return redirect()->route('admin.invoices.index');
    });
    Route::get('/category/magement', function () {
        return view('category');
    });
    Route::get('/brand/magement', function () {
        return view('brand');
    });
    Route::get('/pages/magement', function () {
        return view('pages');
    });


    Route::get('/test-password', [AuthController::class, 'testPassword']);

    Route::get('/categories/children', [ProductController::class, 'getChildren'])->name('categories.children');
    Route::get('/product/magement', [ProductController::class, 'indexDataTable'])->name('product.index');
    Route::post('/product/magement', [ProductController::class, 'frontstore']);
    Route::get('/product/create', [ProductController::class, 'frontcreate'])->name('product.create');
    // Route::resource('product', \App\Http\Controllers\Api\ProductController::class);
    Route::get('/product/{id}/edit', [ProductController::class, 'adminedit'])->name('product.edit');
    Route::put('/product/{id}', [ProductController::class, 'adminupdate'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'admindestroy'])->name('product.destroy');
    Route::post('/clear-cache-inline', [ProductController::class, 'clearCacheInline'])->name('products.clear.cache');
    Route::post('/clear-logs-inline', [ProductController::class, 'clearLogsInline'])->name('products.clear.logs');
    Route::get('/log-storage-size', [ProductController::class, 'getLogStorageSize'])->name('products.log.size');
    // routes/web.php

    Route::prefix('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'store', 'show']);
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
            Route::get('/users/users-data', [UserController::class, 'getUsersData'])->name('users.users-data');
    Route::get('/users/admins-data', [UserController::class, 'getAdminsData'])->name('users.admins-data');
    Route::get('/users/superadmins-data', [UserController::class, 'getSuperAdminsData'])->name('users.superadmins-data');
        Route::post('users/{user}/block-toggle', [UserController::class, 'toggleBlock'])->name('users.block-toggle');

        // DataTable routes
        // Route::get('products-datatable', [ProductController::class, 'indexDataTable'])->name('products.datatable');
        Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class);
        Route::get('transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('admin.transactions.index');
        Route::get('transactions/{id}', [\App\Http\Controllers\Admin\TransactionController::class, 'show'])->name('admin.transactions.show');
        Route::get('transactions/data', [\App\DataTables\TransactionDataTable::class, 'ajax'])->name('admin.transactions.data');
        Route::post('refund/{transactionId}', [\App\Http\Controllers\Admin\TransactionController::class, 'store'])->name('admin.refunds.store');

        Route::get('/page-urls', [PageUrlController::class, 'index'])->name('page-urls.index');
        Route::get('/page-urls/{id}', [PageUrlController::class, 'edit'])->name('page-urls.edit');
        Route::put('/page-urls/{id}', [PageUrlController::class, 'update'])->name('page-urls.update');

    
        Route::prefix('page-builder')->name('page-builder.')->group(function () {
            Route::get('/', [PageBuilderController::class, 'index'])->name('index');
            Route::get('/editor', [PageBuilderController::class, 'editor'])->name('create');
            Route::get('/editor/{id}', [PageBuilderController::class, 'editor'])->name('edit');
            Route::post('/save', [PageBuilderController::class, 'save'])->name('save');
            Route::delete('/delete/{id}', [PageBuilderController::class, 'destroy'])->name('destroy');
            Route::delete('/destroy/{id}', [PageBuilderController::class, 'delete'])->name('delete');
            Route::get('/view/{slug}', [PageBuilderController::class, 'show'])->name('show');
        });

        Route::name('admin.')->group(function () {
            // Route Management
            Route::get('/routes', [RouteManagementController::class, 'indexWeb'])->name('routes.index');
            Route::get('/routes/create', [RouteManagementController::class, 'create'])->name('routes.create');
            Route::post('/routes', [RouteManagementController::class, 'storeWeb'])->name('routes.store');
            Route::get('/routes/{id}/edit', [RouteManagementController::class, 'edit'])->name('routes.edit');
            Route::put('/routes/{id}', [RouteManagementController::class, 'updateWeb'])->name('routes.update');
            Route::delete('/routes/{id}', [RouteManagementController::class, 'destroyWeb'])->name('routes.destroy');
            Route::get('/routes/{id}/redirects', [RouteManagementController::class, 'showRedirects'])->name('routes.redirects');

            // Old Redirect
            Route::resource('old-redirects', OldRedirectController::class)->except(['show']);
        
            // Contact
            Route::get('contacts', [ContactController::class , 'index'])->name('contacts.index');
        });

        // Public page view
        Route::get('/page/{slug}', [PageBuilderController::class, 'show'])->name('pages.show');
    });




    // Hero sliders - using DataTables
    Route::resource('hero-sliders', \App\Http\Controllers\Admin\HeroSliderController::class)->except(['show']);

    // Categories - using DataTables
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
    // Orders - using DataTables
    Route::get('orders', [OrderController::class, 'datatable'])->name('admin.orders');
    Route::get('order/edit/{id}', [OrderController::class, 'edit'])->name('admin.orders.edit');

    Route::get('cart/{id}/edit', [OrderController::class, 'edit'])->name('cart.edit');
    Route::put('cart/{id}', [OrderController::class, 'update'])->name('admin.cart.update');
    Route::delete('cart/{id}', [OrderController::class, 'destroy'])->name('cart.destroy');

    Route::get('/admin/order_view/{id}', [OrderController::class, 'getOrderDetails'])->name('admin.orders.getOrderDetails');

    // Shipping zones - using DataTables
    Route::resource('admin/shipping-zones', \App\Http\Controllers\ShippingZoneController::class);
    Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

    // Admin SEO routes
    // Route::prefix('admin/seo')->name('admin.seo.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\SeoController::class, 'index'])->name('index');
    //     Route::get('/create', [\App\Http\Controllers\SeoController::class, 'create'])->name('create');
    //     Route::post('/', [\App\Http\Controllers\SeoController::class, 'store'])->name('store');
    //     Route::get('/{seo}/edit', [\App\Http\Controllers\SeoController::class, 'edit'])->name('edit');
    //     Route::put('/{seo}', [\App\Http\Controllers\SeoController::class, 'update'])->name('update');
    //     Route::get('/data', [SeoController::class, 'getData'])->name('data');
    //     Route::delete('/{seo}', [\App\Http\Controllers\SeoController::class, 'destroy'])->name('destroy');
    // });

    Route::prefix('admin/seo')->name('admin.seo.')->group(function () {
        Route::get('/', [SeoController::class, 'index'])->name('index');
        Route::post('update', [SeoController::class, 'update'])->name('update');

        Route::post('/basic', [SeoController::class, 'updateBasic'])->name('update.basic');
        Route::post('/robots', [SeoController::class, 'updateRobots'])->name('update.robots');
        Route::post('/htaccess', [SeoController::class, 'updateHtaccess'])->name('update.htaccess');
        Route::post('/webmaster', [SeoController::class, 'updateWebmasterTools'])->name('update.webmaster');
        Route::post('/company', [SeoController::class, 'updateCompanyInfo'])->name('update.company');
    });


    // Admin Roles & Permissions routes
    Route::prefix('admin/roles')->name('admin.roles.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\RoleController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\RoleController::class, 'store'])->name('store');
        Route::get('/{role}/edit', [\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('edit');
        Route::put('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('destroy');
        Route::post('/assign', [\App\Http\Controllers\Admin\RoleController::class, 'assignRole'])->name('assign');
        Route::post('/remove', [\App\Http\Controllers\Admin\RoleController::class, 'removeRole'])->name('remove');
    });

    // Test DataTables route
    Route::get('/test-datatables', function () {
        return view('test-datatables');
    })->name('test.datatables');

    // Test CategoryDataTable directly
    Route::get('/test-category-datatable', function () {
        $dataTable = app(\App\DataTables\CategoryDataTable::class);
        return $dataTable->render('test-category-datatable');
    })->name('test.category.datatable');

    // Test OrdersDataTable directly
    Route::get('/test-orders-datatable', function () {
        $dataTable = app(\App\DataTables\OrderDataTable::class);
        return $dataTable->render('test-orders-datatable');
    })->name('test.orders.datatable');

    // Debug OrdersDataTable
    Route::get('/debug-orders', function () {
        $dataTable = app(\App\DataTables\OrderDataTable::class);
        return $dataTable->render('debug-orders');
    })->name('debug.orders');

    // Simple Orders Test
    Route::get('/simple-orders-test', function () {
        $dataTable = app(\App\DataTables\OrderDataTable::class);
        return $dataTable->render('simple-orders-test');
    })->name('simple.orders.test');

    // Simple DataTable Test
    Route::get('/simple-test', function () {
        $dataTable = app(\App\DataTables\SimpleOrderDataTable::class);
        return $dataTable->render('simple-test');
    })->name('simple.test');

    // Simple DataTable Data Endpoint
    Route::get('/simple-test/data', function () {
        $dataTable = app(\App\DataTables\SimpleOrderDataTable::class);
        return $dataTable->ajax();
    })->name('simple.test.data');

    // DataTables Routes
    Route::get('/categories/datatable', [App\Http\Controllers\Admin\CategoryController::class, 'datatable'])->name('categories.datatable');
    Route::get('/products/datatable', [App\Http\Controllers\Api\ProductController::class, 'datatable'])->name('products.datatable');
    Route::get('/orders/datatable', [App\Http\Controllers\OrderController::class, 'datatable'])->name('orders.datatable');
    Route::get('/users/datatable', [App\Http\Controllers\UserController::class, 'datatable'])->name('users.datatable');
    Route::get('/hero-sliders/datatable', [App\Http\Controllers\Admin\HeroSliderController::class, 'datatable'])->name('hero-sliders.datatable');
    Route::get('/shipping-zones/datatable', [App\Http\Controllers\Admin\ShippingZoneController::class, 'datatable'])->name('shipping-zones.datatable');

    // DataTables AJAX endpoints
    Route::get('/categories/data', [App\Http\Controllers\Admin\CategoryController::class, 'getData'])->name('categories.data');
    Route::get('/products/data', [App\Http\Controllers\Api\ProductController::class, 'getData'])->name('products.data');
    Route::post('/products/update-stock', [App\Http\Controllers\Admin\CategoryController::class, 'updateStock'])->name('products.update.stock');
    Route::get('/orders/data', [App\Http\Controllers\OrderController::class, 'getData'])->name('orders.data');
    Route::get('/users/data', [App\Http\Controllers\UserController::class, 'getData'])->name('users.data');
    Route::get('/hero-sliders/data', [App\Http\Controllers\Admin\HeroSliderController::class, 'getData'])->name('hero-sliders.data');
    Route::get('/shipping-zones/data', [App\Http\Controllers\Admin\ShippingZoneController::class, 'getData'])->name('shipping-zones.data');

    Route::get('/admin/profile', [\App\Http\Controllers\UserController::class, 'profile'])->name('admin.profile');
    Route::post('/admin/profile', [\App\Http\Controllers\UserController::class, 'updateProfile'])->name('admin.profile.update');

    Route::get('coupons/datatable', [\App\DataTables\CouponDataTable::class, 'ajax'])->name('coupons.datatable');

    // Media routes with admin prefix
    Route::prefix('admin')->group(function () {
        Route::get('media', [\App\Http\Controllers\Admin\MediaController::class, 'index'])->name('admin.media.index');
        Route::post('media', [\App\Http\Controllers\Admin\MediaController::class, 'store'])->name('admin.media.store');
        Route::delete('media/{media}', [\App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('admin.media.destroy');
        Route::get('media/ajax', [\App\Http\Controllers\Admin\MediaController::class, 'ajax'])->name('admin.media.ajax');
        Route::post('media/bulk-delete', [\App\Http\Controllers\Admin\MediaController::class, 'bulkDelete'])->name('admin.media.bulk-delete');
        Route::get('media/{media}/details', [\App\Http\Controllers\Admin\MediaController::class, 'details'])->name('admin.media.details');
        Route::put('media/{media}/properties', [\App\Http\Controllers\Admin\MediaController::class, 'updateProperties'])->name('admin.media.update-properties');
    });

    // Test route for debugging media AJAX
    Route::get('media/test', function () {
        return response()->json([
            'status' => 'success',
            'message' => 'Media test endpoint working',
            'authenticated' => auth()->check(),
            'user' => auth()->user() ? auth()->user()->id : null,
            'csrf_token' => csrf_token()
        ]);
    })->name('admin.media.test');

    // Invoice routes
    Route::get('invoices', [\App\Http\Controllers\Admin\InvoiceController::class, 'index'])->name('admin.invoices.index');
    Route::get('invoices/data', [\App\Http\Controllers\Admin\InvoiceController::class, 'getData'])->name('invoices.data');
    Route::get('invoices/{id}/download', [\App\Http\Controllers\Admin\InvoiceController::class, 'downloadPdf'])->name('admin.invoices.download');
    Route::post('invoices/{id}/generate', [\App\Http\Controllers\Admin\InvoiceController::class, 'generatePdf'])->name('admin.invoices.generate');
    Route::post('invoices/{id}/email', [\App\Http\Controllers\Admin\InvoiceController::class, 'emailInvoice'])->name('admin.invoices.email');
    Route::put('invoices/{id}/url', [\App\Http\Controllers\Admin\InvoiceController::class, 'updateInvoiceUrl'])->name('admin.invoices.update-url');
    Route::post('invoices/bulk-email', [\App\Http\Controllers\Admin\InvoiceController::class, 'sendBulkEmails'])->name('admin.invoices.bulk-email');
    // Invoice details route
    Route::get('invoices/{id}', [\App\Http\Controllers\Admin\InvoiceController::class, 'show'])->name('admin.invoices.show');
    // Order details email routes
    Route::post('invoices/{id}/order-email', [\App\Http\Controllers\Admin\InvoiceController::class, 'sendOrderDetailsEmail'])->name('admin.invoices.order-email');
    Route::post('invoices/bulk-order-email', [\App\Http\Controllers\Admin\InvoiceController::class, 'sendBulkOrderDetailsEmails'])->name('admin.invoices.bulk-order-email');

    // Product Reviews routes (manual, not resource)
    Route::get('reviews', [ProductReviewController::class, 'index'])->name('admin.reviews.index');
    Route::get('reviews/create', [ProductReviewController::class, 'create'])->name('admin.reviews.create');

    Route::post('res/store', [ProductReviewController::class, 'store'])->name('admin.reviews.store');

    Route::get('reviews/{review}/edit', [ProductReviewController::class, 'edit'])->name('admin.reviews.edit');
    Route::put('reviews/{review}', [ProductReviewController::class, 'update'])->name('admin.reviews.update');
    Route::delete('reviews/{review}', [ProductReviewController::class, 'destroy'])->name('admin.reviews.destroy');
    Route::get('reviews/{review}', [ProductReviewController::class, 'show'])->name('admin.reviews.show');


    Route::get('/admin/orders/export/csv', [OrderController::class, 'exportCsv'])->name('admin.orders.export.csv');

    Route::get('/admin/products/export/csv', [AdminProductController::class, 'exportCsv'])->name('admin.products.export.csv');

    Route::post('/admin/products/import/csv', [AdminProductController::class, 'importCsv'])->name('admin.products.import.csv');

    Route::resource('taxes', TaxController::class);

    // Page Management routes
    Route::get('pages', [\App\Http\Controllers\Admin\PageController::class, 'index'])->name('pages.index');
    Route::get('pages/data', [\App\Http\Controllers\Admin\PageController::class, 'getData'])->name('pages.data');
    Route::get('pages/create', [\App\Http\Controllers\Admin\PageController::class, 'create'])->name('pages.create');
    Route::post('pages', [\App\Http\Controllers\Admin\PageController::class, 'store'])->name('pages.store');
    Route::get('pages/{page}/edit', [\App\Http\Controllers\Admin\PageController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}', [\App\Http\Controllers\Admin\PageController::class, 'update'])->name('pages.update');
    Route::delete('pages/{page}', [\App\Http\Controllers\Admin\PageController::class, 'destroy'])->name('pages.destroy');
    Route::post('pages/{page}/set-homepage', [\App\Http\Controllers\Admin\PageController::class, 'setAsHomepage'])->name('pages.set-homepage');
    Route::post('pages/{page}/toggle-menu', [\App\Http\Controllers\Admin\PageController::class, 'toggleMenu'])->name('pages.toggle-menu');
    Route::post('pages/update-order', [\App\Http\Controllers\Admin\PageController::class, 'updateOrder'])->name('pages.update-order');
    Route::post('pages/update-menu-order', [\App\Http\Controllers\Admin\PageController::class, 'updateMenuOrder'])->name('pages.update-menu-order');

    // Page Category AJAX store route
    Route::post('page-categories', [\App\Http\Controllers\Admin\PageCategoryController::class, 'store'])->name('admin.page-categories.store');

    Route::get('/admin/users/export/csv', [\App\Http\Controllers\UserController::class, 'exportCsv'])->name('admin.users.export.csv');
});

// Frontend routes (public access)
Route::get('/products/{slug}', [ProductController::class, 'showBySlug'])->name('products.showBySlug');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/sliders/{slug}', [HeroSliderController::class, 'show'])->name('hero-sliders.show');

// Frontend routes
Route::get('/', [\App\Http\Controllers\PageController::class, 'home'])->name('home');
Route::get('/page/{slug}', [\App\Http\Controllers\PageController::class, 'show'])->name('page.show');

// Admin routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // ... other admin routes ...

    // Page Management routes
    Route::get('pages', [\App\Http\Controllers\Admin\PageController::class, 'index'])->name('pages.index');
    Route::get('pages/data', [\App\Http\Controllers\Admin\PageController::class, 'getData'])->name('pages.data');
    Route::get('pages/create', [\App\Http\Controllers\Admin\PageController::class, 'create'])->name('pages.create');
    Route::post('pages', [\App\Http\Controllers\Admin\PageController::class, 'store'])->name('pages.store');
    Route::get('pages/{page}/edit', [\App\Http\Controllers\Admin\PageController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}', [\App\Http\Controllers\Admin\PageController::class, 'update'])->name('pages.update');
    Route::delete('pages/{page}', [\App\Http\Controllers\Admin\PageController::class, 'destroy'])->name('pages.destroy');
    Route::post('pages/{page}/set-homepage', [\App\Http\Controllers\Admin\PageController::class, 'setAsHomepage'])->name('pages.set-homepage');
    Route::post('pages/{page}/toggle-menu', [\App\Http\Controllers\Admin\PageController::class, 'toggleMenu'])->name('pages.toggle-menu');
    Route::post('pages/update-order', [\App\Http\Controllers\Admin\PageController::class, 'updateOrder'])->name('pages.update-order');
    Route::post('pages/update-menu-order', [\App\Http\Controllers\Admin\PageController::class, 'updateMenuOrder'])->name('pages.update-menu-order');



    // Blog Posts Routes
    Route::group(['prefix' => 'blog-posts', 'as' => 'blog-posts.'], function () {
        // DataTable endpoint
        Route::get('data', [\App\Http\Controllers\Admin\BlogPostController::class, 'data'])
            ->name('data');

        // Slug check endpoint
        Route::post('check-slug', [\App\Http\Controllers\Admin\BlogPostController::class, 'checkSlug'])
            ->name('check-slug');

        // Main resource controller
        Route::resource('/', \App\Http\Controllers\Admin\BlogPostController::class)
            ->parameters(['' => 'blogPost'])
            ->except(['show']);
    });

    // Blog Categories Routes
    Route::group(['prefix' => 'blog-categories', 'as' => 'blog-categories.'], function () {
        // DataTable endpoint
        Route::get('data', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'datatable'])
            ->name('data');

        // Slug check endpoint
        Route::post('check-slug', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'checkSlug'])
            ->name('check-slug');

        // Main resource controller
        Route::resource('/', \App\Http\Controllers\Admin\BlogCategoryController::class)
            ->parameters(['' => 'blogCategory'])
            ->except(['show']);
    });



    // ... other admin routes ...

    Route::get('footer/edit', [\App\Http\Controllers\Admin\FooterController::class, 'edit'])->name('footer.edit');
    Route::post('footer/update', [\App\Http\Controllers\Admin\FooterController::class, 'update'])->name('footer.update');

    // 



    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');
    Route::post('/menu', [MenuController::class, 'store']);


    Route::get('support/sessions', [SupportSessionController::class, 'index'])->name('support.sessions.index');
    Route::get('support/sessions/create', [SupportSessionController::class, 'create'])->name('support.sessions.create');
    Route::post('support/sessions', [SupportSessionController::class, 'store'])->name('support.sessions.store');
    Route::get('support/{id}/edit', [SupportSessionController::class, 'edit'])->name('support.sessions.edit');
    Route::post('support/sessions/{session}', [SupportSessionController::class, 'update'])->name('support.sessions.update');
    Route::delete('support/sessions/{session}', [SupportSessionController::class, 'destroy'])->name('support.sessions.destroy');

    Route::get('order-tracking', [OrderTrackingController::class, 'index'])->name('order-tracking.index');
    Route::post('order-tracking', [OrderTrackingController::class, 'store'])->name('order-tracking.store');
    Route::delete('order-tracking/{id}', [OrderTrackingController::class, 'destroy'])->name('order-tracking.destroy');


    Route::get('bannercollection', [BanncerCollectionController::class, 'index'])->name('bannercollection.index');
    Route::get('bannercollection/create', [BanncerCollectionController::class, 'create'])->name('bannercollection.create');
    Route::post('bannercollection', [BanncerCollectionController::class, 'store'])->name('bannercollection.store');
    Route::get('bannercollection/{id}/edit', [BanncerCollectionController::class, 'edit'])->name('bannercollection.edit');
    Route::put('bannercollection/{id}', [BanncerCollectionController::class, 'update'])->name('bannercollection.update');
    Route::delete('bannercollection/{id}', [BanncerCollectionController::class, 'destroy'])->name('bannercollection.destroy');



    Route::get('smtp', [SMTPController::class, 'smtp'])->name('smtp');
    Route::post('smtp/update', [SMTPController::class, 'update'])->name('smtp.update');
    Route::get('file-open', [SMTPController::class, 'fileOpen'])->name('file-open');

    Route::group(['prefix' => 'laravel-filemanager'], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });


    Route::get('/backup', function () {
        return view('admin.backup.index');
    })->name('backup.index');
    Route::post('/backup/create', [BackupController::class, 'create'])->name('backup.create');
    Route::post('/backup/create-full', [BackupController::class, 'createFull'])->name('backup.create-full');
    Route::get('/backup/download', [BackupController::class, 'downloadLatest'])->name('backup.download');
    Route::get('/backup/list', [BackupController::class, 'index'])->name('backup.list');
    Route::delete('/backup/delete/{filename}', [BackupController::class, 'delete'])->name('backup.delete');
    Route::post('/backup/clean', [BackupController::class, 'clean'])->name('backup.clean');


});

// Route::middleware(['auth', 'role:super admin'])->group(function () {
//     Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
//     Route::post('/admin/settings', [SettingController::class, 'store'])->name('admin.settings.store');
// });

Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
Route::post('/admin/settings', [SettingController::class, 'store'])->name('admin.settings.store');
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Category management routes
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    

    // Additional category routes
    Route::patch('categories/{category}/toggle-status', [App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])
        ->name('categories.toggle-status');
    Route::delete('categories/bulk-delete', [App\Http\Controllers\Admin\CategoryController::class, 'bulkDelete'])
        ->name('categories.bulk-delete');
    Route::get('categories/search', [App\Http\Controllers\Admin\CategoryController::class, 'search'])
        ->name('categories.search');
    Route::get('categories/export', [App\Http\Controllers\Admin\CategoryController::class, 'export'])
        ->name('categories.export');

    Route::get('navigation', [NavigationController::class, 'index'])->name('navigation.index');
    Route::post('navigation/save', [NavigationController::class, 'save'])->name('navigation.save');
    Route::get('navigation/search/products', [NavigationController::class, 'searchProducts'])->name('navigation.search.products');
    Route::get('navigation/search/categories', [NavigationController::class, 'searchCategories'])->name('navigation.search.categories');
    Route::post('navigation/upload-image', [NavigationController::class, 'uploadImage'])->name('navigation.upload-image');
});

// Add this to your admin routes group
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Other admin routes...

    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
    Route::resource('page-categories', \App\Http\Controllers\Admin\PageCategoryController::class);

    // User address
    Route::post('users/{id}/address', [UserController::class, 'updateUserAddress'])->name('users.updateAddress');
    
    // Order Tracking
    Route::post('orders/{order}/tracking', [OrderController::class, 'storeOrUpdate'])->name('orders.tracking.storeOrUpdate');

    // Admin note
    Route::post('orders/{order}/note', [OrderController::class, 'adminNote'])->name('orders.note');

});

