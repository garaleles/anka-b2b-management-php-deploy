<?php

namespace App\Models;

use App\Services\EncryptionService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IyzipayInfo extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'api_key',
        'secret_key',
        'base_url',
        'installment',
        'is_test_mode',
        'currency',
        'is_active',
        'installment_options',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'installment' => 'integer',
            'is_test_mode' => 'boolean',
            'is_active' => 'boolean',
            'installment_options' => 'json',
        ];
    }

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'api_key',
        'secret_key',
    ];

    /**
     * Get the active Iyzipay configuration (singleton pattern).
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Get or create default Iyzipay configuration.
     */
    public static function getOrCreateDefault(): self
    {
        $config = static::getActive();
        
        if (!$config) {
            $config = static::create([
                'name' => 'Default Iyzipay Config',
                'api_key' => env('IYZIPAY_API_KEY', ''),
                'secret_key' => env('IYZIPAY_SECRET_KEY', ''),
                'base_url' => env('IYZIPAY_BASE_URL', 'https://sandbox-api.iyzipay.com'),
                'installment' => 1,
                'is_test_mode' => env('IYZIPAY_TEST_MODE', true),
                'currency' => 'TRY',
                'is_active' => true,
                'installment_options' => [],
            ]);
        }
        
        return $config;
    }

    /**
     * Set this configuration as active and deactivate others.
     */
    public function setAsActive(): void
    {
        // Deactivate all other configurations
        static::where('id', '!=', $this->id)->update(['is_active' => false]);
        
        // Activate this configuration
        $this->update(['is_active' => true]);
    }

    /**
     * Encrypt API key before saving.
     */
    public function setApiKeyAttribute($value): void
    {
        if ($value && !empty(trim($value))) {
            $encryptionService = app(EncryptionService::class);
            $this->attributes['api_key'] = $encryptionService->encrypt($value);
        } else {
            $this->attributes['api_key'] = null;
        }
    }

    /**
     * Encrypt secret key before saving.
     */
    public function setSecretKeyAttribute($value): void
    {
        if ($value && !empty(trim($value))) {
            $encryptionService = app(EncryptionService::class);
            $this->attributes['secret_key'] = $encryptionService->encrypt($value);
        } else {
            $this->attributes['secret_key'] = null;
        }
    }

    /**
     * Get decrypted API key.
     */
    public function getDecryptedApiKey(): string
    {
        if ($this->api_key) {
            $encryptionService = app(EncryptionService::class);
            return $encryptionService->safeDecrypt($this->api_key) ?? '';
        }
        return '';
    }

    /**
     * Get decrypted secret key.
     */
    public function getDecryptedSecretKey(): string
    {
        if ($this->secret_key) {
            $encryptionService = app(EncryptionService::class);
            return $encryptionService->safeDecrypt($this->secret_key) ?? '';
        }
        return '';
    }

    /**
     * Get decrypted API key attribute.
     */
    public function getDecryptedApiKeyAttribute(): string
    {
        return $this->getDecryptedApiKey();
    }

    /**
     * Get decrypted secret key attribute.
     */
    public function getDecryptedSecretKeyAttribute(): string
    {
        return $this->getDecryptedSecretKey();
    }

    /**
     * Get masked API key for display.
     */
    public function getMaskedApiKeyAttribute(): string
    {
        $apiKey = $this->getDecryptedApiKey();
        if ($apiKey && strlen($apiKey) > 4) {
            return substr($apiKey, 0, 2) . str_repeat('*', strlen($apiKey) - 4) . substr($apiKey, -2);
        }
        return $apiKey ? str_repeat('*', strlen($apiKey)) : '';
    }

    /**
     * Get masked secret key for display.
     */
    public function getMaskedSecretKeyAttribute(): string
    {
        $secretKey = $this->getDecryptedSecretKey();
        if ($secretKey && strlen($secretKey) > 4) {
            return substr($secretKey, 0, 2) . str_repeat('*', strlen($secretKey) - 4) . substr($secretKey, -2);
        }
        return $secretKey ? str_repeat('*', strlen($secretKey)) : '';
    }

    /**
     * Check if configuration is complete.
     */
    public function isComplete(): bool
    {
        return !empty($this->name) &&
               !empty($this->api_key) &&
               !empty($this->secret_key) &&
               !empty($this->base_url);
    }

    /**
     * Get Iyzipay configuration array.
     */
    public function getIyzipayConfig(): array
    {
        return [
            'api_key' => $this->getDecryptedApiKey(),
            'secret_key' => $this->getDecryptedSecretKey(),
            'base_url' => $this->base_url,
            'currency' => $this->currency,
        ];
    }

    /**
     * Get available installment options for given amount.
     */
    public function getAvailableInstallments(float $amount): array
    {
        if (empty($this->installment_options)) {
            return [1]; // Default to single payment
        }
        
        $availableInstallments = [];
        
        foreach ($this->installment_options as $option) {
            if ($amount >= $option['min_amount'] && 
                ($option['max_amount'] == 0 || $amount <= $option['max_amount'])) {
                $availableInstallments[] = $option['count'];
            }
        }
        
        return empty($availableInstallments) ? [1] : $availableInstallments;
    }

    /**
     * Add installment option.
     */
    public function addInstallmentOption(int $count, float $minAmount, float $maxAmount = 0): void
    {
        $options = $this->installment_options ?: [];
        
        $options[] = [
            'count' => $count,
            'min_amount' => $minAmount,
            'max_amount' => $maxAmount,
        ];
        
        $this->update(['installment_options' => $options]);
    }

    /**
     * Remove installment option.
     */
    public function removeInstallmentOption(int $count): void
    {
        $options = $this->installment_options ?: [];
        
        $options = array_filter($options, function ($option) use ($count) {
            return $option['count'] !== $count;
        });
        
        $this->update(['installment_options' => array_values($options)]);
    }

    /**
     * Get environment type.
     */
    public function getEnvironmentAttribute(): string
    {
        return $this->is_test_mode ? 'sandbox' : 'production';
    }

    /**
     * Check if in production mode.
     */
    public function isProduction(): bool
    {
        return !$this->is_test_mode;
    }

    /**
     * Check if in test mode.
     */
    public function isTestMode(): bool
    {
        return $this->is_test_mode;
    }

    /**
     * Get supported currencies.
     */
    public static function getSupportedCurrencies(): array
    {
        return [
            'TRY' => 'Turkish Lira',
            'USD' => 'US Dollar',
            'EUR' => 'Euro',
            'GBP' => 'British Pound',
        ];
    }

    /**
     * Get currency label.
     */
    public function getCurrencyLabelAttribute(): string
    {
        $currencies = self::getSupportedCurrencies();
        return $currencies[$this->currency] ?? $this->currency;
    }

    /**
     * Scope for active configurations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for test mode configurations.
     */
    public function scopeTestMode($query)
    {
        return $query->where('is_test_mode', true);
    }

    /**
     * Scope for production mode configurations.
     */
    public function scopeProduction($query)
    {
        return $query->where('is_test_mode', false);
    }

    /**
     * Boot method to ensure only one active configuration.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($config) {
            if ($config->is_active) {
                // Deactivate all other configurations
                static::where('is_active', true)->update(['is_active' => false]);
            }
        });
        
        static::updating(function ($config) {
            if ($config->is_active && $config->isDirty('is_active')) {
                // Deactivate all other configurations
                static::where('id', '!=', $config->id)->update(['is_active' => false]);
            }
        });
    }
}
