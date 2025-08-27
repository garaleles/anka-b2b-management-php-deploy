<?php

namespace App\Models;

use App\Services\EncryptionService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

class EmailConfig extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'host',
        'port',
        'secure',
        'user',
        'password',
        'from_name',
        'from_address',
        'frontend_url',
        'admin_notification_email',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'secure' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the active email configuration (singleton pattern).
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Get or create default email configuration.
     */
    public static function getOrCreateDefault(): self
    {
        $config = static::getActive();
        
        if (!$config) {
            $config = static::create([
                'host' => env('MAIL_HOST', 'smtp.gmail.com'),
                'port' => env('MAIL_PORT', 587),
                'secure' => env('MAIL_ENCRYPTION', 'tls') === 'ssl',
                'user' => env('MAIL_USERNAME', ''),
                'password' => env('MAIL_PASSWORD', ''),
                'from_name' => env('MAIL_FROM_NAME', config('app.name')),
                'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
                'frontend_url' => env('APP_URL', 'http://localhost'),
                'admin_notification_email' => env('ADMIN_EMAIL'),
                'is_active' => true,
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
        
        // Update Laravel mail configuration
        $this->updateLaravelMailConfig();
    }

    /**
     * Update Laravel's mail configuration with this config.
     */
    public function updateLaravelMailConfig(): void
    {
        Config::set([
            'mail.mailers.smtp.host' => $this->host,
            'mail.mailers.smtp.port' => $this->port,
            'mail.mailers.smtp.encryption' => $this->secure ? 'ssl' : 'tls',
            'mail.mailers.smtp.username' => $this->user,
            'mail.mailers.smtp.password' => $this->getDecryptedPassword(),
            'mail.from.address' => $this->from_address,
            'mail.from.name' => $this->from_name,
        ]);
    }

    /**
     * Encrypt password before saving.
     */
    public function setPasswordAttribute($value): void
    {
        if ($value && !empty(trim($value))) {
            $encryptionService = app(EncryptionService::class);
            $this->attributes['password'] = $encryptionService->encrypt($value);
        } else {
            $this->attributes['password'] = null;
        }
    }

    /**
     * Get decrypted password.
     */
    public function getDecryptedPassword(): string
    {
        if ($this->password) {
            $encryptionService = app(EncryptionService::class);
            $decrypted = $encryptionService->safeDecrypt($this->password);
            if ($decrypted !== null) {
                return $decrypted;
            }
            // Decrypt edilemiyorsa env'den al
            \Log::warning('Email password decrypt failed, using env fallback');
            return env('MAIL_PASSWORD', '');
        }
        return env('MAIL_PASSWORD', '');
    }

    /**
     * Get decrypted password attribute.
     */
    public function getDecryptedPasswordAttribute(): string
    {
        return $this->getDecryptedPassword();
    }

    /**
     * Get masked password for display.
     */
    public function getMaskedPasswordAttribute(): string
    {
        $password = $this->getDecryptedPassword();
        if ($password && strlen($password) > 4) {
            return substr($password, 0, 2) . str_repeat('*', strlen($password) - 4) . substr($password, -2);
        }
        return $password ? str_repeat('*', strlen($password)) : '';
    }

    /**
     * Get SMTP encryption type.
     */
    public function getEncryptionTypeAttribute(): string
    {
        return $this->secure ? 'ssl' : 'tls';
    }

    /**
     * Test email connection.
     */
    public function testConnection(): array
    {
        try {
            // Temporarily update mail config
            $this->updateLaravelMailConfig();
            
            // Try to connect to SMTP server
            $transport = new \Swift_SmtpTransport($this->host, $this->port, $this->encryption_type);
            $transport->setUsername($this->user);
            $transport->setPassword($this->getDecryptedPassword());
            
            $mailer = new \Swift_Mailer($transport);
            $mailer->getTransport()->start();
            
            return [
                'success' => true,
                'message' => 'Email configuration test successful',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Email configuration test failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send test email.
     */
    public function sendTestEmail(string $toEmail): array
    {
        try {
            $this->updateLaravelMailConfig();
            
            \Mail::raw('This is a test email from ' . config('app.name'), function ($message) use ($toEmail) {
                $message->to($toEmail)
                        ->subject('Test Email - ' . config('app.name'));
            });
            
            return [
                'success' => true,
                'message' => 'Test email sent successfully',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get configuration as array for mail config.
     */
    public function toMailConfig(): array
    {
        return [
            'transport' => 'smtp',
            'host' => $this->host,
            'port' => $this->port,
            'encryption' => $this->encryption_type,
            'username' => $this->user,
            'password' => $this->getDecryptedPassword(),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ];
    }

    /**
     * Check if configuration is complete.
     */
    public function isComplete(): bool
    {
        return !empty($this->host) &&
               !empty($this->port) &&
               !empty($this->user) &&
               !empty($this->password) &&
               !empty($this->from_address) &&
               !empty($this->from_name);
    }

    /**
     * Scope for active configurations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive configurations.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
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
