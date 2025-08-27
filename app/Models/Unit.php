<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Unit extends Model
{
    use HasFactory, HasUuids;

    // Enum definitions
    const TYPE_ADET = 'adet';
    const TYPE_AGIRLIK = 'ağırlık';
    const TYPE_HACIM = 'hacim';
    const TYPE_UZUNLUK = 'uzunluk';
    const TYPE_ALAN = 'alan';
    const TYPE_PAKET = 'paket';
    const TYPE_KOLI = 'koli';
    const TYPE_DUZINE = 'düzine';
    const TYPE_KUTU = 'kutu';
    const TYPE_SET = 'set';
    const TYPE_DIGER = 'diğer';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'abbreviation',
        'description',
        'type',
        'base_unit_id',
        'conversion_factor',
        'is_active',
        'order',
        'icon',
        'created_by_id',
        'updated_by_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'conversion_factor' => 'decimal:6',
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
        
        static::creating(function ($unit) {
            if (!$unit->slug && $unit->name) {
                $unit->slug = $unit->generateSlug($unit->name);
            }
        });
        
        static::updating(function ($unit) {
            if ($unit->isDirty('name')) {
                $unit->slug = $unit->generateSlug($unit->name);
            }
        });
    }

    /**
     * Get the base unit.
     */
    public function baseUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    /**
     * Get the derived units.
     */
    public function derivedUnits(): HasMany
    {
        return $this->hasMany(Unit::class, 'base_unit_id')->orderBy('order');
    }

    /**
     * Get the products using this unit.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the user who created the unit.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Get the user who last updated the unit.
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
     * Check if this is a base unit.
     */
    public function isBaseUnit(): bool
    {
        return is_null($this->base_unit_id);
    }

    /**
     * Check if this is a derived unit.
     */
    public function isDerivedUnit(): bool
    {
        return !is_null($this->base_unit_id);
    }

    /**
     * Convert value to base unit.
     */
    public function convertToBase(float $value): float
    {
        if ($this->isBaseUnit()) {
            return $value;
        }
        
        return $value * $this->conversion_factor;
    }

    /**
     * Convert value from base unit.
     */
    public function convertFromBase(float $value): float
    {
        if ($this->isBaseUnit()) {
            return $value;
        }
        
        return $value / $this->conversion_factor;
    }

    /**
     * Get display name with abbreviation.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name . ' (' . $this->abbreviation . ')';
    }

    /**
     * Scope for active units.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered units.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope for base units only.
     */
    public function scopeBaseUnits($query)
    {
        return $query->whereNull('base_unit_id');
    }

    /**
     * Scope for derived units only.
     */
    public function scopeDerivedUnits($query)
    {
        return $query->whereNotNull('base_unit_id');
    }

    /**
     * Scope by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
