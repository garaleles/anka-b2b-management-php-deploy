<?php

namespace App\Services;

use App\Models\Favorite;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FavoriteService
{
    /**
     * Favori oluştur
     */
    public function create(array $data): Favorite
    {
        // Kullanıcı kontrolü
        $user = User::find($data['user_id']);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['user_id']}");
        }

        // Ürün kontrolü
        $product = Product::find($data['product_id']);
        if (!$product) {
            throw new ModelNotFoundException("Ürün bulunamadı: {$data['product_id']}");
        }

        // Zaten favorilerde mi kontrolü
        $existingFavorite = Favorite::where('user_id', $data['user_id'])
            ->where('product_id', $data['product_id'])
            ->first();

        if ($existingFavorite) {
            throw new InvalidArgumentException('Bu ürün zaten favorilerinizde');
        }

        return Favorite::create($data);
    }

    /**
     * Tüm favorileri getir
     */
    public function findAll(): Collection
    {
        return Favorite::with(['user', 'product', 'product.category', 'product.brand', 'product.images'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Kullanıcının favorilerini getir
     */
    public function findByUser(string $userId): Collection
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$userId}");
        }

        return Favorite::where('user_id', $userId)
            ->with(['product', 'product.category', 'product.brand', 'product.images'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Belirli favoriyi getir
     */
    public function findOne(string $id): ?Favorite
    {
        return Favorite::with(['user', 'product', 'product.category', 'product.brand', 'product.images'])
            ->find($id);
    }

    /**
     * Kullanıcı ve ürüne göre favori getir
     */
    public function findByUserAndProduct(string $userId, string $productId): ?Favorite
    {
        return Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->with(['user', 'product'])
            ->first();
    }

    /**
     * Favoriyi güncelle
     */
    public function update(string $id, array $data): ?Favorite
    {
        $favorite = $this->findOne($id);
        
        if (!$favorite) {
            return null;
        }

        // Kullanıcı değiştiriliyorsa kontrol et
        if (isset($data['user_id'])) {
            $user = User::find($data['user_id']);
            if (!$user) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['user_id']}");
            }
        }

        // Ürün değiştiriliyorsa kontrol et
        if (isset($data['product_id'])) {
            $product = Product::find($data['product_id']);
            if (!$product) {
                throw new ModelNotFoundException("Ürün bulunamadı: {$data['product_id']}");
            }

            // Yeni kombinasyon zaten var mı kontrol et
            $existingFavorite = Favorite::where('user_id', $data['user_id'] ?? $favorite->user_id)
                ->where('product_id', $data['product_id'])
                ->where('id', '!=', $id)
                ->first();

            if ($existingFavorite) {
                throw new InvalidArgumentException('Bu ürün zaten favorilerinizde');
            }
        }

        $favorite->update($data);
        return $favorite->fresh();
    }

    /**
     * Favoriyi sil
     */
    public function remove(string $id): bool
    {
        $favorite = $this->findOne($id);
        
        if (!$favorite) {
            return false;
        }

        return $favorite->delete();
    }

    /**
     * Kullanıcı ve ürüne göre favoriyi sil
     */
    public function removeByUserAndProduct(string $userId, string $productId): bool
    {
        $favorite = $this->findByUserAndProduct($userId, $productId);

        if (!$favorite) {
            throw new ModelNotFoundException('Bu ürün favorilerinizde bulunamadı');
        }

        return $favorite->delete();
    }

    /**
     * Favori durumunu değiştir (ekle/çıkar)
     */
    public function toggleFavorite(string $userId, string $productId): array
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$userId}");
        }

        // Ürün kontrolü
        $product = Product::find($productId);
        if (!$product) {
            throw new ModelNotFoundException("Ürün bulunamadı: {$productId}");
        }

        // Mevcut favori var mı kontrol et
        $existingFavorite = $this->findByUserAndProduct($userId, $productId);

        if ($existingFavorite) {
            // Varsa sil
            $existingFavorite->delete();
            return ['action' => 'removed'];
        } else {
            // Yoksa ekle
            $favorite = Favorite::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
            
            return [
                'action' => 'added', 
                'favorite' => $favorite->load(['user', 'product', 'product.category', 'product.brand', 'product.images'])
            ];
        }
    }

    /**
     * Ürünün favori durumunu kontrol et
     */
    public function isFavorite(string $userId, string $productId): bool
    {
        return Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Kullanıcının favori sayısını getir
     */
    public function getUserFavoriteCount(string $userId): int
    {
        return Favorite::where('user_id', $userId)->count();
    }

    /**
     * Popüler ürünleri getir
     */
    public function getPopularProducts(int $limit = 10): array
    {
        $result = DB::table('favorites')
            ->select('product_id', DB::raw('COUNT(*) as favorite_count'))
            ->join('products', 'favorites.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->groupBy('product_id')
            ->orderBy('favorite_count', 'desc')
            ->limit($limit)
            ->get();

        $products = [];
        foreach ($result as $item) {
            $product = Product::with(['category', 'brand', 'images'])
                ->find($item->product_id);
            
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'favoriteCount' => $item->favorite_count
                ];
            }
        }

        return $products;
    }

    /**
     * Favori istatistikleri
     */
    public function getFavoriteStats(): array
    {
        $totalFavorites = Favorite::count();
        $uniqueUsers = Favorite::distinct('user_id')->count('user_id');
        $uniqueProducts = Favorite::distinct('product_id')->count('product_id');
        $averageFavoritesPerUser = $uniqueUsers > 0 ? round($totalFavorites / $uniqueUsers, 2) : 0;

        return [
            'totalFavorites' => $totalFavorites,
            'uniqueUsers' => $uniqueUsers,
            'uniqueProducts' => $uniqueProducts,
            'averageFavoritesPerUser' => $averageFavoritesPerUser
        ];
    }

    /**
     * Kullanıcının tüm favorilerini temizle
     */
    public function clearUserFavorites(string $userId): int
    {
        // Kullanıcı kontrolü
        $user = User::find($userId);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$userId}");
        }

        return Favorite::where('user_id', $userId)->delete();
    }

    /**
     * Kategoriye göre favorileri getir
     */
    public function getFavoritesByCategory(string $userId, string $categoryId): Collection
    {
        return Favorite::where('user_id', $userId)
            ->whereHas('product', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->with(['product', 'product.category', 'product.brand', 'product.images'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Markaya göre favorileri getir
     */
    public function getFavoritesByBrand(string $userId, string $brandId): Collection
    {
        return Favorite::where('user_id', $userId)
            ->whereHas('product', function ($query) use ($brandId) {
                $query->where('brand_id', $brandId);
            })
            ->with(['product', 'product.category', 'product.brand', 'product.images'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
