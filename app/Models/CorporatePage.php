<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorporatePage extends Model
{
    use HasFactory, HasUuids;

    // Enum definitions
    const TYPE_PRIVACY_POLICY = 'gizlilik-politikasi';
    const TYPE_TERMS_OF_SERVICE = 'kullanim-sartlari';
    const TYPE_COOKIE_POLICY = 'cerez-politikasi';
    const TYPE_KVKK = 'kvkk';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'title',
        'content',
        'is_active',
        'meta_title',
        'meta_description',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user who created the page.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the page.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get all available page types.
     */
    public static function getPageTypes(): array
    {
        return [
            self::TYPE_PRIVACY_POLICY => 'Gizlilik Politikası',
            self::TYPE_TERMS_OF_SERVICE => 'Kullanım Şartları',
            self::TYPE_COOKIE_POLICY => 'Çerez Politikası',
            self::TYPE_KVKK => 'KVKK',
        ];
    }

    /**
     * Get page type label.
     */
    public function getTypeLabel(): string
    {
        $types = self::getPageTypes();
        return $types[$this->type] ?? $this->type;
    }

    /**
     * Get page by type.
     */
    public static function getByType(string $type): ?self
    {
        return static::where('type', $type)->first();
    }

    /**
     * Get or create page by type.
     */
    public static function getOrCreateByType(string $type): self
    {
        $page = static::getByType($type);
        
        if (!$page) {
            $types = self::getPageTypes();
            $page = static::create([
                'type' => $type,
                'title' => $types[$type] ?? ucfirst($type),
                'content' => '',
                'is_active' => true,
            ]);
        }
        
        return $page;
    }

    /**
     * Get meta title with fallback.
     */
    public function getMetaTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    /**
     * Get meta description with fallback.
     */
    public function getMetaDescriptionAttribute($value): ?string
    {
        if ($value) {
            return $value;
        }
        
        // Generate from content if not set
        $plainContent = strip_tags($this->content);
        return strlen($plainContent) > 160 
            ? substr($plainContent, 0, 157) . '...'
            : $plainContent;
    }

    /**
     * Get content excerpt.
     */
    public function getExcerptAttribute(): string
    {
        $plainContent = strip_tags($this->content);
        return strlen($plainContent) > 200 
            ? substr($plainContent, 0, 197) . '...'
            : $plainContent;
    }

    /**
     * Scope for active pages.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for privacy policy.
     */
    public function scopePrivacyPolicy($query)
    {
        return $query->where('type', self::TYPE_PRIVACY_POLICY);
    }

    /**
     * Scope for terms of service.
     */
    public function scopeTermsOfService($query)
    {
        return $query->where('type', self::TYPE_TERMS_OF_SERVICE);
    }

    /**
     * Scope for cookie policy.
     */
    public function scopeCookiePolicy($query)
    {
        return $query->where('type', self::TYPE_COOKIE_POLICY);
    }

    /**
     * Scope for KVKK.
     */
    public function scopeKvkk($query)
    {
        return $query->where('type', self::TYPE_KVKK);
    }
}
