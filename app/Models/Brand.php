<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'website',
        'country',
        'is_active',
        'order',
        'created_by_id',
        'updated_by_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'logo' => 'json',
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    /**
     * Boot method to generate slug.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($brand) {
            if (!$brand->slug && $brand->name) {
                $brand->slug = $brand->generateSlug($brand->name);
            }
        });
        
        static::updating(function ($brand) {
            if ($brand->isDirty('name')) {
                $brand->slug = $brand->generateSlug($brand->name);
            }
        });
    }

    /**
     * Get the products for the brand.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the user who created the brand.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Get the user who last updated the brand.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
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
     * Get product count attribute.
     */
    public function getProductCountAttribute(): int
    {
        return $this->products()->count();
    }

    /**
     * Get active product count attribute.
     */
    public function getActiveProductCountAttribute(): int
    {
        return $this->products()->active()->count();
    }

    /**
     * Get logo URL attribute.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo && isset($this->logo['url'])) {
            return $this->logo['url'];
        }
        return null;
    }

    /**
     * Scope for active brands.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered brands.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope with products.
     */
    public function scopeWithProducts($query)
    {
        return $query->with(['products' => function ($query) {
            $query->active();
        }]);
    }

    /**
     * Scope by country.
     */
    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }
}
