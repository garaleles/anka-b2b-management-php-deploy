<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'price',
        'quantity',
        'image',
        'returned_quantity',
        'is_returned',
        'returned_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
            'returned_quantity' => 'integer',
            'is_returned' => 'boolean',
            'returned_at' => 'datetime',
        ];
    }

    /**
     * Get the order that owns the order item.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product that owns the order item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get total price for this item.
     */
    public function getTotalPriceAttribute(): float
    {
        return $this->price * $this->quantity;
    }

    /**
     * Get remaining quantity (not returned).
     */
    public function getRemainingQuantityAttribute(): int
    {
        return $this->quantity - $this->returned_quantity;
    }

    /**
     * Check if item can be returned.
     */
    public function canBeReturned(): bool
    {
        return $this->remaining_quantity > 0;
    }

    /**
     * Check if item is fully returned.
     */
    public function isFullyReturned(): bool
    {
        return $this->returned_quantity >= $this->quantity;
    }

    /**
     * Check if item is partially returned.
     */
    public function isPartiallyReturned(): bool
    {
        return $this->returned_quantity > 0 && $this->returned_quantity < $this->quantity;
    }

    /**
     * Scope for returned items.
     */
    public function scopeReturned($query)
    {
        return $query->where('is_returned', true);
    }

    /**
     * Scope for non-returned items.
     */
    public function scopeNotReturned($query)
    {
        return $query->where('is_returned', false);
    }
}
