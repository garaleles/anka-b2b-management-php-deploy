<?php

namespace App\Services;

use App\Models\EmailConfig;
use App\Services\EncryptionService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class EmailConfigService
{
    public function __construct(
        private EncryptionService $encryptionService
    ) {}

    /**
     * Deactivate all other email configurations except the given ID.
     */
    private function deactivateAllOthers(?string $excludeId = null): void
    {
        $query = EmailConfig::where('is_active', true);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        $query->update(['is_active' => false]);
    }

    /**
     * Encrypt sensitive data in config.
     */
    private function encryptSensitiveData(array &$data): void
    {
        if (!empty($data['password'])) {
            $data['password'] = $this->encryptionService->encrypt($data['password']);
        }
    }

    /**
     * Decrypt sensitive data in config.
     */
    private function decryptSensitiveData(EmailConfig $config): EmailConfig
    {
        if ($config->password) {
            $decryptedPassword = $this->encryptionService->safeDecrypt($config->password);
            $config->setAttribute('decrypted_password', $decryptedPassword);
        }
        return $config;
    }

    /**
     * Create a new email configuration.
     */
    public function create(array $data): EmailConfig
    {
        // Deactivate all others and make this one active
        $this->deactivateAllOthers();
        $data['is_active'] = true;

        // Encrypt sensitive data
        $this->encryptSensitiveData($data);

        $config = EmailConfig::create($data);
        
        // Update Laravel mail configuration immediately
        $config->updateLaravelMailConfig();
        
        return $this->decryptSensitiveData($config);
    }

    /**
     * Get all email configurations.
     */
    public function findAll(): Collection
    {
        $configs = EmailConfig::orderBy('created_at', 'desc')->get();
        
        return $configs->map(function ($config) {
            return $this->decryptSensitiveData($config);
        });
    }

    /**
     * Find email configuration by ID.
     */
    public function findOne(string $id): EmailConfig
    {
        $config = EmailConfig::find($id);
        
        if (!$config) {
            throw new ModelNotFoundException('Email config bulunamadı');
        }

        return $this->decryptSensitiveData($config);
    }

    /**
     * Get active email configuration.
     */
    public function getActiveConfig(): EmailConfig
    {
        $activeConfig = EmailConfig::active()->first();
        
        if (!$activeConfig) {
            throw new ModelNotFoundException('Aktif email konfigürasyonu bulunamadı');
        }

        return $this->decryptSensitiveData($activeConfig);
    }

    /**
     * Update email configuration.
     */
    public function update(string $id, array $data): EmailConfig
    {
        $config = EmailConfig::find($id);
        
        if (!$config) {
            throw new ModelNotFoundException('Email config bulunamadı');
        }

        // If setting this config as active, deactivate others
        if (!empty($data['is_active']) && $data['is_active'] === true) {
            $this->deactivateAllOthers($id);
        }

        // If deactivating and this is the only active config, prevent it
        if (isset($data['is_active']) && $data['is_active'] === false) {
            $activeCount = EmailConfig::active()->count();
            $isCurrentlyActive = $config->is_active;

            if ($isCurrentlyActive && $activeCount <= 1) {
                throw new InvalidArgumentException('Tek aktif email konfigürasyonu pasif yapılamaz');
            }
        }

        // Encrypt sensitive data
        $this->encryptSensitiveData($data);

        $config->update($data);
        $config = $config->fresh();
        
        // If this config became active, update Laravel mail configuration
        if ($config->is_active) {
            $config->updateLaravelMailConfig();
        }
        
        return $this->decryptSensitiveData($config);
    }

    /**
     * Delete email configuration.
     */
    public function remove(string $id): void
    {
        $config = $this->findOne($id);
        
        if ($config->is_active) {
            throw new InvalidArgumentException('Aktif email konfigürasyonu silinemez. Önce başka bir konfigürasyonu aktif yapın');
        }

        $config->delete();
    }

    /**
     * Set email configuration as active.
     */
    public function setActive(string $id): EmailConfig
    {
        $config = EmailConfig::find($id);
        
        if (!$config) {
            throw new ModelNotFoundException('Email config bulunamadı');
        }

        $this->deactivateAllOthers($id);
        $config->update(['is_active' => true]);
        
        // Update Laravel mail configuration immediately
        $config->updateLaravelMailConfig();

        return $this->decryptSensitiveData($config->fresh());
    }

    /**
     * Test email configuration connection.
     */
    public function testConnection(string $id): array
    {
        $config = $this->findOne($id);
        
        try {
            // Test using fsockopen for a simple connection test
            $connection = @fsockopen($config->host, $config->port, $errno, $errstr, 10);
            
            if (!$connection) {
                throw new \Exception("Bağlantı kurulamadı: $errstr ($errno)");
            }
            
            fclose($connection);

            return [
                'success' => true,
                'message' => 'Email sunucusuna bağlantı başarılı'
            ];
        } catch (\Exception $e) {
            \Log::error('Email config test connection failed', [
                'config_id' => $id,
                'host' => $config->host,
                'port' => $config->port,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Email sunucusuna bağlantı başarısız: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send test email.
     */
    public function sendTestEmail(string $id, string $toEmail): array
    {
        $config = $this->findOne($id);
        
        try {
            // Update Laravel mail configuration temporarily
            config([
                'mail.mailers.smtp.host' => $config->host,
                'mail.mailers.smtp.port' => $config->port,
                'mail.mailers.smtp.encryption' => $config->secure ? 'ssl' : 'tls',
                'mail.mailers.smtp.username' => $config->user,
                'mail.mailers.smtp.password' => $config->decrypted_password ?? '',
                'mail.from.address' => $config->from_address,
                'mail.from.name' => $config->from_name,
            ]);

            \Mail::raw('Bu bir test e-postasıdır - ' . config('app.name'), function ($message) use ($toEmail) {
                $message->to($toEmail)
                        ->subject('Test E-posta - ' . config('app.name'));
            });

            return [
                'success' => true,
                'message' => 'Test e-postası başarıyla gönderildi'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Test e-postası gönderilemedi: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get email configuration statistics.
     */
    public function getStats(): array
    {
        $totalConfigs = EmailConfig::count();
        $activeConfigs = EmailConfig::active()->count();
        $inactiveConfigs = EmailConfig::inactive()->count();

        return [
            'total_configs' => $totalConfigs,
            'active_configs' => $activeConfigs,
            'inactive_configs' => $inactiveConfigs,
        ];
    }

    /**
     * Check if any email configuration exists.
     */
    public function hasAnyConfig(): bool
    {
        return EmailConfig::exists();
    }

    /**
     * Get or create default configuration from environment.
     */
    public function getOrCreateDefault(): EmailConfig
    {
        $activeConfig = EmailConfig::active()->first();
        
        if (!$activeConfig) {
            $data = [
                'host' => env('MAIL_HOST', 'smtp.gmail.com'),
                'port' => env('MAIL_PORT', 587),
                'secure' => env('MAIL_ENCRYPTION', 'tls') === 'ssl',
                'user' => env('MAIL_USERNAME', ''),
                'password' => env('MAIL_PASSWORD', ''),
                'from_name' => env('MAIL_FROM_NAME', config('app.name')),
                'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
                'frontend_url' => env('APP_URL', 'http://localhost'),
                'is_active' => true,
            ];

            $activeConfig = $this->create($data);
        }

        return $this->decryptSensitiveData($activeConfig);
    }
}
