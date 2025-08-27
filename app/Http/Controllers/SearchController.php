<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class SearchController extends Controller
{
    public function __construct(
        private SearchService $searchService
    ) {}

    /**
     * Global search.
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $filters = [
                'query' => $request->get('q'),
                'category_id' => $request->get('categoryId'),
                'brand_id' => $request->get('brandId'),
                'min_price' => $request->get('minPrice') ? (float) $request->get('minPrice') : null,
                'max_price' => $request->get('maxPrice') ? (float) $request->get('maxPrice') : null,
                'sort_by' => $request->get('sortBy', 'relevance'),
                'sort_order' => $request->get('sortOrder', 'desc'),
                'limit' => $request->get('limit', 20),
            ];

            $result = $this->searchService->globalSearch($filters);

            // Log search asynchronously
            if ($filters['query'] && trim($filters['query'])) {
                $ipAddress = $request->ip();
                $userAgent = $request->header('User-Agent');
                $totalResults = $result['total_products'] + $result['total_categories'] + $result['total_brands'];

                try {
                    $this->searchService->logSearch(
                        trim($filters['query']), 
                        $totalResults, 
                        $ipAddress, 
                        $userAgent
                    );
                } catch (Exception $e) {
                    Log::error('Failed to log search: ' . $e->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Customer search page.
     */
    public function customerSearch(Request $request)
    {
        try {
            $filters = [
                'query' => $request->get('q'),
                'category_id' => $request->get('categoryId'),
                'category_type' => $request->get('categoryType', 'category'),
                'brand_id' => $request->get('brandId'),
                'min_price' => $request->get('minPrice') ? (float) $request->get('minPrice') : null,
                'max_price' => $request->get('maxPrice') ? (float) $request->get('maxPrice') : null,
                'sort_by' => $request->get('sortBy', 'relevance'),
                'sort_order' => $request->get('sortOrder', 'desc'),
                'limit' => $request->get('limit', 20),
            ];

            if ($request->expectsJson()) {
                $result = $this->searchService->globalSearch($filters);

                // Log search asynchronously
                if ($filters['query'] && trim($filters['query'])) {
                    $ipAddress = $request->ip();
                    $userAgent = $request->header('User-Agent');
                    $totalResults = $result['total_products'] + $result['total_categories'] + $result['total_brands'];

                    try {
                        $this->searchService->logSearch(
                            trim($filters['query']), 
                            $totalResults, 
                            $ipAddress, 
                            $userAgent
                        );
                    } catch (Exception $e) {
                        Log::error('Failed to log search: ' . $e->getMessage());
                    }
                }

                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            // For web requests, return the search page with data
            $allCategories = \App\Models\Category::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get();

            $allBrands = \App\Models\Brand::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get();

            // Get search results if there's a query
            $searchResults = null;
            if ($filters['query'] && trim($filters['query'])) {
                $searchResults = $this->searchService->globalSearch($filters);
                
                // Log search asynchronously
                $ipAddress = $request->ip();
                $userAgent = $request->header('User-Agent');
                $totalResults = $searchResults['total_products'] + $searchResults['total_categories'] + $searchResults['total_brands'];

                try {
                    $this->searchService->logSearch(
                        trim($filters['query']), 
                        $totalResults, 
                        $ipAddress, 
                        $userAgent
                    );
                } catch (Exception $e) {
                    Log::error('Failed to log search: ' . $e->getMessage());
                }
            }

            // Get popular and trending searches
            $popularSearches = $this->searchService->getPopularSearches(10);
            $trendingSearches = $this->searchService->getTrendingSearches(5);

            return \Inertia\Inertia::render('Customer/Search', [
                'filters' => $filters,
                'allCategories' => $allCategories,
                'allBrands' => $allBrands,
                'searchResults' => $searchResults,
                'popularSearches' => $popularSearches,
                'trendingSearches' => $trendingSearches,
            ]);

        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            abort(500, $e->getMessage());
        }
    }

    /**
     * Get search suggestions.
     */
    public function suggestions(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q');
            $limit = (int) $request->get('limit', 8);

            if (!$query) {
                return response()->json([
                    'success' => true,
                    'data' => []
                ]);
            }

            $suggestions = $this->searchService->getSuggestions($query, $limit);

            return response()->json([
                'success' => true,
                'data' => $suggestions
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get popular searches.
     */
    public function popular(Request $request): JsonResponse
    {
        try {
            $limit = (int) $request->get('limit', 10);
            $popularSearches = $this->searchService->getPopularSearches($limit);

            return response()->json([
                'success' => true,
                'data' => $popularSearches
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get trending searches.
     */
    public function trending(Request $request): JsonResponse
    {
        try {
            $limit = (int) $request->get('limit', 5);
            $trendingSearches = $this->searchService->getTrendingSearches($limit);

            return response()->json([
                'success' => true,
                'data' => $trendingSearches
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get search statistics (Admin only).
     */
    public function stats(): JsonResponse
    {
        try {
            $stats = $this->searchService->getSearchStats();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search in specific category.
     */
    public function searchInCategory(Request $request): JsonResponse
    {
        try {
            $categoryId = $request->get('categoryId');
            $query = $request->get('q');

            if (!$categoryId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori ID gereklidir'
                ], 400);
            }

            $products = $this->searchService->searchInCategory($categoryId, $query);

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search in specific brand.
     */
    public function searchInBrand(Request $request): JsonResponse
    {
        try {
            $brandId = $request->get('brandId');
            $query = $request->get('q');

            if (!$brandId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Marka ID gereklidir'
                ], 400);
            }

            $products = $this->searchService->searchInBrand($brandId, $query);

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search by price range.
     */
    public function searchByPriceRange(Request $request): JsonResponse
    {
        try {
            $minPrice = $request->get('minPrice');
            $maxPrice = $request->get('maxPrice');
            $query = $request->get('q');

            if ($minPrice === null || $maxPrice === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Minimum ve maksimum fiyat gereklidir'
                ], 400);
            }

            $products = $this->searchService->searchByPriceRange(
                (float) $minPrice, 
                (float) $maxPrice, 
                $query
            );

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
