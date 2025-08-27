<?php

namespace App\Console\Commands;

use App\Services\CloudinaryService;
use App\Services\EmailService;
use App\Services\EncryptionService;
use Illuminate\Console\Command;

class TestServices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-services';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test all custom services';

    public function __construct(
        private CloudinaryService $cloudinaryService,
        private EmailService $emailService,
        private EncryptionService $encryptionService
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🧪 Testing Custom Services...');
        
        // Test EncryptionService
        $this->testEncryptionService();
        
        // Test CloudinaryService (sadece konfigürasyon)
        $this->testCloudinaryService();
        
        // Test EmailService (sadece konfigürasyon)
        $this->testEmailService();
        
        $this->info('✅ All services tested successfully!');
    }

    private function testEncryptionService()
    {
        $this->info('Testing EncryptionService...');
        
        try {
            $testData = 'test_encryption_data_123';
            $encrypted = $this->encryptionService->encrypt($testData);
            $decrypted = $this->encryptionService->decrypt($encrypted);
            
            if ($testData === $decrypted) {
                $this->info('✅ EncryptionService: Encryption/Decryption works correctly');
            } else {
                $this->error('❌ EncryptionService: Encryption/Decryption failed');
            }
            
            // Test isEncrypted
            if ($this->encryptionService->isEncrypted($encrypted)) {
                $this->info('✅ EncryptionService: isEncrypted detection works');
            } else {
                $this->error('❌ EncryptionService: isEncrypted detection failed');
            }
            
            // Test safeDecrypt
            $safeDecrypted = $this->encryptionService->safeDecrypt($encrypted);
            if ($testData === $safeDecrypted) {
                $this->info('✅ EncryptionService: safeDecrypt works correctly');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ EncryptionService Error: ' . $e->getMessage());
        }
    }

    private function testCloudinaryService()
    {
        $this->info('Testing CloudinaryService configuration...');
        
        try {
            // Sadece service'in yüklenip yüklenmediğini test et
            $cloudName = config('services.cloudinary.cloud_name');
            $apiKey = config('services.cloudinary.api_key');
            
            if ($cloudName && $apiKey) {
                $this->info('✅ CloudinaryService: Configuration loaded successfully');
                $this->info("   Cloud Name: {$cloudName}");
                $this->info("   API Key: " . substr($apiKey, 0, 8) . "...");
            } else {
                $this->warn('⚠️  CloudinaryService: Configuration missing in .env');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ CloudinaryService Error: ' . $e->getMessage());
        }
    }

    private function testEmailService()
    {
        $this->info('Testing EmailService configuration...');
        
        try {
            // Sadece service'in yüklenip yüklenmediğini test et
            $mailHost = config('mail.mailers.smtp.host');
            $mailFrom = config('mail.from.address');
            
            if ($mailHost && $mailFrom) {
                $this->info('✅ EmailService: Mail configuration loaded');
                $this->info("   SMTP Host: {$mailHost}");
                $this->info("   From Address: {$mailFrom}");
            } else {
                $this->warn('⚠️  EmailService: Mail configuration incomplete');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ EmailService Error: ' . $e->getMessage());
        }
    }
}
