<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_code',
        'barcode',
        'name',
        'slug',
        'material_id',
        'ratings',
        'num_of_reviews',
        'features',
        'category_id',
        'subcategory_id',
        'sub_subcategory_id',
        'brand_id',
        'color',
        'unit_id',
        'volume',
        'packaging',
        'items_per_package',
        'price',
        'tax_rate',
        'discount_01',
        'discount_02',
        'main_image',
        'description',
        'stock',
        'sold_quantity',
        'is_active',
        'is_featured',
        'is_spot_product',
        'low_stock_threshold',
        'tags',
        'created_by_id',
        'updated_by_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'color' => 'json',
            'ratings' => 'decimal:2',
            'num_of_reviews' => 'integer',
            'volume' => 'decimal:2',
            'items_per_package' => 'integer',
            'price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'discount_01' => 'decimal:2',
            'discount_02' => 'decimal:2',
            'main_image' => 'integer',
            'stock' => 'integer',
            'sold_quantity' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_spot_product' => 'boolean',
            'low_stock_threshold' => 'integer',
            'tags' => 'array',
        ];
    }

    /**
     * Boot method to generate slug.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (!$product->slug && $product->name) {
                $product->slug = $product->generateSlug($product->name);
            }
        });
        
        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = $product->generateSlug($product->name);
            }
        });
    }

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the subcategory that owns the product.
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Get the sub-subcategory that owns the product.
     */
    public function subSubcategory(): BelongsTo
    {
        return $this->belongsTo(SubSubcategory::class);
    }

    /**
     * Get the brand that owns the product.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the unit that owns the product.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Get the user who created the product.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Get the user who last updated the product.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    /**
     * Get the product images.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    /**
     * Get the order items for this product.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the favorites for this product.
     */
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Generate unique slug.
     */
    private function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;
        
        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? '')->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * Get price with tax.
     */
    public function getPriceWithTaxAttribute(): float
    {
        return $this->price * (1 + ($this->tax_rate / 100));
    }

    /**
     * Check if product is in stock.
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Check if product is low stock.
     */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }

    /**
     * Get main product image.
     */
    public function getMainImageAttribute(): ?string
    {
        $mainImage = $this->images->where('is_main', true)->first() 
            ?? $this->images->first();
        
        return $mainImage ? $mainImage->image_url : null;
    }

    /**
     * Get main product image object.
     */
    public function getMainImageObjectAttribute(): ?ProductImage
    {
        return $this->images->where('is_main', true)->first() 
            ?? $this->images->first();
    }

    /**
     * Scope for active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured products.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for in stock products.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope for low stock products.
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock <= low_stock_threshold');
    }

    /**
     * Scope for products by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope for products by brand.
     */
    public function scopeByBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    /**
     * Calculate discount amount for first discount.
     */
    public function getDiscount01AmountAttribute()
    {
        if (!$this->discount_01 || $this->discount_01 <= 0) {
            return 0;
        }
        return ($this->price * $this->discount_01) / 100;
    }

    /**
     * Calculate discount amount for second discount.
     */
    public function getDiscount02AmountAttribute()
    {
        if (!$this->discount_02 || $this->discount_02 <= 0) {
            return 0;
        }
        $priceAfterDiscount01 = $this->price - $this->getDiscount01AmountAttribute();
        return ($priceAfterDiscount01 * $this->discount_02) / 100;
    }

    /**
     * Calculate customer discount amount.
     */
    public function getCustomerDiscountAmount($customerDiscountRate = 0)
    {
        if (!$customerDiscountRate || $customerDiscountRate <= 0) {
            return 0;
        }
        $priceAfterDiscounts = $this->price - $this->getDiscount01AmountAttribute() - $this->getDiscount02AmountAttribute();
        return ($priceAfterDiscounts * $customerDiscountRate) / 100;
    }

    /**
     * Calculate final net price for customer.
     */
    public function getNetPrice($customerDiscountRate = 0)
    {
        $basePrice = $this->price;
        $discount01Amount = $this->getDiscount01AmountAttribute();
        $discount02Amount = $this->getDiscount02AmountAttribute();
        $customerDiscountAmount = $this->getCustomerDiscountAmount($customerDiscountRate);
        
        return $basePrice - $discount01Amount - $discount02Amount - $customerDiscountAmount;
    }

    /**
     * Get price breakdown for display.
     */
    public function getPriceBreakdown($customerDiscountRate = 0)
    {
        // Eğer spot ürünse, tüm iskontolar 0 olur
        if ($this->is_spot_product) {
            return [
                'list_price' => $this->price,
                'discount_01_rate' => 0,
                'discount_01_amount' => 0,
                'discount_02_rate' => 0,
                'discount_02_amount' => 0,
                'customer_discount_rate' => 0,
                'customer_discount_amount' => 0,
                'net_price' => $this->price // Net fiyat = liste fiyatı
            ];
        }

        // Normal ürünler için mevcut hesaplama
        return [
            'list_price' => $this->price,
            'discount_01_rate' => $this->discount_01 ?? 0,
            'discount_01_amount' => $this->getDiscount01AmountAttribute(),
            'discount_02_rate' => $this->discount_02 ?? 0,
            'discount_02_amount' => $this->getDiscount02AmountAttribute(),
            'customer_discount_rate' => $customerDiscountRate,
            'customer_discount_amount' => $this->getCustomerDiscountAmount($customerDiscountRate),
            'net_price' => $this->getNetPrice($customerDiscountRate)
        ];
    }

    /**
     * Scope for spot products.
     */
    public function scopeSpotProducts($query)
    {
        return $query->where('is_spot_product', true)->where('is_active', true);
    }

    /**
     * Get active spot products.
     */
    public static function getActiveSpotProducts()
    {
        return static::spotProducts()->get();
    }

    /**
     * Check if product is a spot product.
     */
    public function isSpotProduct(): bool
    {
        return $this->is_spot_product;
    }
}
