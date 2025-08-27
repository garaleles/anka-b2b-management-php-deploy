<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\CompanyInfo;
use App\Services\EncryptionService;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mevcut Google Maps API Key'lerini şifrele
        $encryptionService = app(EncryptionService::class);
        
        CompanyInfo::whereNotNull('google_maps_api_key')
            ->where('google_maps_api_key', '!=', '')
            ->chunk(100, function ($companyInfos) use ($encryptionService) {
                foreach ($companyInfos as $companyInfo) {
                    $apiKey = $companyInfo->google_maps_api_key;
                    
                    // Zaten şifrelenmişse atlayabiliriz
                    if (!$encryptionService->isEncrypted($apiKey)) {
                        // Şifrelenmiş değeri kaydet
                        $encryptedKey = $encryptionService->encrypt($apiKey);
                        
                        // Model mutator'ları atla ve doğrudan veritabanını güncelle
                        \DB::table('company_info')
                            ->where('id', $companyInfo->id)
                            ->update(['google_maps_api_key' => $encryptedKey]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Geri alma işlemi - şifrelenmiş değerleri çöz
        $encryptionService = app(EncryptionService::class);
        
        CompanyInfo::whereNotNull('google_maps_api_key')
            ->where('google_maps_api_key', '!=', '')
            ->chunk(100, function ($companyInfos) use ($encryptionService) {
                foreach ($companyInfos as $companyInfo) {
                    $apiKey = $companyInfo->google_maps_api_key;
                    
                    // Şifrelenmiş ise çöz
                    if ($encryptionService->isEncrypted($apiKey)) {
                        $decryptedKey = $encryptionService->decrypt($apiKey);
                        
                        // Model mutator'ları atla ve doğrudan veritabanını güncelle
                        \DB::table('company_info')
                            ->where('id', $companyInfo->id)
                            ->update(['google_maps_api_key' => $decryptedKey]);
                    }
                }
            });
    }
};
