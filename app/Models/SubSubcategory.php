<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SubSubcategory extends Model
{
    use HasFactory, HasUuids;

    /**
     * The table associated with the model.
     */
    protected $table = 'sub_subcategories';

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
        'subcategory_id',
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
        
        static::creating(function ($subSubcategory) {
            if (!$subSubcategory->slug && $subSubcategory->name) {
                $subSubcategory->slug = $subSubcategory->generateSlug($subSubcategory->name);
            }
        });
        
        static::updating(function ($subSubcategory) {
            if ($subSubcategory->isDirty('name')) {
                $subSubcategory->slug = $subSubcategory->generateSlug($subSubcategory->name);
            }
        });
    }

    /**
     * Get the subcategory that owns the sub-subcategory.
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Get the category through subcategory.
     */
    public function category(): BelongsTo
    {
        return $this->subcategory()->category();
    }

    /**
     * Get the products for the sub-subcategory.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the user who created the sub-subcategory.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Get the user who last updated the sub-subcategory.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    /**
     * Generate unique slug within subcategory.
     */
    private function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;
        
        while (static::where('slug', $slug)
            ->where('subcategory_id', $this->subcategory_id)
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
     * Get full category path.
     */
    public function getFullPathAttribute(): string
    {
        return $this->subcategory->category->name . ' > ' . 
               $this->subcategory->name . ' > ' . 
               $this->name;
    }

    /**
     * Scope for active sub-subcategories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered sub-subcategories.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope by subcategory.
     */
    public function scopeBySubcategory($query, $subcategoryId)
    {
        return $query->where('subcategory_id', $subcategoryId);
    }

    /**
     * Scope by category (through subcategory).
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->whereHas('subcategory', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        });
    }
}
