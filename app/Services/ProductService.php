<?php

namespace App\Services;

use App\Models\Product;
use App\Services\ProductImageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(
        private ProductImageService $productImageService
    ) {}

    /**
     * Find all products with filters, sorting and pagination
     */
    public function findAll(
        array $filters = [],
        array $sortOptions = [],
        int $page = 1,
        int $limit = 50
    ): array {
        $query = Product::with(['category', 'brand', 'unit', 'images']);
        
        // Apply filters
        $this->applyFilters($query, $filters);
        
        // Apply sorting
        $this->applySorting($query, $sortOptions);
        
        // Get total count before pagination
        $total = $query->count();
        
        // Apply pagination
        $products = $query->skip(($page - 1) * $limit)
                         ->take($limit)
                         ->get();
        
        return [
            'data' => $products,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ];
    }

    /**
     * Find product by ID
     */
    public function findOne(string $id): ?Product
    {
        return Product::with(['category', 'brand', 'unit', 'images'])
                     ->find($id);
    }

    /**
     * Create new product
     */
    public function create(array $data): Product
    {
        // Set created_by_id to current authenticated user
        $data['created_by_id'] = auth()->id();
        
        // Convert string boolean values to actual booleans
        if (isset($data['is_active'])) {
            $data['is_active'] = filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($data['is_featured'])) {
            $data['is_featured'] = filter_var($data['is_featured'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($data['is_spot_product'])) {
            $data['is_spot_product'] = filter_var($data['is_spot_product'], FILTER_VALIDATE_BOOLEAN);
        }
        
        \Log::info('ProductService create called', [
            'data' => $data,
            'user_id' => auth()->id()
        ]);
        
        $product = Product::create($data);
        
        \Log::info('Product created in database', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'is_spot_product' => $product->is_spot_product
        ]);
        
        return $product;
    }

    /**
     * Update product
     */
    public function update(string $id, array $data): ?Product
    {
        $product = Product::find($id);
        
        if (!$product) {
            return null;
        }
        
        // Set updated_by_id to current authenticated user
        $data['updated_by_id'] = auth()->id();
        
        // Convert string boolean values to actual booleans
        if (isset($data['is_active'])) {
            $data['is_active'] = filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($data['is_featured'])) {
            $data['is_featured'] = filter_var($data['is_featured'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($data['is_spot_product'])) {
            $data['is_spot_product'] = filter_var($data['is_spot_product'], FILTER_VALIDATE_BOOLEAN);
        }
        
        $product->update($data);
        return $product->fresh();
    }

    /**
     * Delete product
     */
    public function remove(string $id): bool
    {
        $product = Product::find($id);
        
        if (!$product) {
            return false;
        }

        // Delete all product images first (this will also delete from Cloudinary)
        $this->productImageService->deleteProductImages($product->id);
        
        // Then delete the product
        return $product->delete();
    }

    /**
     * Get active products
     */
    public function getActiveProducts(int $limit = 50): Collection
    {
        return Product::active()
                     ->with(['category', 'brand', 'unit'])
                     ->limit($limit)
                     ->get();
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(int $limit = 10): Collection
    {
        return Product::featured()
                     ->active()
                     ->with(['category', 'brand', 'unit', 'images'])
                     ->limit($limit)
                     ->get();
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts(): Collection
    {
        return Product::lowStock()
                     ->active()
                     ->with(['category', 'brand', 'unit'])
                     ->get();
    }

    /**
     * Search products
     */
    public function search(string $query, int $limit = 50): Collection
    {
        return Product::where('name', 'LIKE', "%{$query}%")
                     ->orWhere('product_code', 'LIKE', "%{$query}%")
                     ->orWhere('barcode', 'LIKE', "%{$query}%")
                     ->orWhere('description', 'LIKE', "%{$query}%")
                     ->active()
                     ->with(['category', 'brand', 'unit'])
                     ->limit($limit)
                     ->get();
    }

    /**
     * Get products by category
     */
    public function getByCategory(string $categoryId, int $limit = 50): Collection
    {
        return Product::byCategory($categoryId)
                     ->active()
                     ->with(['category', 'brand', 'unit'])
                     ->limit($limit)
                     ->get();
    }

    /**
     * Get products by brand
     */
    public function getByBrand(string $brandId, int $limit = 50): Collection
    {
        return Product::byBrand($brandId)
                     ->active()
                     ->with(['category', 'brand', 'unit'])
                     ->limit($limit)
                     ->get();
    }

    /**
     * Update product stock
     */
    public function updateStock(string $id, int $quantity): ?Product
    {
        $product = Product::find($id);
        
        if (!$product) {
            return null;
        }
        
        $product->update(['stock' => $quantity]);
        return $product->fresh();
    }

    /**
     * Bulk update prices
     */
    public function bulkUpdatePrices(array $priceUpdates): array
    {
        $results = [
            'success' => [],
            'errors' => []
        ];
        
        foreach ($priceUpdates as $update) {
            try {
                $product = Product::find($update['id']);
                
                if (!$product) {
                    $results['errors'][] = [
                        'id' => $update['id'],
                        'error' => 'Ürün bulunamadı'
                    ];
                    continue;
                }
                
                if (!isset($update['price']) || $update['price'] <= 0) {
                    $results['errors'][] = [
                        'id' => $update['id'],
                        'error' => 'Geçersiz fiyat'
                    ];
                    continue;
                }
                
                $product->update(['price' => $update['price']]);
                
                $results['success'][] = [
                    'id' => $product->id,
                    'product_code' => $product->product_code,
                    'name' => $product->name,
                    'old_price' => $product->getOriginal('price'),
                    'new_price' => $product->price
                ];
                
            } catch (\Exception $e) {
                $results['errors'][] = [
                    'id' => $update['id'] ?? 'unknown',
                    'error' => $e->getMessage()
                ];
            }
        }
        
        return $results;
    }

    /**
     * Get product statistics
     */
    public function getStats(): array
    {
        return [
            'total' => Product::count(),
            'active' => Product::active()->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'featured' => Product::featured()->count(),
            'in_stock' => Product::inStock()->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'low_stock' => Product::lowStock()->count(),
            'total_value' => Product::sum(\DB::raw('price * stock')),
            'average_price' => Product::avg('price')
        ];
    }

    /**
     * Apply filters to query
     */
    private function applyFilters($query, array $filters): void
    {
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        
        if (isset($filters['subcategory_id'])) {
            $query->where('subcategory_id', $filters['subcategory_id']);
        }
        
        if (isset($filters['sub_subcategory_id'])) {
            $query->where('sub_subcategory_id', $filters['sub_subcategory_id']);
        }
        
        if (isset($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }
        
        if (isset($filters['unit_id'])) {
            $query->where('unit_id', $filters['unit_id']);
        }
        
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }
        
        if (isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured']);
        }
        
        if (isset($filters['is_spot_product'])) {
            $query->where('is_spot_product', $filters['is_spot_product']);
        }
        
        if (isset($filters['in_stock']) && $filters['in_stock']) {
            $query->where('stock', '>', 0);
        }
        
        if (isset($filters['low_stock']) && $filters['low_stock']) {
            $query->whereRaw('stock <= low_stock_threshold');
        }
        
        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }
        
        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }
        
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('product_code', 'LIKE', "%{$search}%")
                  ->orWhere('barcode', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('subSubcategory', function($subSubQuery) use ($search) {
                      $subSubQuery->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('subcategory', function($subQuery) use ($search) {
                      $subQuery->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('category', function($catQuery) use ($search) {
                      $catQuery->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('brand', function($brandQuery) use ($search) {
                      $brandQuery->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        if (isset($filters['color'])) {
            $colorSearch = $filters['color'];
            $query->where(function($q) use ($colorSearch) {
                $q->whereJsonContains('color->name', $colorSearch)
                  ->orWhereJsonContains('color->code', $colorSearch)
                  ->orWhere(\DB::raw("JSON_UNQUOTE(JSON_EXTRACT(color, '$.name'))"), 'LIKE', "%{$colorSearch}%");
            });
        }
        
        if (isset($filters['tags'])) {
            $tags = is_array($filters['tags']) ? $filters['tags'] : [$filters['tags']];
            foreach ($tags as $tag) {
                $query->whereJsonContains('tags', $tag);
            }
        }
    }

    /**
     * Apply sorting to query
     */
    private function applySorting($query, array $sortOptions): void
    {
        $sortBy = $sortOptions['sort_by'] ?? 'created_at';
        $sortOrder = $sortOptions['sort_order'] ?? 'desc';
        
        // Validate sort order
        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }
        
        // Apply sorting based on field
        switch ($sortBy) {
            case 'name':
                $query->orderBy('name', $sortOrder);
                break;
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'stock':
                $query->orderBy('stock', $sortOrder);
                break;
            case 'created_at':
                $query->orderBy('created_at', $sortOrder);
                break;
            case 'updated_at':
                $query->orderBy('updated_at', $sortOrder);
                break;
            case 'product_code':
                $query->orderBy('product_code', $sortOrder);
                break;
            case 'sold_quantity':
                $query->orderBy('sold_quantity', $sortOrder);
                break;
            case 'ratings':
                $query->orderBy('ratings', $sortOrder);
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
    }
}
