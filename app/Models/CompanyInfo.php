<?php

namespace App\Models;

use App\Services\EncryptionService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
    use HasFactory, HasUuids;

    /**
     * The table associated with the model.
     */
    protected $table = 'company_info';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'tax_office',
        'tax_number',
        'google_maps_api_key',
        'location_lat',
        'location_lng',
        'bank1_name',
        'bank1_account_holder',
        'bank1_account_number',
        'bank1_iban',
        'bank2_name',
        'bank2_account_holder',
        'bank2_account_number',
        'bank2_iban',
        'whatsapp',
        'facebook',
        'twitter',
        'instagram',
        'youtube',
        'linkedin',
        'footer_text',
        'about',
        'mission',
        'vision',
        'logo_public_id',
        'logo_url',
        'favicon_public_id',
        'favicon_url',
        'vat_included',
        'free_shipping_limit',
        'shipping_cost',
        'default_vat_rate',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'location_lat' => 'decimal:6',
            'location_lng' => 'decimal:6',
            'vat_included' => 'boolean',
            'free_shipping_limit' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'default_vat_rate' => 'decimal:2',
        ];
    }

    /**
     * Get the company info instance (singleton pattern).
     */
    public static function getInstance(): self
    {
        $companyInfo = static::first();
        
        if (!$companyInfo) {
            $companyInfo = static::create([
                'name' => config('app.name', 'Anka B2B Management'),
                'logo_url' => '/assets/images/noImage.png',
                'vat_included' => false,
                'free_shipping_limit' => 0,
                'shipping_cost' => 0,
                'default_vat_rate' => 18.00,
            ]);
        }
        
        return $companyInfo;
    }

    /**
     * Get full company address.
     */
    public function getFullAddressAttribute(): string
    {
        return $this->address ?? '';
    }

    /**
     * Get default VAT rate for calculations.
     */
    public function getDefaultVatRateAttribute(): float
    {
        return $this->attributes['default_vat_rate'] ?? 18.00;
    }

    /**
     * Get VAT rate as percentage (for display).
     */
    public static function getVatRate(): float
    {
        $companyInfo = static::first();
        return $companyInfo ? $companyInfo->default_vat_rate : 18.00;
    }

    /**
     * Calculate VAT amount for given price.
     */
    public static function calculateVat(float $price): float
    {
        $vatRate = static::getVatRate();
        return $price * ($vatRate / 100);
    }

    /**
     * Calculate price with VAT included.
     */
    public static function priceWithVat(float $price): float
    {
        return $price + static::calculateVat($price);
    }

    /**
     * Get social media links as array.
     */
    public function getSocialMediaLinksAttribute(): array
    {
        return array_filter([
            'whatsapp' => $this->whatsapp,
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'instagram' => $this->instagram,
            'youtube' => $this->youtube,
            'linkedin' => $this->linkedin,
        ]);
    }

    /**
     * Get bank information as array.
     */
    public function getBankInfoAttribute(): array
    {
        $banks = [];
        
        if ($this->bank1_name) {
            $banks['bank1'] = [
                'name' => $this->bank1_name,
                'account_holder' => $this->bank1_account_holder,
                'account_number' => $this->bank1_account_number,
                'iban' => $this->bank1_iban,
            ];
        }
        
        if ($this->bank2_name) {
            $banks['bank2'] = [
                'name' => $this->bank2_name,
                'account_holder' => $this->bank2_account_holder,
                'account_number' => $this->bank2_account_number,
                'iban' => $this->bank2_iban,
            ];
        }
        
        return $banks;
    }

    /**
     * Get location coordinates.
     */
    public function getLocationAttribute(): ?array
    {
        if ($this->location_lat && $this->location_lng) {
            return [
                'lat' => (float) $this->location_lat,
                'lng' => (float) $this->location_lng,
            ];
        }
        
        return null;
    }

    /**
     * Check if free shipping is available for given amount.
     */
    public function isFreeShippingAvailable(float $amount): bool
    {
        return $amount >= $this->free_shipping_limit;
    }

    /**
     * Get shipping cost for given amount.
     */
    public function getShippingCostForAmount(float $amount): float
    {
        return $this->isFreeShippingAvailable($amount) ? 0 : $this->shipping_cost;
    }

    /**
     * Get logo URL with fallback.
     */
    public function getLogoAttribute(): string
    {
        return $this->logo_url ?: '/assets/images/noImage.png';
    }

    /**
     * Get favicon URL.
     */
    public function getFaviconAttribute(): ?string
    {
        return $this->favicon_url;
    }

    /**
     * Encrypt Google Maps API key before saving.
     */
    public function setGoogleMapsApiKeyAttribute($value): void
    {
        if ($value && !empty(trim($value))) {
            $encryptionService = app(EncryptionService::class);
            $this->attributes['google_maps_api_key'] = $encryptionService->encrypt($value);
        } else {
            $this->attributes['google_maps_api_key'] = null;
        }
    }

    /**
     * Get decrypted Google Maps API key.
     */
    public function getDecryptedGoogleMapsApiKey(): ?string
    {
        if ($this->attributes['google_maps_api_key'] ?? null) {
            $encryptionService = app(EncryptionService::class);
            $decrypted = $encryptionService->safeDecrypt($this->attributes['google_maps_api_key']);
            return $decrypted;
        }
        return null;
    }

    /**
     * Get decrypted Google Maps API key attribute.
     */
    public function getDecryptedGoogleMapsApiKeyAttribute(): ?string
    {
        return $this->getDecryptedGoogleMapsApiKey();
    }

    /**
     * Get masked version of Google Maps API key for display purposes
     */
    public function getMaskedGoogleMapsApiKeyAttribute(): ?string
    {
        $apiKey = $this->getDecryptedGoogleMapsApiKey();
        if ($apiKey && strlen($apiKey) > 8) {
            return substr($apiKey, 0, 4) . str_repeat('*', strlen($apiKey) - 8) . substr($apiKey, -4);
        }
        return $apiKey;
    }
}
