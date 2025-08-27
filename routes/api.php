<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyInfoController;
use App\Http\Controllers\CorporatePageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeContentController;
use App\Http\Controllers\HomeManagementController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\SubSubcategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\DownloadableFileController;
use App\Http\Controllers\EmailConfigController;
use App\Http\Controllers\ExcelTemplateController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\IyzipayInfoController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\ReportsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ============================================================================
// PUBLIC API ROUTES (Mobile & Web - No Authentication Required)
// ============================================================================

// Public Page Data API Routes
Route::prefix('public')->group(function () {
    Route::get('/home', [PublicController::class, 'getHomeData']);
    Route::get('/company-info', [PublicController::class, 'getCompanyInfo']);
    Route::get('/corporate-pages', [PublicController::class, 'getCorporatePages']);
    Route::get('/corporate-page/{type}', [PublicController::class, 'getCorporatePage']);
    Route::post('/work-with-us', [PublicController::class, 'submitWorkWithUs']);
    Route::post('/contact-message', [PublicController::class, 'submitContactMessage']);
});

// Public API routes (no auth required)
Route::get('/brands/search', [BrandController::class, 'search']);
Route::get('/brands/country/{country}', [BrandController::class, 'getBrandsByCountry']);
Route::get('/brands/count/active', [BrandController::class, 'getActiveCount']);
Route::get('/company-info/public', [CompanyInfoController::class, 'getPublicInfo']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/search', [CategoryController::class, 'search']);
Route::get('/categories/count/active', [CategoryController::class, 'getActiveCount']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/categories/slug/{slug}', [CategoryController::class, 'findBySlug']);
Route::get('/subcategories', [SubcategoryController::class, 'index']);
Route::get('/subcategories/{id}', [SubcategoryController::class, 'show']);
Route::get('/subcategories/by-category/{categoryId}', [SubcategoryController::class, 'getByCategory']);
Route::get('/sub-subcategories', [SubSubcategoryController::class, 'index']);
Route::get('/sub-subcategories/{id}', [SubSubcategoryController::class, 'show']);
Route::get('/sub-subcategories/by-subcategory/{subcategoryId}', [SubSubcategoryController::class, 'getBySubcategory']);
Route::get('/corporate-pages/active', [CorporatePageController::class, 'findActive']);
Route::get('/corporate-pages/types', [CorporatePageController::class, 'getPageTypes']);
Route::get('/corporate-pages/{id}', [CorporatePageController::class, 'show']);

// Protected API routes (auth required) - GÜÇLÜ GÜVENLİK
Route::middleware('auth:sanctum')->group(function () {
    // Corporate Pages CRUD API routes - SADECE ADMIN
    Route::middleware('admin')->group(function () {
        Route::post('/corporate-pages', [CorporatePageController::class, 'store']);
        Route::put('/corporate-pages/{id}', [CorporatePageController::class, 'update']);
        Route::delete('/corporate-pages/{id}', [CorporatePageController::class, 'destroy']);
        Route::post('/corporate-pages/create-defaults', [CorporatePageController::class, 'createDefaultPages']);
    });
    
    // Corporate Pages Okuma - Tüm authenticated kullanıcılar
    Route::get('/corporate-pages', [CorporatePageController::class, 'index']);

    Route::get('/addresses/user/{userId}', [AddressController::class, 'getUserAddresses']);

    // Cart API routes - SADECE CUSTOMER
    Route::middleware('customer')->group(function () {
        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart', [CartController::class, 'store']);
        Route::put('/cart/{id}', [CartController::class, 'update']);
        Route::delete('/cart/{id}', [CartController::class, 'destroy']);
        Route::delete('/cart', [CartController::class, 'clear']);
        Route::get('/cart/summary', [CartController::class, 'getSummary']);
        Route::get('/cart/count', [CartController::class, 'getCount']);
    });

    // Protected Unit API routes - SADECE ADMIN
    Route::middleware('admin')->group(function () {
        Route::post('/units', [UnitController::class, 'store']);
        Route::put('/units/{id}', [UnitController::class, 'update']);
        Route::patch('/units/{id}', [UnitController::class, 'update']);
        Route::delete('/units/{id}', [UnitController::class, 'destroy']);
    });

    // Protected Customer API routes - SADECE ADMIN
    Route::middleware('admin')->prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index']);
        Route::post('/', [CustomerController::class, 'store']);
        Route::get('/stats', [CustomerController::class, 'getStats']);
        Route::get('/search', [CustomerController::class, 'search']);
        Route::get('/select-options', [CustomerController::class, 'getForSelect']);
        Route::get('/{id}', [CustomerController::class, 'show']);
        Route::put('/{id}', [CustomerController::class, 'update']);
        Route::delete('/{id}', [CustomerController::class, 'destroy']);
        Route::patch('/{id}/toggle-verified', [CustomerController::class, 'toggleVerified']);
        Route::post('/{id}/send-password-reset', [CustomerController::class, 'sendPasswordReset']);
    });

    // Protected DownloadableFile API routes (auth required)
    Route::get('/downloadable-files', [DownloadableFileController::class, 'index']);
    Route::post('/downloadable-files', [DownloadableFileController::class, 'store']);
    Route::post('/downloadable-files/upload', [DownloadableFileController::class, 'upload']);
    Route::get('/downloadable-files/{id}/download', [DownloadableFileController::class, 'download']);
    Route::put('/downloadable-files/{id}', [DownloadableFileController::class, 'update']);
    Route::patch('/downloadable-files/{id}', [DownloadableFileController::class, 'update']);
    Route::delete('/downloadable-files/{id}', [DownloadableFileController::class, 'destroy']);
    Route::patch('/downloadable-files/{id}/toggle-public', [DownloadableFileController::class, 'togglePublic']);
    Route::patch('/downloadable-files/{id}/toggle-header', [DownloadableFileController::class, 'toggleHeader']);
    Route::get('/downloadable-files/stats', [DownloadableFileController::class, 'stats']);

    // Protected EmailConfig API routes (auth required)
    Route::get('/email-configs', [EmailConfigController::class, 'index']);
    Route::post('/email-configs', [EmailConfigController::class, 'store']);
    Route::get('/email-configs/active', [EmailConfigController::class, 'active']);
    Route::get('/email-configs/stats', [EmailConfigController::class, 'stats']);
    Route::get('/email-configs/{id}', [EmailConfigController::class, 'show']);
    Route::get('/email-configs/{id}/password', [EmailConfigController::class, 'getPassword']);
    Route::put('/email-configs/{id}', [EmailConfigController::class, 'update']);
    Route::patch('/email-configs/{id}', [EmailConfigController::class, 'update']);
    Route::delete('/email-configs/{id}', [EmailConfigController::class, 'destroy']);
    Route::patch('/email-configs/{id}/set-active', [EmailConfigController::class, 'setActive']);
    Route::post('/email-configs/{id}/test-connection', [EmailConfigController::class, 'testConnection']);
    Route::post('/email-configs/{id}/send-test-email', [EmailConfigController::class, 'sendTestEmail']);

    // Protected Excel Template API routes (auth required)
    Route::get('/excel-templates/product-template', [ExcelTemplateController::class, 'downloadProductTemplate']);
    Route::get('/excel-templates/price-update-template', [ExcelTemplateController::class, 'downloadPriceUpdateTemplate']);
    Route::post('/excel-templates/upload-products', [ExcelTemplateController::class, 'uploadProductFile']);
    Route::post('/excel-templates/upload-price-updates', [ExcelTemplateController::class, 'uploadPriceUpdateFile']);

    // Protected Product API routes (auth required)
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/featured', [ProductController::class, 'featured']);
    Route::get('/products/low-stock', [ProductController::class, 'lowStock']);
    Route::get('/products/search', [ProductController::class, 'search']);
    Route::get('/products/stats', [ProductController::class, 'stats']);
    Route::get('/products/category/{categoryId}', [ProductController::class, 'byCategory']);
    Route::get('/products/brand/{brandId}', [ProductController::class, 'byBrand']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::patch('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::patch('/products/{id}/stock', [ProductController::class, 'updateStock']);
    Route::post('/products/bulk-update-prices', [ProductController::class, 'bulkUpdatePrices']);

    // Customer Product API routes (mobile app)
    Route::prefix('customer/products')->name('customer.products.')->group(function () {
        Route::get('/', [ProductController::class, 'customerIndex']);
        Route::get('/featured', [ProductController::class, 'featured']);
        Route::get('/search', [ProductController::class, 'search']);
        Route::get('/category/{categoryId}', [ProductController::class, 'byCategory']);
        Route::get('/brand/{brandId}', [ProductController::class, 'byBrand']);
        Route::get('/{id}', [ProductController::class, 'customerShow']);
    });

    // Protected Product Image API routes (auth required)
    Route::get('/products/{productId}/images', [ProductImageController::class, 'index']);
    Route::post('/products/{productId}/images', [ProductImageController::class, 'store']);
    Route::post('/products/{productId}/images/upload', [ProductImageController::class, 'uploadImages']);
    Route::get('/products/{productId}/images/main', [ProductImageController::class, 'getMainImage']);
    Route::get('/products/{productId}/images/stats', [ProductImageController::class, 'getImageStats']);
    Route::delete('/products/{productId}/images', [ProductImageController::class, 'deleteProductImages']);
    Route::patch('/products/{productId}/images/reorder', [ProductImageController::class, 'reorder']);
    Route::get('/product-images/{id}', [ProductImageController::class, 'show']);
    Route::put('/product-images/{id}', [ProductImageController::class, 'update']);
    Route::patch('/product-images/{id}', [ProductImageController::class, 'update']);
    Route::delete('/product-images/{id}', [ProductImageController::class, 'destroy']);
    Route::patch('/product-images/{id}/set-main', [ProductImageController::class, 'setAsMain']);

    // Favorite API routes
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::get('/favorites/my-favorites', [FavoriteController::class, 'getMyFavorites']);
    Route::get('/favorites/my-favorites-ids', [FavoriteController::class, 'getMyFavoriteIds']);
    Route::get('/favorites/user/{userId}', [FavoriteController::class, 'getUserFavorites']);
    Route::get('/favorites/stats', [FavoriteController::class, 'getFavoriteStats']);
    Route::get('/favorites/count', [FavoriteController::class, 'getUserFavoriteCount']);
    Route::get('/favorites/check/{productId}', [FavoriteController::class, 'checkIsFavorite']);
    Route::get('/favorites/category/{categoryId}', [FavoriteController::class, 'getFavoritesByCategory']);
    Route::get('/favorites/brand/{brandId}', [FavoriteController::class, 'getFavoritesByBrand']);
    Route::get('/favorites/{id}', [FavoriteController::class, 'show']);
    Route::put('/favorites/{id}', [FavoriteController::class, 'update']);
    Route::patch('/favorites/{id}', [FavoriteController::class, 'update']);
    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);
    Route::post('/favorites/toggle/{productId}', [FavoriteController::class, 'toggleFavorite']);
    Route::delete('/favorites/product/{productId}', [FavoriteController::class, 'removeByProduct']);
    Route::delete('/favorites/clear/all', [FavoriteController::class, 'clearMyFavorites']);
    Route::delete('/favorites/user/{userId}/clear', [FavoriteController::class, 'clearUserFavorites']);

});

// Public Home Content API Routes (no authentication required)
Route::get('/home-content', [HomeContentController::class, 'getHomePageContent']);
Route::get('/home-content/carousel-items/active', [HomeContentController::class, 'findActiveCarouselItems']);

Route::middleware(['auth:sanctum'])->group(function () {
    // Home Content API Routes (authenticated)

    Route::prefix('home-content')->name('home-content.')->group(function () {
        // Carousel Items Stats
        Route::get('carousel-items/stats', [HomeContentController::class, 'getCarouselItemStats'])->name('carousel-items.stats');

        // Combined Stats
        Route::get('stats', [HomeContentController::class, 'getStats'])->name('stats');
    });

    // Messages API Routes (Authenticated)
    Route::prefix('messages')->name('messages.')->middleware('auth:sanctum')->group(function () {
        // User Messages
        Route::get('/', [MessagesController::class, 'index'])->middleware('admin');
        Route::post('/', [MessagesController::class, 'create']);
        Route::get('conversations', [MessagesController::class, 'getUserConversations']);
        Route::get('unread-count', [MessagesController::class, 'getUnreadCount']);
        Route::get('unread', [MessagesController::class, 'getUnreadMessages']);
        Route::get('sent', [MessagesController::class, 'getSentMessages']);
        Route::get('received', [MessagesController::class, 'getReceivedMessages']);
        Route::get('search', [MessagesController::class, 'searchMessages']);
        Route::get('stats', [MessagesController::class, 'getMessageStats'])->middleware('admin');

        // Conversation Management
        Route::get('conversation/{otherUserId}', [MessagesController::class, 'getConversation']);
        Route::patch('conversation/{otherUserId}/mark-read', [MessagesController::class, 'markConversationAsRead']);
        Route::delete('conversation/{otherUserId}', [MessagesController::class, 'deleteConversation']);

        // Individual Message Management
        Route::get('{id}', [MessagesController::class, 'show']);
        Route::put('{id}', [MessagesController::class, 'update']);
        Route::delete('{id}', [MessagesController::class, 'destroy']);
        Route::patch('{id}/mark-read', [MessagesController::class, 'markAsRead']);
        Route::patch('{id}/mark-unread', [MessagesController::class, 'markAsUnread']);

        // Anonymous Messages (Admin Only)
        Route::prefix('anonymous')->name('anonymous.')->middleware('admin')->group(function () {
            Route::get('/', [MessagesController::class, 'findAllAnonymousMessages']);
            Route::get('stats', [MessagesController::class, 'getAnonymousMessageStats']);
            Route::get('{id}', [MessagesController::class, 'findOneAnonymousMessage']);
            Route::patch('{id}/status', [MessagesController::class, 'updateAnonymousMessageStatus']);
            Route::post('{id}/reply', [MessagesController::class, 'replyToAnonymousMessage']);
            Route::delete('{id}', [MessagesController::class, 'deleteAnonymousMessage']);
        });
    });

    // Orders API Routes (Authenticated)
    Route::middleware('auth')->prefix('orders')->name('orders.')->group(function () {
        // User Orders
        Route::get('/', [OrdersController::class, 'userOrders']);
        Route::post('/', [OrdersController::class, 'store']);
        Route::get('{id}', [OrdersController::class, 'show']);
        Route::post('{id}/cancel', [OrdersController::class, 'cancel']);
        Route::post('{id}/return', [OrdersController::class, 'returnOrder']);
        Route::post('{id}/partial-return', [OrdersController::class, 'partialReturn']);
        Route::get('{id}/pdf', [OrdersController::class, 'generatePDF']);

        // Admin Orders (Admin Only)
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
            Route::get('/', [OrdersController::class, 'index']);
            Route::get('stats', [OrdersController::class, 'statistics']);
            Route::put('{id}', [OrdersController::class, 'update']);
            Route::post('{id}/mark-paid', [OrdersController::class, 'markAsPaid']);
            Route::post('{id}/mark-delivered', [OrdersController::class, 'markAsDelivered']);
            Route::post('{id}/refund', [OrdersController::class, 'createRefund']);
            Route::delete('{id}', [OrdersController::class, 'destroy']);
            Route::post('{id}/restore', [OrdersController::class, 'restore']);
        });
    });

    Route::post('/home-content/carousel-items', [HomeContentController::class, 'createCarouselItem']); // Admin only
    Route::get('/home-content/carousel-items/{id}', [HomeContentController::class, 'findOneCarouselItem']);
    Route::put('/home-content/carousel-items/{id}', [HomeContentController::class, 'updateCarouselItem']); // Admin only
    Route::patch('/home-content/carousel-items/{id}/toggle-active', [HomeContentController::class, 'toggleCarouselItemActive']); // Admin only
    Route::delete('/home-content/carousel-items/{id}', [HomeContentController::class, 'removeCarouselItem']); // Admin only

    // Stats API Route
    Route::get('/home-content/stats', [HomeContentController::class, 'getHomeContentStats']); // Admin only
});

// Home Management API Routes (Admin Only) - Mobile support
Route::prefix('admin/home-management')->name('api.home-management.')->middleware(['auth', 'admin'])->group(function () {
    // Carousel Items
    Route::post('carousel-items', [HomeManagementController::class, 'storeCarouselItem']);
    Route::post('carousel-items/{id}/image', [HomeManagementController::class, 'uploadCarouselItemImage']);
    Route::put('carousel-items/{id}', [HomeManagementController::class, 'updateCarouselItem']);
    Route::patch('carousel-items/{id}/toggle', [HomeManagementController::class, 'toggleCarouselItem']);
    Route::delete('carousel-items/{id}', [HomeManagementController::class, 'deleteCarouselItem']);
    Route::post('carousel-items/reorder', [HomeManagementController::class, 'reorderCarouselItems']);
});

// Iyzipay Info API Routes (Admin Only) - Using web auth for SPA
Route::prefix('iyzipay')->name('iyzipay.')->middleware(['web', 'auth', 'admin'])->group(function () {
    // Configuration Management
    Route::get('configs', [IyzipayInfoController::class, 'index']);
        Route::get('configs/active', [IyzipayInfoController::class, 'getActiveConfig']);
        Route::post('configs', [IyzipayInfoController::class, 'store']);
        Route::get('configs/{id}', [IyzipayInfoController::class, 'show']);
        Route::get('configs/{id}/for-edit', [IyzipayInfoController::class, 'getForEdit']);
        Route::put('configs/{id}', [IyzipayInfoController::class, 'update']);
        Route::patch('configs/{id}/set-active', [IyzipayInfoController::class, 'setActive']);
        Route::delete('configs/{id}', [IyzipayInfoController::class, 'destroy']);

        // Security endpoints for viewing encrypted data
        Route::get('configs/{id}/api-key', [IyzipayInfoController::class, 'showApiKey']);
        Route::get('configs/{id}/decrypt-api-key', [IyzipayInfoController::class, 'decryptApiKey']);
        Route::get('configs/{id}/decrypt-secret-key', [IyzipayInfoController::class, 'decryptSecretKey']);

        // Debug Routes
        Route::get('debug/production-status', [IyzipayInfoController::class, 'checkProductionStatus']);
    });

    // Payment API Routes (Authenticated Users)
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::post('threeds-initialize', [IyzipayInfoController::class, 'initializeThreedsPayment']);
        Route::post('threeds-complete', [IyzipayInfoController::class, 'completeThreedsPayment']);
        Route::post('create', [IyzipayInfoController::class, 'createPayment']);
        Route::post('installment-info', [IyzipayInfoController::class, 'getInstallmentInfo']);
        Route::post('finalize-and-create-order', [IyzipayInfoController::class, 'finalizePaymentAndCreateOrder']);
    });

// Public API Routes (No Authentication Required)

// Iyzipay Callback API Routes (Public - called by Iyzico)
Route::match(['get', 'post'], '/payments/threeds-callback', [IyzipayInfoController::class, 'handlePaymentCallback'])->name('payments.threeds-callback');

// Iyzipay finalize payment route (authenticated)
Route::middleware('auth')->post('/iyzipay/finalize-payment', [IyzipayInfoController::class, 'finalizePaymentAndCreateOrder'])->name('iyzipay.finalize-payment');

// Anonymous Messages API Route (Public)
Route::post('/contact/anonymous', [MessagesController::class, 'createAnonymousMessage']);

// ============================================================================
// SEARCH API ROUTES
// ============================================================================

// Public search API routes
Route::prefix('search')->group(function () {
    // Public routes - no authentication required
    Route::get('/', [SearchController::class, 'search']);
    Route::get('/suggestions', [SearchController::class, 'getSuggestions']);
    Route::get('/popular', [SearchController::class, 'getPopularSearches']);
    Route::get('/trending', [SearchController::class, 'getTrendingSearches']);
    Route::get('/category', [SearchController::class, 'searchInCategory']);
    Route::get('/brand', [SearchController::class, 'searchInBrand']);
    Route::get('/price-range', [SearchController::class, 'searchByPriceRange']);
});

// Admin search API routes
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin/search')->group(function () {
    Route::get('/stats', [SearchController::class, 'getSearchStats']);
});

// Tickets API Routes
Route::prefix('tickets')->name('api.tickets.')->group(function () {
    // Public routes (authenticated users)
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/', [TicketsController::class, 'create'])->name('create');
        Route::post('/with-files', [TicketsController::class, 'createWithFiles'])->name('create-with-files');
        Route::get('/my-tickets', [TicketsController::class, 'myTickets'])->name('my-tickets');
        Route::get('/{id}', [TicketsController::class, 'show'])->name('show');
        Route::patch('/{id}', [TicketsController::class, 'update'])->name('update');

        // Ticket responses
        Route::post('/responses', [TicketsController::class, 'createResponse'])->name('responses.create');
        Route::post('/responses/with-files', [TicketsController::class, 'createResponseWithFiles'])->name('responses.create-with-files');
        Route::get('/responses/{id}', [TicketsController::class, 'showResponse'])->name('responses.show');
        Route::patch('/responses/{id}', [TicketsController::class, 'updateResponse'])->name('responses.update');
    });

    // Admin routes
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('/', [TicketsController::class, 'index'])->name('index');
        Route::get('/stats', [TicketsController::class, 'stats'])->name('stats');
        Route::get('/user/{userId}', [TicketsController::class, 'getTicketsByUser'])->name('user');
        Route::delete('/{id}', [TicketsController::class, 'destroy'])->name('destroy');

        // Ticket status management
        Route::patch('/{id}/close', [TicketsController::class, 'close'])->name('close');
        Route::patch('/{id}/solve', [TicketsController::class, 'solve'])->name('solve');
        Route::patch('/{id}/reopen', [TicketsController::class, 'reopen'])->name('reopen');

        // Response management
        Route::delete('/responses/{id}', [TicketsController::class, 'destroyResponse'])->name('responses.destroy');
    });
});

// Reports API routes (admin only)
Route::middleware(['auth:sanctum', 'admin'])->prefix('reports')->group(function () {
    Route::get('/dashboard-data', [ReportsController::class, 'getDashboardData']);
    Route::get('/sales', [ReportsController::class, 'getSalesReport']);
    Route::get('/products', [ReportsController::class, 'getProductsReport']);
    Route::get('/customers', [ReportsController::class, 'getCustomersReport']);
    Route::get('/order-status', [ReportsController::class, 'getOrderStatusReport']);
    Route::get('/revenue', [ReportsController::class, 'getRevenueReport']);
    Route::get('/categories', [ReportsController::class, 'getCategoriesReport']);
    Route::get('/brands', [ReportsController::class, 'getBrandsReport']);
    Route::get('/monthly-comparison', [ReportsController::class, 'getMonthlyComparison']);
});

// Admin Profile API Routes (Mobile App)
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin/profile')->group(function () {
    Route::get('/', [AdminProfileController::class, 'index']);
    Route::patch('/update', [AdminProfileController::class, 'updateProfile']);
    Route::post('/upload-picture', [AdminProfileController::class, 'uploadProfilePicture']);
    Route::patch('/password', [AdminProfileController::class, 'updatePassword']);
    Route::delete('/picture', [AdminProfileController::class, 'removeProfilePicture']);
});
