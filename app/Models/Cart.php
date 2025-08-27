<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Boot method to calculate total price automatically.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($cart) {
            $cart->calculateTotalPrice();
        });
        
        static::updating(function ($cart) {
            if ($cart->isDirty(['quantity', 'unit_price'])) {
                $cart->calculateTotalPrice();
            }
        });
    }

    /**
     * Get the user that owns the cart item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that owns the cart item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate total price based on quantity and unit price.
     */
    public function calculateTotalPrice(): void
    {
        $this->total_price = $this->quantity * $this->unit_price;
    }

    /**
     * Update quantity and recalculate total.
     */
    public function updateQuantity(int $quantity): void
    {
        $this->update([
            'quantity' => $quantity,
        ]);
    }

    /**
     * Increase quantity by given amount.
     */
    public function increaseQuantity(int $amount = 1): void
    {
        $this->updateQuantity($this->quantity + $amount);
    }

    /**
     * Decrease quantity by given amount.
     */
    public function decreaseQuantity(int $amount = 1): void
    {
        $newQuantity = max(1, $this->quantity - $amount);
        $this->updateQuantity($newQuantity);
    }

    /**
     * Get total price with tax.
     */
    public function getTotalPriceWithTaxAttribute(): float
    {
        $taxRate = $this->product->tax_rate ?? 0;
        return $this->total_price * (1 + ($taxRate / 100));
    }

    /**
     * Get tax amount.
     */
    public function getTaxAmountAttribute(): float
    {
        $taxRate = $this->product->tax_rate ?? 0;
        return $this->total_price * ($taxRate / 100);
    }

    /**
     * Check if product is still available in requested quantity.
     */
    public function isAvailable(): bool
    {
        return $this->product && 
               $this->product->is_active && 
               $this->product->stock >= $this->quantity;
    }

    /**
     * Get maximum available quantity for this product.
     */
    public function getMaxAvailableQuantity(): int
    {
        return $this->product ? $this->product->stock : 0;
    }

    /**
     * Scope for user's cart items.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope with product information.
     */
    public function scopeWithProduct($query)
    {
        return $query->with(['product' => function ($query) {
            $query->select('id', 'name', 'price', 'stock', 'is_active', 'tax_rate')
                  ->with(['images' => function ($query) {
                      $query->where('is_main', true)->first();
                  }]);
        }]);
    }

    /**
     * Scope for available items (product is active and in stock).
     */
    public function scopeAvailable($query)
    {
        return $query->whereHas('product', function ($query) {
            $query->where('is_active', true)
                  ->whereRaw('stock >= cart.quantity');
        });
    }

    /**
     * Scope for unavailable items.
     */
    public function scopeUnavailable($query)
    {
        return $query->whereHas('product', function ($query) {
            $query->where('is_active', false)
                  ->orWhereRaw('stock < cart.quantity');
        });
    }

    /**
     * Get cart summary for user.
     */
    public static function getSummaryForUser(string $userId): array
    {
        $cartItems = static::forUser($userId)->withProduct()->get();
        
        $subtotal = $cartItems->sum('total_price');
        $taxAmount = $cartItems->sum('tax_amount');
        $totalItems = $cartItems->sum('quantity');
        $totalWithTax = $cartItems->sum('total_price_with_tax');
        
        return [
            'items' => $cartItems,
            'total_items' => $totalItems,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_with_tax' => $totalWithTax,
            'available_items' => $cartItems->filter->isAvailable(),
            'unavailable_items' => $cartItems->reject->isAvailable(),
        ];
    }

    /**
     * Clear user's cart.
     */
    public static function clearForUser(string $userId): void
    {
        static::where('user_id', $userId)->delete();
    }

    /**
     * Add or update item in cart.
     */
    public static function addOrUpdateItem(string $userId, string $productId, int $quantity, float $unitPrice): self
    {
        $cartItem = static::where('user_id', $userId)
                          ->where('product_id', $productId)
                          ->first();
        
        if ($cartItem) {
            $cartItem->updateQuantity($cartItem->quantity + $quantity);
            return $cartItem;
        }
        
        return static::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }
}
