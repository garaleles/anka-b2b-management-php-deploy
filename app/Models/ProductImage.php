<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    use HasFactory, HasUuids;

    /**
     * The accessors to append to the model's array / JSON form.
     */
    protected $appends = [
        'image_url',
    ];

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'public_id',
        'url',
        'order',
        'is_main',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'is_main' => 'boolean',
        ];
    }

    /**
     * Get the product that owns the image.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the full URL for the image.
     */
    public function getFullUrlAttribute(): string
    {
        // If it's already a full URL, return as is
        if (filter_var($this->url, FILTER_VALIDATE_URL)) {
            return $this->url;
        }
        
        // Otherwise, prepend the app URL
        return url($this->url);
    }

    /**
     * Get the image URL attribute (alias for full_url).
     */
    public function getImageUrlAttribute(): string
    {
        return $this->getFullUrlAttribute();
    }

    /**
     * Check if this is the main image.
     */
    public function isMain(): bool
    {
        return $this->is_main;
    }

    /**
     * Set this image as main and unset others.
     */
    public function setAsMain(): void
    {
        // First, unset all other images as main for this product
        static::where('product_id', $this->product_id)
            ->where('id', '!=', $this->id)
            ->update(['is_main' => false]);
        
        // Then set this image as main
        $this->update(['is_main' => true]);
    }

    /**
     * Scope for main images.
     */
    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }

    /**
     * Scope for non-main images.
     */
    public function scopeNotMain($query)
    {
        return $query->where('is_main', false);
    }

    /**
     * Scope for ordered images.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope for images by product.
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }
}
