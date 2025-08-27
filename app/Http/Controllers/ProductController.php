<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use App\Services\ProductImageService;
use App\Models\CompanyInfo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private ProductImageService $productImageService
    ) {}

    /**
     * Display a listing of products
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'category_id', 'subcategory_id', 'sub_subcategory_id', 'brand_id', 'unit_id', 'is_active', 
            'is_featured', 'in_stock', 'low_stock', 'price_min', 
            'price_max', 'search', 'tags'
        ]);
        
        $sortOptions = [
            'sort_by' => $request->get('sortBy', $request->get('sort_by', 'created_at')),
            'sort_order' => $request->get('sortOrder', $request->get('sort_order', 'desc'))
        ];
        
        $page = (int) $request->get('page', 1);
        $limit = (int) $request->get('limit', 50);
        
        $result = $this->productService->findAll($filters, $sortOptions, $page, $limit);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'meta' => [
                    'total' => $result['total'],
                    'page' => $result['page'],
                    'limit' => $result['limit'],
                    'pages' => $result['pages']
                ]
            ]);
        }
        
        return Inertia::render('Admin/Products', [
            'products' => $result['data'],
            'allCategories' => \App\Models\Category::where('is_active', true)->select('id', 'name')->get(),
            'allSubcategories' => \App\Models\Subcategory::where('is_active', true)->with('category')->select('id', 'name', 'category_id')->get(),
            'allSubSubcategories' => \App\Models\SubSubcategory::where('is_active', true)->with('subcategory')->select('id', 'name', 'subcategory_id')->get(),
            'allBrands' => \App\Models\Brand::where('is_active', true)->select('id', 'name')->get(),
            'allUnits' => \App\Models\Unit::where('is_active', true)->select('id', 'name', 'abbreviation')->get(),
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new product
     */
    public function create(): Response
    {
        return Inertia::render('Products/Create');
    }

    /**
     * Store a newly created product with images
     */
    public function store(CreateProductRequest $request)
    {
        try {
            $data = $request->validated();
            \Log::info('Product store attempt', ['data' => $data]);
            
            // Create product first
            $product = $this->productService->create($data);
            \Log::info('Product created', ['product_id' => $product->id, 'product_name' => $product->name]);
            
            // Handle images if provided
            if ($request->hasFile('images') || $request->has('image_urls')) {
                \Log::info('Processing images', [
                    'has_files' => $request->hasFile('images'),
                    'has_urls' => $request->has('image_urls')
                ]);
                $this->handleProductImages($product->id, $request);
            }
            
            // Load product with images for response
            $product->load('images');
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ürün başarıyla oluşturuldu.',
                    'data' => $product
                ], 201);
            }
            
            return redirect()->route('admin.urunler')
                ->with('success', 'Ürün başarıyla oluşturuldu.');
                
        } catch (\Exception $e) {
            \Log::error('Product store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün oluşturulurken bir hata oluştu: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ürün oluşturulurken bir hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified product
     */
    public function show(string $id, Request $request)
    {
        $product = $this->productService->findOne($id);
        
        if (!$product) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı.'
                ], 404);
            }
            
            abort(404, 'Ürün bulunamadı.');
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        }
        
        return Inertia::render('Admin/ProductShow', [
            'product' => $product
        ]);
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(string $id): Response
    {
        $product = $this->productService->findOne($id);
        
        if (!$product) {
            abort(404, 'Ürün bulunamadı.');
        }
        
        return Inertia::render('Products/Edit', [
            'product' => $product
        ]);
    }

    /**
     * Update the specified product with images
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        try {
            $data = $request->validated();
            
            // Update product
            $product = $this->productService->update($id, $data);
            
            if (!$product) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ürün bulunamadı.'
                    ], 404);
                }
                
                return back()->withErrors(['error' => 'Ürün bulunamadı.']);
            }
            
            // Handle image removal
            if ($request->has('remove_images')) {
                foreach ($request->remove_images as $imageId) {
                    $this->productImageService->delete($imageId);
                }
            }
            
            // Handle new images
            if ($request->hasFile('images') || $request->has('image_urls')) {
                $this->handleProductImages($product->id, $request);
            }
            
            // Load product with images for response
            $product->load('images');
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ürün başarıyla güncellendi.',
                    'data' => $product
                ]);
            }
            
            return redirect()->route('admin.urunler')
                           ->with('success', 'Ürün başarıyla güncellendi.');
                           
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün güncellenirken hata oluştu: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Ürün güncellenirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified product
     */
    public function destroy(string $id, Request $request)
    {
        try {
            $deleted = $this->productService->remove($id);
            
            if (!$deleted) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ürün bulunamadı.'
                    ], 404);
                }
                
                return back()->withErrors(['error' => 'Ürün bulunamadı.']);
            }
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ürün başarıyla silindi.'
                ]);
            }
            
            return redirect()->route('admin.urunler')
                           ->with('success', 'Ürün başarıyla silindi.');
                           
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün silinirken hata oluştu: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Ürün silinirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Get featured products
     */
    public function featured(Request $request): JsonResponse
    {
        $limit = (int) $request->get('limit', 10);
        $products = $this->productService->getFeaturedProducts($limit);
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get low stock products
     */
    public function lowStock(Request $request): JsonResponse
    {
        $products = $this->productService->getLowStockProducts();
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Search products
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $limit = (int) $request->get('limit', 50);
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Arama terimi gereklidir.'
            ], 400);
        }
        
        $products = $this->productService->search($query, $limit);
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get products by category
     */
    public function byCategory(string $categoryId, Request $request): JsonResponse
    {
        $limit = (int) $request->get('limit', 50);
        $products = $this->productService->getByCategory($categoryId, $limit);
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get products by brand
     */
    public function byBrand(string $brandId, Request $request): JsonResponse
    {
        $limit = (int) $request->get('limit', 50);
        $products = $this->productService->getByBrand($brandId, $limit);
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Update product stock
     */
    public function updateStock(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ], [
            'stock.required' => 'Stok miktarı gereklidir.',
            'stock.integer' => 'Stok miktarı sayı olmalıdır.',
            'stock.min' => 'Stok miktarı 0 veya daha büyük olmalıdır.'
        ]);
        
        try {
            $product = $this->productService->updateStock($id, $request->stock);
            
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı.'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Stok başarıyla güncellendi.',
                'data' => $product
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Stok güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get product statistics
     */
    public function stats(Request $request): JsonResponse
    {
        try {
            $stats = $this->productService->getStats();
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İstatistikler alınırken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update prices
     */
    public function bulkUpdatePrices(Request $request): JsonResponse
    {
        $request->validate([
            'updates' => 'required|array',
            'updates.*.id' => 'required|string',
            'updates.*.price' => 'required|numeric|min:0.01'
        ], [
            'updates.required' => 'Güncelleme verileri gereklidir.',
            'updates.array' => 'Güncelleme verileri dizi formatında olmalıdır.',
            'updates.*.id.required' => 'Ürün ID gereklidir.',
            'updates.*.price.required' => 'Fiyat gereklidir.',
            'updates.*.price.numeric' => 'Fiyat sayısal olmalıdır.',
            'updates.*.price.min' => 'Fiyat 0.01\'den büyük olmalıdır.'
        ]);
        
        try {
            $results = $this->productService->bulkUpdatePrices($request->updates);
            
            return response()->json([
                'success' => true,
                'message' => 'Toplu fiyat güncelleme tamamlandı.',
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Toplu fiyat güncelleme sırasında hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle product images during create/update
     */
    private function handleProductImages(string $productId, $request): void
    {
        $imageOrder = 0;
        $mainImageIndex = $request->input('main_image_index', 0);
        
        // Handle file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $imageData = [
                    'product_id' => $productId,
                    'order' => $imageOrder,
                    'is_main' => ($index === $mainImageIndex)
                ];
                
                $this->productImageService->uploadImage($file, $imageData);
                $imageOrder++;
            }
        }
        
        // Handle URL images
        if ($request->has('image_urls')) {
            foreach ($request->input('image_urls') as $index => $url) {
                if (!empty($url)) {
                    $imageData = [
                        'product_id' => $productId,
                        'url' => $url,
                        'order' => $imageOrder,
                        'is_main' => ($imageOrder === $mainImageIndex)
                    ];
                    
                    $this->productImageService->create($imageData);
                    $imageOrder++;
                }
            }
        }
    }

    /**
     * Toggle product active status
     */
    public function toggleActive(string $id): JsonResponse
    {
        try {
            $product = $this->productService->findOne($id);
            $product->update(['is_active' => !$product->is_active]);
            
            return response()->json([
                'success' => true,
                'message' => 'Ürün durumu başarıyla güncellendi',
                'is_active' => $product->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ürün durumu güncellenirken hata oluştu'
            ], 500);
        }
    }

    /**
     * Display a listing of products for customers
     */
    public function customerIndex(Request $request)
    {
        $filters = $request->only([
            'category_id', 'subcategory_id', 'sub_subcategory_id', 'brand_id', 'unit_id',
            'price_min', 'price_max', 'search', 'tags', 'color', 'is_spot_product'
        ]);
        
        // Müşteriler sadece aktif ürünleri görebilir
        $filters['is_active'] = true;
        
        $sortOptions = [
            'sort_by' => $request->get('sortBy', $request->get('sort_by', 'created_at')),
            'sort_order' => $request->get('sortOrder', $request->get('sort_order', 'desc'))
        ];
        
        $page = (int) $request->get('page', 1);
        $limit = (int) $request->get('limit', 20);
        
        $result = $this->productService->findAll($filters, $sortOptions, $page, $limit);
        
        // Müşteri discount rate'ini al
        $customerDiscountRate = 0;
        if (auth()->check()) {
            $customerDiscountRate = (float) (auth()->user()->discount_rate ?? 0);
            \Log::info('Kullanıcı discount_rate', [
                'user_id' => auth()->id(),
                'discount_rate' => auth()->user()->discount_rate
            ]);
        }
        
        // Her ürün için price breakdown ekle
        $result['data'] = collect($result['data'])->map(function ($product) use ($customerDiscountRate) {
            $product->price_breakdown = $product->getPriceBreakdown($customerDiscountRate);
            return $product;
        })->toArray();
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'meta' => [
                    'total' => $result['total'],
                    'page' => $result['page'],
                    'limit' => $result['limit'],
                    'pages' => $result['pages']
                ]
            ]);
        }
        
        return Inertia::render('Customer/Products', [
            'products' => $result['data'],
            'pagination' => [
                'total' => $result['total'],
                'page' => $result['page'],
                'limit' => $result['limit'],
                'pages' => $result['pages']
            ],
            'allCategories' => \App\Models\Category::where('is_active', true)->select('id', 'name')->get(),
            'allSubcategories' => \App\Models\Subcategory::where('is_active', true)->with('category')->select('id', 'name', 'category_id')->get(),
            'allSubSubcategories' => \App\Models\SubSubcategory::where('is_active', true)->with('subcategory')->select('id', 'name', 'subcategory_id')->get(),
            'allBrands' => \App\Models\Brand::where('is_active', true)->select('id', 'name')->get(),
            'allUnits' => \App\Models\Unit::where('is_active', true)->select('id', 'name', 'abbreviation')->get(),
            'allColors' => $this->getUniqueColors(),
            'filters' => $filters,
            'customerDiscountRate' => $customerDiscountRate,
            'currentUser' => auth()->check() ? [
                'id' => auth()->user()->id,
                'name' => auth()->user()->name,
                'lastname' => auth()->user()->lastname,
                'email' => auth()->user()->email,
                'discount_rate' => auth()->user()->discount_rate ?? 0,
                // Diğer gerekli alanlar eklenebilir
            ] : null,
            // ÖNEMLİ: Global paylaşılan 'companyInfo' (HandleInertiaRequests) navbar tarafından kullanılıyor.
            // Burada override etmemek için sadece fiyatlandırma ayarlarını ayrı bir isimle gönderiyoruz.
            'companySettings' => (function () {
                $ci = CompanyInfo::getInstance();
                return [
                    'vat_included' => (bool) $ci->vat_included,
                    'default_vat_rate' => (float) $ci->default_vat_rate,
                ];
            })(),
        ]);
    }

    /**
     * Display the specified product for customers
     */
    public function customerShow(string $id, Request $request)
    {
        $product = $this->productService->findOne($id);
        
        if (!$product || !$product->is_active) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı.'
                ], 404);
            }
            
            abort(404, 'Ürün bulunamadı.');
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        }
        
        // Müşteri discount rate'ini al
        $customerDiscountRate = 0;
        if (auth()->check()) {
            $customerDiscountRate = (float) (auth()->user()->discount_rate ?? 0);
        }
        
        // Price breakdown ekle
        $product->price_breakdown = $product->getPriceBreakdown($customerDiscountRate);
        
        return Inertia::render('Customer/ProductDetail', [
            'product' => $product,
            'customerDiscountRate' => $customerDiscountRate,
            'currentUser' => auth()->check() ? [
                'id' => auth()->user()->id,
                'name' => auth()->user()->name,
                'lastname' => auth()->user()->lastname,
                'email' => auth()->user()->email,
                'discount_rate' => auth()->user()->discount_rate ?? 0,
            ] : null,
            'companyInfo' => CompanyInfo::getInstance()
        ]);
    }

    /**
     * Get unique colors from products
     */
    private function getUniqueColors(): array
    {
        $products = \App\Models\Product::whereNotNull('color')
            ->where('color', '!=', '')
            ->where('is_active', true)
            ->select('color')
            ->get();

        $colors = [];
        foreach ($products as $product) {
            if ($product->color && is_array($product->color)) {
                $colorData = $product->color;
                if (isset($colorData['name']) && isset($colorData['code'])) {
                    $colors[$colorData['name']] = $colorData;
                }
            }
        }

        return array_values($colors);
    }
}
