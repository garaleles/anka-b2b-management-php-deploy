<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateFavoriteRequest;
use App\Http\Requests\UpdateFavoriteRequest;
use App\Models\Favorite;
use App\Services\FavoriteService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteController extends Controller
{
    protected FavoriteService $favoriteService;

    public function __construct(FavoriteService $favoriteService)
    {
        $this->favoriteService = $favoriteService;
    }

    /**
     * Display a listing of favorites
     */
    public function index(Request $request)
    {
        try {
            $filters = [
                'user_id' => $request->get('user_id'),
                'category_id' => $request->get('category_id'),
                'brand_id' => $request->get('brand_id'),
                'search' => $request->get('search')
            ];

            $sortOptions = [
                'field' => $request->get('sort_field', 'created_at'),
                'direction' => $request->get('sort_direction', 'desc')
            ];

            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);

            $currentUser = Auth::user();
            
            // Normal kullanıcı sadece kendi favorilerini görebilir
            if (!$currentUser->isAdmin()) {
                $filters['user_id'] = $currentUser->id;
            }

            $result = $this->favoriteService->findAll($filters, $sortOptions, $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Favorites/Index', [
                'favorites' => $result,
                'filters' => $filters,
                'sortOptions' => $sortOptions
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get authenticated user's favorites (paginated)
     */
    public function getMyFavorites(Request $request)
    {
        try {
            $currentUser = Auth::user();
            $perPage = (int) $request->get('limit', 12);

            $favorites = \App\Models\Favorite::where('user_id', $currentUser->id)
                ->with(['product', 'product.category', 'product.brand', 'product.images'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $favorites,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get only product IDs of authenticated user's favorites
     */
    public function getMyFavoriteIds(Request $request)
    {
        try {
            $ids = \App\Models\Favorite::where('user_id', Auth::id())
                ->pluck('product_id');

            return response()->json([
                'success' => true,
                'data' => ['ids' => $ids],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a user's favorites (paginated). Admins can query any user.
     */
    public function getUserFavorites(string $userId, Request $request)
    {
        try {
            $currentUser = Auth::user();
            if (!$currentUser->isAdmin() && $currentUser->id !== $userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $perPage = (int) $request->get('limit', 12);
            $favorites = \App\Models\Favorite::where('user_id', $userId)
                ->with(['product', 'product.category', 'product.brand', 'product.images'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $favorites,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Backward-compatible alias for stats endpoint used in routes
     */
    public function getFavoriteStats(Request $request)
    {
        return $this->getStats($request);
    }

    /**
     * Backward-compatible alias for check endpoint used in routes
     */
    public function checkIsFavorite(string $productId, Request $request)
    {
        return $this->checkFavorite($productId, $request);
    }

    /**
     * Backward-compatible alias for category endpoint used in routes
     */
    public function getFavoritesByCategory(string $categoryId, Request $request)
    {
        return $this->getByCategory($categoryId, $request);
    }

    /**
     * Backward-compatible alias for brand endpoint used in routes
     */
    public function getFavoritesByBrand(string $brandId, Request $request)
    {
        return $this->getByBrand($brandId, $request);
    }

    /**
     * Remove favorite by product for authenticated user
     */
    public function removeByProduct(string $productId, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $this->favoriteService->removeByUserAndProduct($currentUser->id, $productId);

            return response()->json([
                'success' => true,
                'message' => 'Favori başarıyla silindi',
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clear all favorites of authenticated user
     */
    public function clearMyFavorites(Request $request)
    {
        try {
            $count = $this->favoriteService->clearUserFavorites(Auth::id());
            return response()->json([
                'success' => true,
                'data' => ['deleted' => $count],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin: clear all favorites of a given user
     */
    public function clearUserFavorites(string $userId, Request $request)
    {
        try {
            $currentUser = Auth::user();
            if (!$currentUser->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $count = $this->favoriteService->clearUserFavorites($userId);
            return response()->json([
                'success' => true,
                'data' => ['deleted' => $count],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for creating a new favorite
     */
    public function create(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Bu endpoint sadece web için kullanılabilir'
            ], 400);
        }

        return Inertia::render('Favorites/Create');
    }

    /**
     * Store a newly created favorite
     */
    public function store(CreateFavoriteRequest $request)
    {
        try {
            $data = $request->validated();
            $currentUser = Auth::user();
            
            // Normal kullanıcı kendi favori ekleme işleminde userId değiştiremez
            if (!$currentUser->isAdmin()) {
                $data['user_id'] = $currentUser->id;
            }

            $favorite = $this->favoriteService->create($data);
            $favorite->load(['user', 'product', 'product.category', 'product.brand', 'product.images']);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Favori başarıyla eklendi',
                    'data' => $favorite
                ], 201);
            }

            return redirect()->route('favorites.show', $favorite->id)
                ->with('success', 'Favori başarıyla eklendi');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 
                   ($e instanceof \InvalidArgumentException ? 409 : 500));
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified favorite
     */
    public function show(string $id, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $favorite = $this->favoriteService->findOne($id);

            // Erişim kontrolü: Admin değilse sadece kendi kaydını görebilir
            if ($favorite && !$currentUser->isAdmin() && $favorite->user_id !== $currentUser->id) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz yok'
                    ], 403);
                }
                return redirect()->route('favorites.index')->withErrors(['error' => 'Bu işlem için yetkiniz yok']);
            }

            if (!$favorite) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Favori bulunamadı: {$id}"
                    ], 404);
                }
                return redirect()->route('favorites.index')->withErrors(['error' => 'Favori bulunamadı']);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $favorite
                ]);
            }

            return Inertia::render('Favorites/Show', [
                'favorite' => $favorite
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified favorite
     */
    public function edit(string $id, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $favorite = $this->favoriteService->findOne($id);

            // Erişim kontrolü: Admin değilse sadece kendi kaydını düzenleyebilir
            if ($favorite && !$currentUser->isAdmin() && $favorite->user_id !== $currentUser->id) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz yok'
                    ], 403);
                }
                return redirect()->route('favorites.index')->withErrors(['error' => 'Bu işlem için yetkiniz yok']);
            }

            if (!$favorite) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Favori bulunamadı: {$id}"
                    ], 404);
                }
                return redirect()->route('favorites.index')->withErrors(['error' => 'Favori bulunamadı']);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu endpoint sadece web için kullanılabilir'
                ], 400);
            }

            return Inertia::render('Favorites/Edit', [
                'favorite' => $favorite
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified favorite
     */
    public function update(string $id, UpdateFavoriteRequest $request)
    {
        try {
            $data = $request->validated();
            $currentUser = Auth::user();
            
            // Normal kullanıcı kendi favori güncelleme işleminde userId değiştiremez
            if (!$currentUser->isAdmin()) {
                $data['user_id'] = $currentUser->id;
            }

            $favorite = $this->favoriteService->update($id, $data);

            if (!$favorite) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Favori bulunamadı: {$id}"
                    ], 404);
                }
                return redirect()->back()->withErrors(['error' => 'Favori bulunamadı']);
            }

            $favorite->load(['user', 'product', 'product.category', 'product.brand', 'product.images']);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Favori başarıyla güncellendi',
                    'data' => $favorite
                ]);
            }

            return redirect()->route('favorites.show', $favorite->id)
                ->with('success', 'Favori başarıyla güncellendi');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 
                   ($e instanceof \InvalidArgumentException ? 409 : 500));
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified favorite
     */
    public function destroy(string $id, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $deleted = $this->favoriteService->remove($id);

            if (!$deleted) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Favori bulunamadı: {$id}"
                    ], 404);
                }
                return redirect()->back()->withErrors(['error' => 'Favori bulunamadı']);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Favori başarıyla silindi'
                ]);
            }

            return redirect()->route('favorites.index')
                ->with('success', 'Favori başarıyla silindi');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Toggle favorite status for a product
     */
    public function toggleFavorite(string $productId, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $result = $this->favoriteService->toggleFavorite($currentUser->id, $productId);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            $message = $result['action'] === 'added' ? 'Ürün favorilere eklendi' : 'Ürün favorilerden çıkarıldı';
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get favorites by category
     */
    public function getByCategory(string $categoryId, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $userId = $currentUser->isAdmin() ? $request->get('user_id') : $currentUser->id;
            
            $result = $this->favoriteService->findByCategory($userId, $categoryId);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Favorites/ByCategory', [
                'favorites' => $result,
                'categoryId' => $categoryId
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get favorites by brand
     */
    public function getByBrand(string $brandId, Request $request)
    {
        try {
            $currentUser = Auth::user();
            $userId = $currentUser->isAdmin() ? $request->get('user_id') : $currentUser->id;
            
            $result = $this->favoriteService->findByBrand($userId, $brandId);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Favorites/ByBrand', [
                'favorites' => $result,
                'brandId' => $brandId
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get popular products based on favorites
     */
    public function getPopularProducts(Request $request)
    {
        try {
            $limit = $request->get('limit', 10);
            $result = $this->favoriteService->getPopularProducts($limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Favorites/PopularProducts', [
                'products' => $result
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get favorite statistics
     */
    public function getStats(Request $request)
    {
        try {
            $result = $this->favoriteService->getFavoriteStats();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Favorites/Stats', [
                'stats' => $result
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get user's favorite count
     */
    public function getUserFavoriteCount(Request $request)
    {
        try {
            $userId = $request->get('user_id', Auth::id());
            $count = $this->favoriteService->getUserFavoriteCount($userId);

            return response()->json([
                'success' => true,
                'data' => ['count' => $count]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if product is favorited by user
     */
    public function checkFavorite(string $productId, Request $request)
    {
        try {
            $userId = $request->get('user_id', Auth::id());
            $isFavorite = $this->favoriteService->isFavorite($userId, $productId);

            return response()->json([
                'success' => true,
                'data' => ['is_favorite' => $isFavorite]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
