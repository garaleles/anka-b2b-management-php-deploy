<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\SubSubcategory;
use App\Models\Brand;
use App\Models\SearchLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SearchService
{
    /**
     * Global search with filters.
     */
    public function globalSearch(array $filters): array
    {
        $query = $filters['query'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $categoryType = $filters['category_type'] ?? 'category'; // category, subcategory, sub_subcategory
        $brandId = $filters['brand_id'] ?? null;
        $minPrice = $filters['min_price'] ?? null;
        $maxPrice = $filters['max_price'] ?? null;
        $sortBy = $filters['sort_by'] ?? 'relevance';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $limit = $filters['limit'] ?? 20;

        // Product search
        $productQuery = Product::with(['category', 'brand', 'images'])
            ->where('is_active', true);

        // Search term filter
        if ($query) {
            $productQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('product_code', 'LIKE', "%{$query}%")
                  ->orWhere('barcode', 'LIKE', "%{$query}%");
            });
        }

        // Category filter based on type
        if ($categoryId) {
            switch ($categoryType) {
                case 'subcategory':
                    $productQuery->where('subcategory_id', $categoryId);
                    break;
                case 'sub_subcategory':
                    $productQuery->where('sub_subcategory_id', $categoryId);
                    break;
                case 'category':
                default:
                    $productQuery->where('category_id', $categoryId);
                    break;
            }
        }

        // Brand filter
        if ($brandId) {
            $productQuery->where('brand_id', $brandId);
        }

        // Price range filter
        if ($minPrice !== null && $maxPrice !== null) {
            $productQuery->whereBetween('price', [$minPrice, $maxPrice]);
        } elseif ($minPrice !== null) {
            $productQuery->where('price', '>=', $minPrice);
        } elseif ($maxPrice !== null) {
            $productQuery->where('price', '<=', $maxPrice);
        }

        // Sorting
        switch ($sortBy) {
            case 'price':
                $productQuery->orderBy('price', 'asc'); // Düşük→Yüksek
                break;
            case 'price_desc':
                $productQuery->orderBy('price', 'desc'); // Yüksek→Düşük
                break;
            case 'name':
                $productQuery->orderBy('name', 'asc'); // A→Z
                break;
            case 'name_desc':
                $productQuery->orderBy('name', 'desc'); // Z→A
                break;
            case 'created_at':
                $productQuery->orderBy('created_at', $sortOrder);
                break;
            case 'popularity':
                $productQuery->orderBy('sold_quantity', 'desc');
                break;
            case 'relevance':
            default:
                if ($query) {
                    // Relevance scoring with raw SQL
                    $productQuery->selectRaw('*, 
                        CASE 
                            WHEN name LIKE ? THEN 1
                            WHEN name LIKE ? THEN 2
                            WHEN name LIKE ? THEN 3
                            ELSE 4
                        END as relevance_score', 
                        [$query, "{$query}%", "%{$query}%"]
                    )
                    ->orderBy('relevance_score', 'asc')
                    ->orderBy('name', 'asc');
                } else {
                    $productQuery->orderBy('created_at', 'desc');
                }
                break;
        }

        $totalProducts = $productQuery->count();
        $products = $productQuery->limit($limit)->get();

        // Category search (Categories, Subcategories, SubSubcategories)
        $categories = collect();
        $subcategories = collect();
        $subSubcategories = collect();
        $totalCategories = 0;
        $totalSubcategories = 0;
        $totalSubSubcategories = 0;

        if ($query) {
            // Main Categories
            $categoryQuery = Category::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                });

            $totalCategories = $categoryQuery->count();
            $categories = $categoryQuery->limit(10)->get(); // Limit'i artırdık

            // Subcategories
            $subcategoryQuery = Subcategory::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                });

            $totalSubcategories = $subcategoryQuery->count();
            $subcategories = $subcategoryQuery->limit(10)->get(); // Limit'i artırdık

            // Sub-Subcategories
            $subSubcategoryQuery = SubSubcategory::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                });

            $totalSubSubcategories = $subSubcategoryQuery->count();
            $subSubcategories = $subSubcategoryQuery->limit(20)->get(); // Limit'i artırdık
        }

        // Combine all category types for total count
        $allCategoriesTotal = $totalCategories + $totalSubcategories + $totalSubSubcategories;
        
        // Merge all category collections with type indicators
        $allCategories = collect();
        
        foreach ($categories as $category) {
            $allCategories->push([
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'type' => 'category',
                'type_label' => 'Kategori',
                'model' => $category,
            ]);
        }
        
        foreach ($subcategories as $subcategory) {
            $allCategories->push([
                'id' => $subcategory->id,
                'name' => $subcategory->name,
                'description' => $subcategory->description,
                'type' => 'subcategory',
                'type_label' => 'Alt Kategori',
                'model' => $subcategory,
            ]);
        }
        
        // Sub-subcategories için aynı isimli olanları gruplandır
        $groupedSubSubcategories = collect();
        $subSubcategoriesByName = $subSubcategories->groupBy('name');
        
        foreach ($subSubcategoriesByName as $name => $categoryGroup) {
            // Her isim için ilk kategoriyi al, ama tüm ID'leri sakla
            $firstCategory = $categoryGroup->first();
            $allIds = $categoryGroup->pluck('id')->toArray();
            
            $groupedSubSubcategories->push([
                'id' => $firstCategory->id,
                'ids' => $allIds, // Tüm aynı isimli kategorilerin ID'leri
                'name' => $firstCategory->name,
                'description' => $firstCategory->description,
                'type' => 'sub_subcategory',
                'type_label' => 'Alt-Alt Kategori',
                'model' => $firstCategory,
            ]);
        }
        
        foreach ($groupedSubSubcategories as $subSubcategory) {
            $allCategories->push($subSubcategory);
        }

        // Brand search
        $brands = collect();
        $totalBrands = 0;

        if ($query) {
            $brandQuery = Brand::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                });

            $totalBrands = $brandQuery->count();
            $brands = $brandQuery->limit(5)->get();
        }

        return [
            'products' => $products,
            'categories' => $allCategories,
            'brands' => $brands,
            'total_products' => $totalProducts,
            'total_categories' => $allCategoriesTotal,
            'total_brands' => $totalBrands,
        ];
    }

    /**
     * Get search suggestions.
     */
    public function getSuggestions(string $query, int $limit = 8): array
    {
        if (!$query || strlen($query) < 2) {
            return [];
        }

        $suggestions = [];

        // Product suggestions
        $products = Product::select(['id', 'name'])
            ->where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(3)
            ->get();

        foreach ($products as $product) {
            $suggestions[] = [
                'id' => $product->id,
                'text' => $product->name,
                'type' => 'product',
            ];
        }

        // Category suggestions (all types)
        $categories = Category::select(['id', 'name'])
            ->where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(1)
            ->get();

        foreach ($categories as $category) {
            $suggestions[] = [
                'id' => $category->id,
                'text' => $category->name,
                'type' => 'category',
            ];
        }

        // Subcategory suggestions
        $subcategories = Subcategory::select(['id', 'name'])
            ->where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(1)
            ->get();

        foreach ($subcategories as $subcategory) {
            $suggestions[] = [
                'id' => $subcategory->id,
                'text' => $subcategory->name,
                'type' => 'subcategory',
            ];
        }

        // Sub-Subcategory suggestions
        $subSubcategories = SubSubcategory::select(['id', 'name'])
            ->where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(1)
            ->get();

        foreach ($subSubcategories as $subSubcategory) {
            $suggestions[] = [
                'id' => $subSubcategory->id,
                'text' => $subSubcategory->name,
                'type' => 'sub_subcategory',
            ];
        }

        // Brand suggestions
        $brands = Brand::select(['id', 'name'])
            ->where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(2)
            ->get();

        foreach ($brands as $brand) {
            $suggestions[] = [
                'id' => $brand->id,
                'text' => $brand->name,
                'type' => 'brand',
            ];
        }

        // Keyword suggestions from product descriptions
        $keywordProducts = Product::select(['description'])
            ->where('is_active', true)
            ->where('description', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get();

        $keywords = collect();
        foreach ($keywordProducts as $product) {
            if ($product->description) {
                $words = preg_split('/\s+/', strtolower($product->description));
                foreach ($words as $word) {
                    if (str_contains(strtolower($word), strtolower($query)) && strlen($word) > 2) {
                        $keywords->push($word);
                    }
                }
            }
        }

        $uniqueKeywords = $keywords->unique()->take(1);
        foreach ($uniqueKeywords as $keyword) {
            $suggestions[] = [
                'id' => "keyword_{$keyword}",
                'text' => $keyword,
                'type' => 'keyword',
            ];
        }

        return array_slice($suggestions, 0, $limit);
    }

    /**
     * Get popular searches.
     */
    public function getPopularSearches(int $limit = 10): array
    {
        try {
            $thirtyDaysAgo = Carbon::now()->subDays(30);

            $popularSearches = SearchLog::select('keyword')
                ->selectRaw('COUNT(keyword) as count')
                ->where('created_at', '>=', $thirtyDaysAgo)
                ->where('has_results', true)
                ->whereRaw('LENGTH(keyword) >= ?', [2])
                ->groupBy('keyword')
                ->orderByRaw('COUNT(keyword) DESC')
                ->orderBy('keyword', 'asc')
                ->limit($limit)
                ->get();

            return $popularSearches->map(function ($item) {
                return [
                    'keyword' => $item->keyword,
                    'count' => (int) $item->count,
                ];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Error fetching popular searches: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Log search activity.
     */
    public function logSearch(string $keyword, int $resultCount, ?string $ipAddress = null, ?string $userAgent = null): void
    {
        try {
            // Prevent spam: same IP, same keyword within 1 minute
            $oneMinuteAgo = Carbon::now()->subMinute();

            $recentSearch = SearchLog::where('keyword', strtolower(trim($keyword)))
                ->where('ip_address', $ipAddress)
                ->where('created_at', '>=', $oneMinuteAgo)
                ->first();

            if (!$recentSearch) {
                SearchLog::create([
                    'keyword' => strtolower(trim($keyword)),
                    'result_count' => $resultCount,
                    'has_results' => $resultCount > 0,
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error logging search: ' . $e->getMessage());
            // Continue even if logging fails
        }
    }

    /**
     * Get trending searches.
     */
    public function getTrendingSearches(int $limit = 5): array
    {
        try {
            $sevenDaysAgo = Carbon::now()->subDays(7);

            $trendingSearches = SearchLog::select('keyword')
                ->selectRaw('COUNT(keyword) as recent_count')
                ->where('created_at', '>=', $sevenDaysAgo)
                ->where('has_results', true)
                ->groupBy('keyword')
                ->havingRaw('COUNT(keyword) >= ?', [3])
                ->orderByRaw('COUNT(keyword) DESC')
                ->limit($limit)
                ->get();

            return $trendingSearches->map(function ($item) {
                return [
                    'keyword' => $item->keyword,
                    'count' => (int) $item->recent_count,
                ];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Error fetching trending searches: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get search statistics.
     */
    public function getSearchStats(): array
    {
        try {
            $thirtyDaysAgo = Carbon::now()->subDays(30);

            $stats = SearchLog::where('created_at', '>=', $thirtyDaysAgo)
                ->selectRaw('
                    COUNT(*) as total_searches,
                    COUNT(DISTINCT keyword) as unique_keywords,
                    AVG(result_count) as average_result_count,
                    COUNT(CASE WHEN has_results = true THEN 1 END) as successful_searches
                ')
                ->first();

            $totalSearches = (int) $stats->total_searches;
            $successfulSearches = (int) $stats->successful_searches;

            return [
                'total_searches' => $totalSearches,
                'unique_keywords' => (int) $stats->unique_keywords,
                'average_result_count' => round((float) $stats->average_result_count, 2),
                'success_rate' => $totalSearches > 0 ? round(($successfulSearches / $totalSearches) * 100, 2) : 0,
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching search stats: ' . $e->getMessage());
            return [
                'total_searches' => 0,
                'unique_keywords' => 0,
                'average_result_count' => 0,
                'success_rate' => 0,
            ];
        }
    }

    /**
     * Search in specific category.
     */
    public function searchInCategory(string $categoryId, ?string $query = null): Collection
    {
        $productQuery = Product::with(['category', 'brand', 'images'])
            ->where('is_active', true)
            ->where('category_id', $categoryId);

        if ($query) {
            $productQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            });
        }

        return $productQuery->orderBy('created_at', 'desc')->get();
    }

    /**
     * Search in specific brand.
     */
    public function searchInBrand(string $brandId, ?string $query = null): Collection
    {
        $productQuery = Product::with(['category', 'brand', 'images'])
            ->where('is_active', true)
            ->where('brand_id', $brandId);

        if ($query) {
            $productQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            });
        }

        return $productQuery->orderBy('created_at', 'desc')->get();
    }

    /**
     * Search by price range.
     */
    public function searchByPriceRange(float $minPrice, float $maxPrice, ?string $query = null): Collection
    {
        $productQuery = Product::with(['category', 'brand', 'images'])
            ->where('is_active', true)
            ->whereBetween('price', [$minPrice, $maxPrice]);

        if ($query) {
            $productQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            });
        }

        return $productQuery->orderBy('price', 'asc')->get();
    }
}
