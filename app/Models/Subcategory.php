<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Subcategory extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'order',
        'category_id',
        'created_by_id',
        'updated_by_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'image' => 'json',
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
        
        static::creating(function ($subcategory) {
            if (!$subcategory->slug && $subcategory->name) {
                $subcategory->slug = $subcategory->generateSlug($subcategory->name);
            }
        });
        
        static::updating(function ($subcategory) {
            if ($subcategory->isDirty('name')) {
                $subcategory->slug = $subcategory->generateSlug($subcategory->name);
            }
        });
    }

    /**
     * Get the category that owns the subcategory.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the sub-subcategories for the subcategory.
     */
    public function subSubcategories(): HasMany
    {
        return $this->hasMany(SubSubcategory::class)->orderBy('order');
    }

    /**
     * Get the products for the subcategory.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the user who created the subcategory.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Get the user who last updated the subcategory.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    /**
     * Generate unique slug within category.
     */
    private function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;
        
        while (static::where('slug', $slug)
            ->where('category_id', $this->category_id)
            ->where('id', '!=', $this->id ?? '')
            ->exists()) {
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
     * Get total products count including sub-subcategories.
     */
    public function getTotalProductCountAttribute(): int
    {
        $count = $this->products()->count();
        
        foreach ($this->subSubcategories as $subSubcategory) {
            $count += $subSubcategory->product_count;
        }
        
        return $count;
    }

    /**
     * Get full category path.
     */
    public function getFullPathAttribute(): string
    {
        return $this->category->name . ' > ' . $this->name;
    }

    /**
     * Scope for active subcategories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered subcategories.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope with sub-subcategories.
     */
    public function scopeWithSubSubcategories($query)
    {
        return $query->with(['subSubcategories' => function ($query) {
            $query->active()->ordered();
        }]);
    }
}
