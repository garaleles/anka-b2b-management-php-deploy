<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerOrdersController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyInfoController;
use App\Http\Controllers\CorporatePageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeContentController;
use App\Http\Controllers\HomeManagementController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProfileController;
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
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

// ============================================================================
// PUBLIC ROUTES (No Authentication Required)
// ============================================================================

// Public Homepage
Route::get('/', [PublicController::class, 'home'])->name('public.home');

// Spot Products
Route::get('/spot-urunler', [PublicController::class, 'spotProducts'])->name('public.spot-products');

// Public Pages
Route::get('/hakkimizda', [PublicController::class, 'about'])->name('public.about');
Route::get('/iletisim', [PublicController::class, 'contact'])->name('public.contact');
Route::get('/bizimle-calisin', [PublicController::class, 'workWithUs'])->name('public.work-with-us');
Route::post('/bizimle-calisin', [PublicController::class, 'storeWorkWithUs'])->name('public.work-with-us.store');

// Corporate Pages
Route::get('/sayfa/{type}', [PublicController::class, 'corporatePage'])->name('public.corporate-page');

// Legacy dashboard redirect for compatibility
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if (!$user) {
        return redirect()->route('login')->with('error', 'Giriş yapmanız gerekiyor.');
    }
    
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->hasRole('user')) {
        return redirect()->route('customer.dashboard');
    }
    
    return redirect()->route('public.home')->with('error', 'Geçersiz kullanıcı rolü.');
})->middleware(['auth'])->name('dashboard');

// Admin Dashboard - GÜÇLÜ GÜVENLİK
Route::get('/admin/dashboard', function () {
    return Inertia::render('Admin/Dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');

// Customer Dashboard - GÜÇLÜ GÜVENLİK  
Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->middleware(['auth', 'customer'])->name('customer.dashboard');

// Customer Routes (Authentication Required + Customer Role)
Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    // Dashboard data routes
    Route::get('/dashboard-data', [CustomerDashboardController::class, 'getDashboardData'])->name('dashboard.data');
    Route::get('/statistics-by-period', [CustomerDashboardController::class, 'getStatisticsByPeriod'])->name('statistics.period');
    
    Route::get('/arama', [SearchController::class, 'customerSearch'])->name('arama');
    Route::get('/urunler', [ProductController::class, 'customerIndex'])->name('urunler');
    Route::get('/urunler/{id}', [ProductController::class, 'customerShow'])->name('urunler.show');
    Route::get('/siparislerim', [CustomerOrdersController::class, 'index'])->name('siparislerim');
    Route::get('/siparislerim/{order}', [CustomerOrdersController::class, 'show'])->name('siparislerim.show');
    Route::get('/siparislerim/{order}/pdf', [CustomerOrdersController::class, 'exportPdf'])->name('siparislerim.pdf');
    Route::post('/siparislerim/{order}/cancel', [CustomerOrdersController::class, 'cancel'])->name('siparislerim.cancel');
    Route::get('/favorilerim', function () { return Inertia::render('Customer/Favorites'); })->name('favorilerim');
    Route::get('/sepetim', [CartController::class, 'index'])->name('sepetim');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/payment/callback', function () { return Inertia::render('Customer/PaymentCallback'); })->name('payment.callback');
    Route::post('/payment/finalize', [CheckoutController::class, 'finalizePayment'])->name('payment.finalize');
    Route::get('/destek-taleplerim', function () { return Inertia::render('Customer/Support'); })->name('destek-taleplerim');
    Route::get('/adreslerim', [AddressController::class, 'customerIndex'])->name('adreslerim');
    Route::get('/profilim', [CustomerProfileController::class, 'index'])->name('profilim');
    Route::patch('/profilim/profil', [CustomerProfileController::class, 'updateProfile'])->name('profilim.update-profile');
    Route::post('/profilim/profil-fotografi', [CustomerProfileController::class, 'uploadProfilePicture'])->name('profilim.upload-picture');
    Route::patch('/profilim/sifre', [CustomerProfileController::class, 'updatePassword'])->name('profilim.update-password');
    Route::delete('/profilim/profil-fotografi', [CustomerProfileController::class, 'removeProfilePicture'])->name('profilim.remove-picture');
});

// ============================================================================
// ADMIN ROUTES (Authentication + Admin Role Required)
// ============================================================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', function () { return Inertia::render('Admin/Dashboard'); })->name('dashboard');
    
    // Admin Pages
    Route::get('/birimler', [UnitController::class, 'index'])->name('birimler');
    Route::get('/markalar', [BrandController::class, 'index'])->name('markalar');
    
    // Admin Unit Routes (CRUD Operations)
    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    
    // Admin Unit Special Routes (ÖNCE ÖZELLERİ TANIMLA!)
    Route::get('/units/base-units', [UnitController::class, 'getBaseUnits'])->name('units.base-units');
    Route::get('/units/search', [UnitController::class, 'search'])->name('units.search');
    Route::get('/units/count', [UnitController::class, 'getActiveCount'])->name('units.count');
    Route::get('/units/type/{type}', [UnitController::class, 'getUnitsByType'])->name('units.by-type');
    Route::get('/units/slug/{slug}', [UnitController::class, 'showBySlug'])->name('units.by-slug');
    
    // Admin Unit ID Routes (SONRA {id} PATTERN'İ)
    Route::get('/units/{id}', [UnitController::class, 'show'])->name('units.show');
    Route::put('/units/{id}', [UnitController::class, 'update'])->name('units.update');
    Route::delete('/units/{id}', [UnitController::class, 'destroy'])->name('units.destroy');
    
    // Admin Brand Routes (CRUD Operations)
    Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::post('/brands', [BrandController::class, 'store'])->name('brands.store');
    
    // Admin Brand Special Routes (ÖNCE ÖZELLERİ TANIMLA!)
    Route::get('/brands/search', [BrandController::class, 'search'])->name('brands.search');
    Route::get('/brands/slug/{slug}', [BrandController::class, 'findBySlug'])->name('brands.by-slug');
    
    // Admin Brand ID Routes (SONRA {id} PATTERN'İ)
    Route::get('/brands/{id}', [BrandController::class, 'show'])->name('brands.show');
    Route::put('/brands/{id}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
    Route::patch('/brands/{id}/toggle-active', [BrandController::class, 'toggleActive'])->name('brands.toggle-active');
    Route::patch('/brands/{id}/order', [BrandController::class, 'updateOrder'])->name('brands.update-order');
    
    // Kategori Routes
    Route::get('/kategoriler', [CategoryController::class, 'index'])->name('kategoriler');
    Route::get('/alt-kategoriler', [SubcategoryController::class, 'index'])->name('alt-kategoriler');
    Route::get('/alt-alt-kategoriler', [SubSubcategoryController::class, 'index'])->name('alt-alt-kategoriler');
    
    // Admin Category Routes (CRUD Operations)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    
    // Admin Category Special Routes (ÖNCE ÖZELLERİ TANIMLA!)
    Route::get('/categories/search', [CategoryController::class, 'search'])->name('categories.search');
    Route::get('/categories/count/active', [CategoryController::class, 'getActiveCount'])->name('categories.count');
    Route::get('/categories/slug/{slug}', [CategoryController::class, 'findBySlug'])->name('categories.by-slug');
    
    // Admin Category ID Routes (SONRA {id} PATTERN'İ)
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::patch('/categories/{id}/toggle-active', [CategoryController::class, 'toggleActive'])->name('categories.toggle-active');
    Route::patch('/categories/{id}/order', [CategoryController::class, 'updateOrder'])->name('categories.update-order');
    
    // Admin Subcategory Routes (CRUD Operations)
    Route::get('/subcategories', [SubcategoryController::class, 'index'])->name('subcategories.index');
    Route::post('/subcategories', [SubcategoryController::class, 'store'])->name('subcategories.store');
    
    // Admin Subcategory Special Routes (ÖNCE ÖZELLERİ TANIMLA!)
    Route::get('/subcategories/by-category/{categoryId}', [SubcategoryController::class, 'getByCategory'])->name('subcategories.by-category');
    
    // Admin Subcategory ID Routes (SONRA {id} PATTERN'İ)
    Route::get('/subcategories/{id}', [SubcategoryController::class, 'show'])->name('subcategories.show');
    Route::put('/subcategories/{id}', [SubcategoryController::class, 'update'])->name('subcategories.update');
    Route::delete('/subcategories/{id}', [SubcategoryController::class, 'destroy'])->name('subcategories.destroy');
    Route::patch('/subcategories/{id}/toggle-active', [SubcategoryController::class, 'toggleActive'])->name('subcategories.toggle-active');
    
    // Admin Sub-subcategory Routes (CRUD Operations)
    Route::get('/sub-subcategories', [SubSubcategoryController::class, 'index'])->name('sub-subcategories.index');
    Route::post('/sub-subcategories', [SubSubcategoryController::class, 'store'])->name('sub-subcategories.store');
    
    // Admin Sub-subcategory Special Routes (ÖNCE ÖZELLERİ TANIMLA!)
    Route::get('/sub-subcategories/by-subcategory/{subcategoryId}', [SubSubcategoryController::class, 'getBySubcategory'])->name('sub-subcategories.by-subcategory');
    
    // Admin Sub-subcategory ID Routes (SONRA {id} PATTERN'İ)
    Route::get('/sub-subcategories/{id}', [SubSubcategoryController::class, 'show'])->name('sub-subcategories.show');
    Route::put('/sub-subcategories/{id}', [SubSubcategoryController::class, 'update'])->name('sub-subcategories.update');
    Route::delete('/sub-subcategories/{id}', [SubSubcategoryController::class, 'destroy'])->name('sub-subcategories.destroy');
    Route::patch('/sub-subcategories/{id}/toggle-active', [SubSubcategoryController::class, 'toggleActive'])->name('sub-subcategories.toggle-active');
    
    // Products Routes
    Route::get('/urunler', [ProductController::class, 'index'])->name('urunler');
    Route::post('/urunler', [ProductController::class, 'store'])->name('products.store');
    Route::get('/urunler/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::put('/urunler/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/urunler/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/urunler/{id}/toggle-active', [ProductController::class, 'toggleActive'])->name('products.toggle-active');
    
    // Müşteriler Routes
    Route::get('/musteriler', [CustomerController::class, 'index'])->name('musteriler');
    Route::post('/musteriler', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/musteriler/{id}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/musteriler/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/musteriler/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::post('/musteriler/{id}/toggle-verified', [CustomerController::class, 'toggleVerified'])->name('customers.toggle-verified');
    Route::get('/musteriler/{id}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.individual-stats');
    Route::get('/musteriler-stats', [CustomerController::class, 'getStats'])->name('customers.stats');
    
    Route::get('/raporlar', function () { return Inertia::render('Admin/Reports'); })->name('raporlar');
    Route::get('/mesajlar', [MessagesController::class, 'index'])->name('mesajlar');
    
    // Anonymous Messages Routes (Admin)
    Route::prefix('messages/anonymous')->group(function () {
        Route::get('/', [MessagesController::class, 'findAllAnonymousMessages']);
        Route::get('/stats', [MessagesController::class, 'getAnonymousMessageStats']);
        Route::post('/{id}/reply', [MessagesController::class, 'replyToAnonymousMessage']);
        Route::patch('/{id}/status', [MessagesController::class, 'updateAnonymousMessageStatus']);
        Route::delete('/{id}', [MessagesController::class, 'deleteAnonymousMessage']);
    });
    
    Route::get('/destek', function () { return Inertia::render('Admin/Support'); })->name('destek');
    
    // Admin Tickets API Routes
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketsController::class, 'index'])->name('index');
        Route::get('/stats', [TicketsController::class, 'stats'])->name('stats');
        Route::get('/user/{userId}', [TicketsController::class, 'getTicketsByUser'])->name('user');
        Route::get('/{id}', [TicketsController::class, 'show'])->name('show');
        Route::patch('/{id}', [TicketsController::class, 'update'])->name('update');
        Route::delete('/{id}', [TicketsController::class, 'destroy'])->name('destroy');

        // Ticket status management
        Route::patch('/{id}/close', [TicketsController::class, 'close'])->name('close');
        Route::patch('/{id}/solve', [TicketsController::class, 'solve'])->name('solve');
        Route::patch('/{id}/reopen', [TicketsController::class, 'reopen'])->name('reopen');

        // Response management
        Route::get('/responses/{id}', [TicketsController::class, 'showResponse'])->name('responses.show');
        Route::patch('/responses/{id}', [TicketsController::class, 'updateResponse'])->name('responses.update');
        Route::delete('/responses/{id}', [TicketsController::class, 'destroyResponse'])->name('responses.destroy');
        Route::post('/responses', [TicketsController::class, 'createResponse'])->name('responses.create');
        Route::post('/responses/with-files', [TicketsController::class, 'createResponseWithFiles'])->name('responses.create-with-files');
    });
    
    // Units API Routes
    Route::prefix('units')->name('units.')->group(function () {
        Route::get('/', [UnitController::class, 'index'])->name('index');
        Route::post('/', [UnitController::class, 'store'])->name('store');
        Route::get('/base-units', [UnitController::class, 'getBaseUnits'])->name('base-units');
        Route::get('/search', [UnitController::class, 'search'])->name('search');
        Route::get('/count', [UnitController::class, 'getActiveCount'])->name('count');
        Route::get('/type/{type}', [UnitController::class, 'getUnitsByType'])->name('by-type');
        Route::get('/{id}', [UnitController::class, 'show'])->name('show');
        Route::put('/{id}', [UnitController::class, 'update'])->name('update');
        Route::delete('/{id}', [UnitController::class, 'destroy'])->name('destroy');
        Route::get('/slug/{slug}', [UnitController::class, 'showBySlug'])->name('by-slug');
    });
    
    // Company Info API Routes (Admin)
    Route::prefix('company-info')->name('company-info.')->middleware('admin')->group(function () {
        Route::get('/', [CompanyInfoController::class, 'adminShow'])->name('show');
        Route::post('/', [CompanyInfoController::class, 'store'])->name('store');
        Route::put('/', [CompanyInfoController::class, 'adminUpdate'])->name('update');
        Route::post('/upload-logo', [CompanyInfoController::class, 'uploadLogo'])->name('upload-logo');
        Route::delete('/remove-logo', [CompanyInfoController::class, 'removeLogo'])->name('remove-logo');
        Route::post('/upload-favicon', [CompanyInfoController::class, 'uploadFavicon'])->name('upload-favicon');
        Route::delete('/remove-favicon', [CompanyInfoController::class, 'removeFavicon'])->name('remove-favicon');
        Route::get('/google-maps-api-key', [CompanyInfoController::class, 'getGoogleMapsApiKey'])->name('google-maps-api-key');
    });
    
    // Ayarlar Routes
    Route::get('/ayarlar/firma', function () { return Inertia::render('Admin/Settings/Company'); })->name('ayarlar.firma');
    Route::get('/ayarlar/eposta', function () { return Inertia::render('Admin/Settings/Email'); })->name('ayarlar.eposta');
    Route::get('/ayarlar/iyzipay', function () { return Inertia::render('Admin/Settings/Iyzipay'); })->name('ayarlar.iyzipay');
    Route::get('/ayarlar/kurumsal-sayfalar', function () { return Inertia::render('Admin/Settings/CorporatePages'); })->name('ayarlar.kurumsal-sayfalar');

    // Corporate Pages CRUD Routes (Admin)
    Route::prefix("corporate-pages")->name("corporate-pages.")->group(function () {
        Route::get("/", [CorporatePageController::class, "index"])->name("index");
        Route::get("/types", [CorporatePageController::class, "getPageTypes"])->name("types");
        Route::post("/", [CorporatePageController::class, "store"])->name("store");
        Route::get("/{id}", [CorporatePageController::class, "show"])->name("show");
        Route::put("/{id}", [CorporatePageController::class, "update"])->name("update");
        Route::delete("/{id}", [CorporatePageController::class, "destroy"])->name("destroy");
        Route::post("/create-defaults", [CorporatePageController::class, "createDefaultPages"])->name("create-defaults");
    });
    Route::get('/ayarlar/indirilebilir-dosyalar', [DownloadableFileController::class, 'index'])->name('ayarlar.indirilebilir-dosyalar');
    
    // Admin Profile Routes
    Route::get('/profilim', [AdminProfileController::class, 'index'])->name('profilim');
    Route::patch('/profilim/profil', [AdminProfileController::class, 'updateProfile'])->name('profilim.update-profile');
    Route::post('/profilim/profil-fotografi', [AdminProfileController::class, 'uploadProfilePicture'])->name('profilim.upload-picture');
    Route::patch('/profilim/sifre', [AdminProfileController::class, 'updatePassword'])->name('profilim.update-password');
    Route::delete('/profilim/profil-fotografi', [AdminProfileController::class, 'removeProfilePicture'])->name('profilim.remove-picture');
    
    // Anasayfa Yönetimi
    Route::get('/anasayfa-yonetimi', [HomeManagementController::class, 'index'])->name('anasayfa-yonetimi');
    
    // Home Management API Routes
    Route::prefix('anasayfa-yonetimi')->name('anasayfa-yonetimi.')->group(function () {
        // Carousel Items
        Route::post('carousel-items', [HomeManagementController::class, 'storeCarouselItem'])->name('carousel-items.store');
        Route::post('carousel-items/{id}/image', [HomeManagementController::class, 'uploadCarouselItemImage'])->name('carousel-items.upload-image');
        Route::put('carousel-items/{id}', [HomeManagementController::class, 'updateCarouselItem'])->name('carousel-items.update');
        Route::patch('carousel-items/{id}/toggle', [HomeManagementController::class, 'toggleCarouselItem'])->name('carousel-items.toggle');
        Route::delete('carousel-items/{id}', [HomeManagementController::class, 'deleteCarouselItem'])->name('carousel-items.delete');
        Route::post('carousel-items/reorder', [HomeManagementController::class, 'reorderCarouselItems'])->name('carousel-items.reorder');
    });
});

Route::middleware('auth')->group(function () {
    // Profile routes - Hem admin hem customer erişebilir
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Address routes - Hem admin hem customer erişebilir
    Route::resource('addresses', AddressController::class);
    Route::patch('addresses/{userId}/set-default/{addressId}', [AddressController::class, 'setDefaultAddress'])->name('addresses.set-default');
    
    // Brand routes - Okuma işlemleri herkese açık, CRUD sadece admin
    Route::get('brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('brands/{id}', [BrandController::class, 'show'])->name('brands.show');
    Route::get('brands/slug/{slug}', [BrandController::class, 'findBySlug'])->name('brands.by-slug');
    
    // Admin-only brand operations
    Route::middleware('admin')->group(function () {
        Route::post('brands', [BrandController::class, 'store'])->name('brands.store');
        Route::put('brands/{id}', [BrandController::class, 'update'])->name('brands.update');
        Route::delete('brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
        Route::patch('brands/{id}/toggle-active', [BrandController::class, 'toggleActive'])->name('brands.toggle-active');
        Route::patch('brands/{id}/order', [BrandController::class, 'updateOrder'])->name('brands.update-order');
    });
    
    // Cart routes - Sadece customer erişebilir
    Route::middleware('customer')->group(function () {
        Route::get('cart', [CartController::class, 'index'])->name('cart.index');
        Route::get('cart/count', [CartController::class, 'getCount'])->name('cart.count');
        Route::get('cart/summary', [CartController::class, 'getSummary'])->name('cart.summary');
        Route::post('cart', [CartController::class, 'store'])->name('cart.store');
        Route::put('cart/{id}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
        Route::delete('cart', [CartController::class, 'clear'])->name('cart.clear');
    });
    
    // Company Info routes (Public - Read Only - ALL PAGES CAN ACCESS)
    Route::get('company-info', [CompanyInfoController::class, 'show'])->name('company-info.show');
    Route::get('api/company-info', [CompanyInfoController::class, 'show'])->name('api.company-info.show');
    
    // Category routes - Okuma: Herkes, CRUD: Sadece Admin
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('categories/slug/{slug}', [CategoryController::class, 'findBySlug'])->name('categories.by-slug');
    
    // Admin-only category operations
    Route::middleware('admin')->group(function () {
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::patch('categories/{id}/toggle-active', [CategoryController::class, 'toggleActive'])->name('categories.toggle-active');
        Route::patch('categories/{id}/order', [CategoryController::class, 'updateOrder'])->name('categories.update-order');
    });
    
    // Subcategory routes - Okuma: Herkes, CRUD: Sadece Admin
    Route::get('subcategories', [SubcategoryController::class, 'index'])->name('subcategories.index');
    Route::get('subcategories/{id}', [SubcategoryController::class, 'show'])->name('subcategories.show');
    
    Route::middleware('admin')->group(function () {
        Route::post('subcategories', [SubcategoryController::class, 'store'])->name('subcategories.store');
        Route::put('subcategories/{id}', [SubcategoryController::class, 'update'])->name('subcategories.update');
        Route::delete('subcategories/{id}', [SubcategoryController::class, 'destroy'])->name('subcategories.destroy');
        Route::patch('subcategories/{id}/toggle-active', [SubcategoryController::class, 'toggleActive'])->name('subcategories.toggle-active');
    });
    
    // Sub-subcategory routes - Okuma: Herkes, CRUD: Sadece Admin  
    Route::get('sub-subcategories', [SubSubcategoryController::class, 'index'])->name('sub-subcategories.index');
    Route::get('sub-subcategories/{id}', [SubSubcategoryController::class, 'show'])->name('sub-subcategories.show');
    
    Route::middleware('admin')->group(function () {
        Route::post('sub-subcategories', [SubSubcategoryController::class, 'store'])->name('sub-subcategories.store');
        Route::put('sub-subcategories/{id}', [SubSubcategoryController::class, 'update'])->name('sub-subcategories.update');
        Route::delete('sub-subcategories/{id}', [SubSubcategoryController::class, 'destroy'])->name('sub-subcategories.destroy');
        Route::patch('sub-subcategories/{id}/toggle-active', [SubSubcategoryController::class, 'toggleActive'])->name('sub-subcategories.toggle-active');
    });
    
    // Corporate Page routes
    Route::resource('corporate-pages', CorporatePageController::class);
    Route::post('corporate-pages/initialize-defaults', [CorporatePageController::class, 'createDefaultPages'])->name('corporate-pages.initialize-defaults');
    Route::patch('corporate-pages/{id}/toggle-active', [CorporatePageController::class, 'toggleActive'])->name('corporate-pages.toggle-active');
    
    // Unit routes
    Route::resource('units', UnitController::class);
    Route::get('units/slug/{slug}', [UnitController::class, 'showBySlug'])->name('units.by-slug');
    
    // DownloadableFile routes
    Route::resource('downloadable-files', DownloadableFileController::class);
    Route::get('downloadable-files/public', [DownloadableFileController::class, 'public'])->name('downloadable-files.public');
    Route::get('downloadable-files/category/{category}', [DownloadableFileController::class, 'category'])->name('downloadable-files.category');
    Route::get('downloadable-files/{id}/download', [DownloadableFileController::class, 'download'])->name('downloadable-files.download');
    Route::patch('downloadable-files/{id}/toggle-public', [DownloadableFileController::class, 'togglePublic'])->name('downloadable-files.toggle-public');
    Route::patch('downloadable-files/{id}/toggle-header', [DownloadableFileController::class, 'toggleHeader'])->name('downloadable-files.toggle-header');
    
    // EmailConfig routes
    Route::resource('email-configs', EmailConfigController::class);
    Route::get('email-configs/active', [EmailConfigController::class, 'active'])->name('email-configs.active');
    Route::get('email-configs/{id}/password', [EmailConfigController::class, 'getPassword'])->name('email-configs.password');
    Route::patch('email-configs/{id}/set-active', [EmailConfigController::class, 'setActive'])->name('email-configs.set-active');
    Route::post('email-configs/{id}/test-connection', [EmailConfigController::class, 'testConnection'])->name('email-configs.test-connection');
    Route::post('email-configs/{id}/send-test-email', [EmailConfigController::class, 'sendTestEmail'])->name('email-configs.send-test-email');
    
    // Excel Template routes
    Route::get('excel-templates/product-template', [ExcelTemplateController::class, 'downloadProductTemplate'])->name('excel-templates.product-template');
    Route::get('excel-templates/price-update-template', [ExcelTemplateController::class, 'downloadPriceUpdateTemplate'])->name('excel-templates.price-update-template');
    Route::post('excel-templates/upload-products', [ExcelTemplateController::class, 'uploadProductFile'])->name('excel-templates.upload-products');
    Route::post('excel-templates/upload-price-updates', [ExcelTemplateController::class, 'uploadPriceUpdateFile'])->name('excel-templates.upload-price-updates');
    
    // Product routes
    Route::resource('products', ProductController::class);
    Route::get('products/featured', [ProductController::class, 'featured'])->name('products.featured');
    Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
    Route::get('products/search', [ProductController::class, 'search'])->name('products.search');
    Route::get('products/stats', [ProductController::class, 'stats'])->name('products.stats');
    Route::get('products/category/{categoryId}', [ProductController::class, 'byCategory'])->name('products.by-category');
    Route::get('products/brand/{brandId}', [ProductController::class, 'byBrand'])->name('products.by-brand');
    Route::patch('products/{id}/stock', [ProductController::class, 'updateStock'])->name('products.update-stock');
    Route::post('products/bulk-update-prices', [ProductController::class, 'bulkUpdatePrices'])->name('products.bulk-update-prices');
    
    // Product Image routes
    Route::get('products/{productId}/images', [ProductImageController::class, 'index'])->name('product-images.index');
    Route::post('products/{productId}/images', [ProductImageController::class, 'store'])->name('product-images.store');
    Route::post('products/{productId}/images/upload', [ProductImageController::class, 'uploadImages'])->name('product-images.upload');
    Route::get('products/{productId}/images/main', [ProductImageController::class, 'getMainImage'])->name('product-images.main');
    Route::get('products/{productId}/images/stats', [ProductImageController::class, 'getImageStats'])->name('product-images.stats');
    Route::delete('products/{productId}/images', [ProductImageController::class, 'deleteProductImages'])->name('product-images.delete-all');
    Route::patch('products/{productId}/images/reorder', [ProductImageController::class, 'reorder'])->name('product-images.reorder');
    Route::get('product-images/{id}', [ProductImageController::class, 'show'])->name('product-images.show');
    Route::put('product-images/{id}', [ProductImageController::class, 'update'])->name('product-images.update');
    Route::patch('product-images/{id}', [ProductImageController::class, 'update'])->name('product-images.patch');
    Route::delete('product-images/{id}', [ProductImageController::class, 'destroy'])->name('product-images.destroy');
    Route::patch('product-images/{id}/set-main', [ProductImageController::class, 'setAsMain'])->name('product-images.set-main');
    
    // Favorite routes (specific first to avoid collision with resource wildcard)
    Route::get('favorites/my-favorites', [FavoriteController::class, 'getMyFavorites'])->name('favorites.my-favorites');
    Route::get('favorites/my-favorites-ids', [FavoriteController::class, 'getMyFavoriteIds'])->name('favorites.my-favorites-ids');
    Route::get('favorites/user/{userId}', [FavoriteController::class, 'getUserFavorites'])->name('favorites.user');
    Route::get('favorites/category/{categoryId}', [FavoriteController::class, 'getFavoritesByCategory'])->name('favorites.by-category');
    Route::get('favorites/brand/{brandId}', [FavoriteController::class, 'getFavoritesByBrand'])->name('favorites.by-brand');
    Route::post('favorites/toggle/{productId}', [FavoriteController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::delete('favorites/product/{productId}', [FavoriteController::class, 'removeByProduct'])->name('favorites.remove-by-product');
    Route::delete('favorites/clear/all', [FavoriteController::class, 'clearMyFavorites'])->name('favorites.clear-my');
    Route::delete('favorites/user/{userId}/clear', [FavoriteController::class, 'clearUserFavorites'])->name('favorites.clear-user');
    Route::resource('favorites', FavoriteController::class);

    // Home Content Routes
    Route::prefix('home-content')->name('home-content.')->group(function () {
        // Carousel Items
        Route::get('carousel-items', [HomeContentController::class, 'indexCarouselItems'])->name('carousel-items.index');
        Route::get('carousel-items/create', [HomeContentController::class, 'createCarouselItem'])->name('carousel-items.create');
        Route::post('carousel-items', [HomeContentController::class, 'storeCarouselItem'])->name('carousel-items.store');
        Route::get('carousel-items/{id}', [HomeContentController::class, 'showCarouselItem'])->name('carousel-items.show');
        Route::get('carousel-items/{id}/edit', [HomeContentController::class, 'editCarouselItem'])->name('carousel-items.edit');
        Route::put('carousel-items/{id}', [HomeContentController::class, 'updateCarouselItem'])->name('carousel-items.update');
        Route::delete('carousel-items/{id}', [HomeContentController::class, 'destroyCarouselItem'])->name('carousel-items.destroy');
        Route::patch('carousel-items/{id}/toggle', [HomeContentController::class, 'toggleCarouselItem'])->name('carousel-items.toggle');

        // Stats
        Route::get('stats', [HomeContentController::class, 'getStats'])->name('stats');
    });

    // Messages Routes
    Route::prefix('messages')->name('messages.')->middleware('auth')->group(function () {
        // User Messages
        Route::get('/', [MessagesController::class, 'index'])->name('index');
        Route::post('/', [MessagesController::class, 'create'])->name('store');
        Route::get('conversations', [MessagesController::class, 'getUserConversations'])->name('conversations');
        Route::get('unread-count', [MessagesController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('unread', [MessagesController::class, 'getUnreadMessages'])->name('unread');
        Route::get('sent', [MessagesController::class, 'getSentMessages'])->name('sent');
        Route::get('received', [MessagesController::class, 'getReceivedMessages'])->name('received');
        Route::get('search', [MessagesController::class, 'searchMessages'])->name('search');
        Route::get('stats', [MessagesController::class, 'getMessageStats'])->name('stats');
        
        // Conversation Management
        Route::get('conversation/{otherUserId}', [MessagesController::class, 'getConversation'])->name('conversation');
        Route::patch('conversation/{otherUserId}/mark-read', [MessagesController::class, 'markConversationAsRead'])->name('conversation.mark-read');
        Route::delete('conversation/{otherUserId}', [MessagesController::class, 'deleteConversation'])->name('conversation.delete');
        
        // Individual Message Management
        Route::get('{id}', [MessagesController::class, 'show'])->name('show');
        Route::put('{id}', [MessagesController::class, 'update'])->name('update');
        Route::delete('{id}', [MessagesController::class, 'destroy'])->name('destroy');
        Route::patch('{id}/mark-read', [MessagesController::class, 'markAsRead'])->name('mark-read');
        Route::patch('{id}/mark-unread', [MessagesController::class, 'markAsUnread'])->name('mark-unread');
        
        // Anonymous Messages (Admin Only)
        Route::middleware('admin')->prefix('anonymous')->name('anonymous.')->group(function () {
            Route::get('/', [MessagesController::class, 'findAllAnonymousMessages'])->name('index');
            Route::get('stats', [MessagesController::class, 'getAnonymousMessageStats'])->name('stats');
            Route::get('{id}', [MessagesController::class, 'findOneAnonymousMessage'])->name('show');
            Route::patch('{id}/status', [MessagesController::class, 'updateAnonymousMessageStatus'])->name('update-status');
            Route::post('{id}/reply', [MessagesController::class, 'replyToAnonymousMessage'])->name('reply');
            Route::delete('{id}', [MessagesController::class, 'deleteAnonymousMessage'])->name('destroy');
        });
    });

    // Iyzipay Info Routes (Admin Only)
    Route::prefix('iyzipay')->name('iyzipay.')->middleware('admin')->group(function () {
        // Configuration Management
        Route::get('configs', [IyzipayInfoController::class, 'index'])->name('configs.index');
        Route::get('configs/active', [IyzipayInfoController::class, 'getActiveConfig'])->name('configs.active');
        Route::get('configs/create', [IyzipayInfoController::class, 'create'])->name('configs.create');
        Route::post('configs', [IyzipayInfoController::class, 'store'])->name('configs.store');
        Route::get('configs/{id}', [IyzipayInfoController::class, 'show'])->name('configs.show');
        Route::get('configs/{id}/for-edit', [IyzipayInfoController::class, 'getForEdit'])->name('configs.for-edit');
        Route::get('configs/{id}/edit', [IyzipayInfoController::class, 'edit'])->name('configs.edit');
        Route::put('configs/{id}', [IyzipayInfoController::class, 'update'])->name('configs.update');
        Route::patch('configs/{id}/set-active', [IyzipayInfoController::class, 'setActive'])->name('configs.set-active');
        Route::delete('configs/{id}', [IyzipayInfoController::class, 'destroy'])->name('configs.destroy');
        
        // Debug Routes
        Route::get('debug/production-status', [IyzipayInfoController::class, 'checkProductionStatus'])->name('debug.production-status');
    });

    // Payment Routes (Authenticated Users)
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::post('threeds-initialize', [IyzipayInfoController::class, 'initializeThreedsPayment'])->name('threeds.initialize');
        Route::post('threeds-complete', [IyzipayInfoController::class, 'completeThreedsPayment'])->name('threeds.complete');
        Route::post('create', [IyzipayInfoController::class, 'createPayment'])->name('create');
        Route::post('installment-info', [IyzipayInfoController::class, 'getInstallmentInfo'])->name('installment-info');
        Route::post('finalize-and-create-order', [IyzipayInfoController::class, 'finalizePaymentAndCreateOrder'])->name('finalize-and-create-order');
    });

    // Tickets (WEB) - SPA monolithic routes (session auth)
    Route::prefix('tickets')->name('tickets.')->group(function () {
        // Authenticated user routes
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

});

// Public Routes (No Authentication Required)

// Iyzipay Callback Routes moved to api.php to avoid CSRF issues

// Public Anonymous Message Route
Route::post('contact/anonymous', [MessagesController::class, 'createAnonymousMessage'])->name('contact.anonymous');

// ============================================================================


// ============================================================================
// SEARCH ROUTES
// ============================================================================

// Public Search Routes
Route::prefix('search')->name('search.')->group(function () {
    // Public routes
    Route::get('/', [SearchController::class, 'search'])->name('index');
    Route::get('/suggestions', [SearchController::class, 'suggestions'])->name('suggestions');
    Route::get('/popular', [SearchController::class, 'popular'])->name('popular');
    Route::get('/trending', [SearchController::class, 'trending'])->name('trending');
    Route::get('/category', [SearchController::class, 'searchInCategory'])->name('category');
    Route::get('/brand', [SearchController::class, 'searchInBrand'])->name('brand');
    Route::get('/price-range', [SearchController::class, 'searchByPriceRange'])->name('price-range');
    
    // Admin routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/stats', [SearchController::class, 'stats'])->name('stats');
    });
});

// Tickets Routes
Route::prefix('tickets')->name('tickets.')->group(function () {
    // Public routes (authenticated users)
    Route::middleware(['auth'])->group(function () {
        Route::post('/', [TicketsController::class, 'create'])->name('create');
        Route::post('/with-files', [TicketsController::class, 'createWithFiles'])->name('create-with-files');
        Route::get('/my-tickets', [TicketsController::class, 'myTickets'])->name('my-tickets');
        Route::get('/{id}', [TicketsController::class, 'show'])->name('show');
        Route::patch('/{id}', [TicketsController::class, 'update'])->name('update');
        // Update ticket with files
        Route::post('/{id}/with-files', [TicketsController::class, 'updateWithFiles'])->name('update-with-files');
        
        // Ticket responses
        Route::post('/responses', [TicketsController::class, 'createResponse'])->name('responses.create');
        Route::post('/responses/with-files', [TicketsController::class, 'createResponseWithFiles'])->name('responses.create-with-files');
        Route::get('/responses/{id}', [TicketsController::class, 'showResponse'])->name('responses.show');
        Route::patch('/responses/{id}', [TicketsController::class, 'updateResponse'])->name('responses.update');
    });
    
    // Ticket routes (admin only)
    Route::middleware(['auth', 'admin'])->prefix('admin/tickets')->group(function () {
        Route::get('/', [TicketsController::class, 'index'])->name('admin.tickets.index');
        Route::get('/stats', [TicketsController::class, 'stats'])->name('admin.tickets.stats');
        Route::patch('/{id}/close', [TicketsController::class, 'close'])->name('admin.tickets.close');
        Route::patch('/{id}/solve', [TicketsController::class, 'solve'])->name('admin.tickets.solve');
        Route::patch('/{id}/reopen', [TicketsController::class, 'reopen'])->name('admin.tickets.reopen');
        Route::delete('/{id}', [TicketsController::class, 'destroy'])->name('admin.tickets.destroy');
        Route::delete('/responses/{id}', [TicketsController::class, 'destroyResponse'])->name('admin.tickets.responses.destroy');
        Route::patch('/responses/{id}', [TicketsController::class, 'updateResponse'])->name('admin.tickets.responses.update');
    });
});

// Reports routes (admin only)
Route::middleware(['auth', 'admin'])->prefix('reports')->group(function () {
    Route::get('/', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/dashboard-data', [ReportsController::class, 'getDashboardData'])->name('reports.dashboard');
    Route::get('/sales-data', [ReportsController::class, 'getSalesData'])->name('reports.sales.data');
    Route::get('/products-data', [ReportsController::class, 'getProductsData'])->name('reports.products.data');
    Route::get('/customers-data', [ReportsController::class, 'getCustomersData'])->name('reports.customers.data');
    Route::get('/order-status-data', [ReportsController::class, 'getOrderStatusData'])->name('reports.order-status.data');
    Route::get('/revenue-data', [ReportsController::class, 'getRevenueData'])->name('reports.revenue.data');
    
    // Export routes
    Route::get('/export/sales', [ReportsController::class, 'exportSalesReport'])->name('reports.export.sales');
    Route::get('/export/products', [ReportsController::class, 'exportProductsReport'])->name('reports.export.products');
    Route::get('/export/customers', [ReportsController::class, 'exportCustomersReport'])->name('reports.export.customers');
    Route::get('/export/revenue', [ReportsController::class, 'exportRevenueReport'])->name('reports.export.revenue');
    
    Route::get('/sales', [ReportsController::class, 'salesReportPage'])->name('reports.sales');
    Route::get('/products', [ReportsController::class, 'productsReportPage'])->name('reports.products');
    Route::get('/customers', [ReportsController::class, 'customersReportPage'])->name('reports.customers');
    Route::get('/order-status', [ReportsController::class, 'orderStatusReportPage'])->name('reports.order-status');
    Route::get('/revenue', [ReportsController::class, 'revenueReportPage'])->name('reports.revenue');
    Route::get('/categories', [ReportsController::class, 'categoriesReportPage'])->name('reports.categories');
    Route::get('/brands', [ReportsController::class, 'brandsReportPage'])->name('reports.brands');
    Route::get('/monthly-comparison', [ReportsController::class, 'monthlyComparisonPage'])->name('reports.monthly-comparison');
});

// Excel Template Routes (admin only)
Route::middleware(['auth', 'admin'])->prefix('admin/excel')->name('admin.excel.')->group(function () {
    // Product Templates
    Route::get('/product-template', [ExcelTemplateController::class, 'downloadProductTemplate'])->name('product-template');
    Route::post('/import-products', [ExcelTemplateController::class, 'uploadProductFile'])->name('import-products');
    
    // Price Templates
    Route::get('/price-template', [ExcelTemplateController::class, 'downloadPriceUpdateTemplate'])->name('price-template');
    Route::post('/update-prices', [ExcelTemplateController::class, 'uploadPriceUpdateFile'])->name('update-prices');
});

// ADMIN SİPARİŞLER ROUTE - ÖZEL (GÜÇLÜ GÜVENLİK)
Route::middleware(['auth', 'admin'])->get('/admin/siparisler', function () {
    return Inertia::render('Admin/Orders');
})->name('admin.siparisler');

// ADMIN SİPARİŞLER DATA ENDPOINTS (GÜÇLÜ GÜVENLİK)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/orders-data', [OrdersController::class, 'index'])->name('admin.orders.data');
    Route::get('/admin/orders-stats', [OrdersController::class, 'statistics'])->name('admin.orders.stats');
    Route::get('/admin/siparisler/{order}/pdf', [OrdersController::class, 'exportPdf'])->name('admin.siparisler.pdf');
    Route::patch('/admin/siparisler/{order}/status', [OrdersController::class, 'updateStatus'])->name('admin.siparisler.status');
    Route::patch('/admin/siparisler/{order}/payment-status', [OrdersController::class, 'updatePaymentStatus'])->name('admin.siparisler.payment-status');
    Route::patch('/admin/siparisler/{order}/cancel', [OrdersController::class, 'cancelOrder'])->name('admin.siparisler.cancel');
    Route::delete('/admin/siparisler/{order}', [OrdersController::class, 'deleteOrder'])->name('admin.siparisler.delete');
});

require __DIR__.'/auth.php';
