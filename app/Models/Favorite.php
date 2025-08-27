<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorite extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    /**
     * Get the user that owns the favorite.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that is favorited.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Add product to user's favorites.
     */
    public static function addToFavorites(string $userId, string $productId): self
    {
        return static::firstOrCreate([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    }

    /**
     * Remove product from user's favorites.
     */
    public static function removeFromFavorites(string $userId, string $productId): bool
    {
        return static::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->delete() > 0;
    }

    /**
     * Toggle favorite status for user and product.
     */
    public static function toggleFavorite(string $userId, string $productId): array
    {
        $favorite = static::where('user_id', $userId)
                          ->where('product_id', $productId)
                          ->first();
        
        if ($favorite) {
            $favorite->delete();
            return [
                'action' => 'removed',
                'is_favorite' => false,
                'message' => 'Product removed from favorites',
            ];
        } else {
            static::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
            return [
                'action' => 'added',
                'is_favorite' => true,
                'message' => 'Product added to favorites',
            ];
        }
    }

    /**
     * Check if product is in user's favorites.
     */
    public static function isFavorite(string $userId, string $productId): bool
    {
        return static::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->exists();
    }

    /**
     * Get user's favorite products with details.
     */
    public static function getUserFavorites(string $userId)
    {
        return static::where('user_id', $userId)
                    ->with(['product' => function ($query) {
                        $query->select('id', 'name', 'price', 'stock', 'is_active', 'slug')
                              ->with(['images' => function ($query) {
                                  $query->where('is_main', true)->first();
                              }, 'brand:id,name']);
                    }])
                    ->orderBy('created_at', 'desc')
                    ->get();
    }

    /**
     * Get user's favorite count.
     */
    public static function getUserFavoriteCount(string $userId): int
    {
        return static::where('user_id', $userId)->count();
    }

    /**
     * Get product's favorite count.
     */
    public static function getProductFavoriteCount(string $productId): int
    {
        return static::where('product_id', $productId)->count();
    }

    /**
     * Get most favorited products.
     */
    public static function getMostFavorited(int $limit = 10)
    {
        return static::selectRaw('product_id, COUNT(*) as favorite_count')
                    ->with(['product' => function ($query) {
                        $query->select('id', 'name', 'price', 'slug')
                              ->with(['images' => function ($query) {
                                  $query->where('is_main', true)->first();
                              }]);
                    }])
                    ->groupBy('product_id')
                    ->orderBy('favorite_count', 'desc')
                    ->limit($limit)
                    ->get();
    }

    /**
     * Clear all favorites for user.
     */
    public static function clearUserFavorites(string $userId): int
    {
        return static::where('user_id', $userId)->delete();
    }

    /**
     * Get favorite products with availability check.
     */
    public static function getUserFavoritesWithAvailability(string $userId)
    {
        return static::where('user_id', $userId)
                    ->with(['product' => function ($query) {
                        $query->select('id', 'name', 'price', 'stock', 'is_active', 'slug')
                              ->with(['images' => function ($query) {
                                  $query->where('is_main', true)->first();
                              }]);
                    }])
                    ->get()
                    ->map(function ($favorite) {
                        $favorite->is_available = $favorite->product && 
                                                 $favorite->product->is_active && 
                                                 $favorite->product->stock > 0;
                        return $favorite;
                    });
    }

    /**
     * Scope for user's favorites.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for product's favorites.
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope with product details.
     */
    public function scopeWithProduct($query)
    {
        return $query->with(['product' => function ($query) {
            $query->select('id', 'name', 'price', 'stock', 'is_active', 'slug')
                  ->with(['images' => function ($query) {
                      $query->where('is_main', true);
                  }, 'brand:id,name']);
        }]);
    }

    /**
     * Scope for available products only.
     */
    public function scopeAvailableProducts($query)
    {
        return $query->whereHas('product', function ($query) {
            $query->where('is_active', true)
                  ->where('stock', '>', 0);
        });
    }

    /**
     * Scope for recent favorites.
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
