<?php

namespace App\Services;

use App\Models\CompanyInfo;
use App\Services\CloudinaryService;
use App\Services\EncryptionService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

class CompanyInfoService
{
    public function __construct(
        private CloudinaryService $cloudinaryService,
        private EncryptionService $encryptionService
    ) {}

    public function getEncryptionService(): EncryptionService
    {
        return $this->encryptionService;
    }

    public function create(array $data): CompanyInfo
    {
        // Sadece bir şirket bilgisi kaydı olmalı
        $existingCompanyInfo = CompanyInfo::first();
        if ($existingCompanyInfo) {
            throw new InvalidArgumentException('Şirket bilgisi zaten mevcut. Güncelleme yapınız.');
        }

        return CompanyInfo::create($data);
    }

    public function findOne(): CompanyInfo
    {
        $companyInfo = CompanyInfo::first();
        if (!$companyInfo) {
            throw new ModelNotFoundException('Şirket bilgisi bulunamadı');
        }

        return $companyInfo;
    }

    public function update(array $data, ?UploadedFile $logoFile = null): CompanyInfo
    {
        $companyInfo = $this->findOne();

        // Logo güncelleme
        if ($logoFile) {
            try {
                // Önce yeni logoyu yükle
                $uploadResult = $this->cloudinaryService->uploadFile($logoFile, [
                    'folder' => 'anka-b2b/company',
                    'public_id' => 'company-logo-' . time(),
                    'transformation' => [
                        ['width' => 300, 'height' => 300, 'crop' => 'fit', 'quality' => 'auto'],
                        ['format' => 'webp']
                    ],
                    'resource_type' => 'image',
                ]);

                // Yeni logo başarıyla yüklendikten sonra eski logoyu sil
                if ($companyInfo->logo_public_id) {
                    try {
                        $this->cloudinaryService->deleteFile($companyInfo->logo_public_id);
                    } catch (\Exception $deleteError) {
                        \Log::warning("Eski logo silme uyarısı: {$deleteError->getMessage()}");
                    }
                }

                $data['logo_public_id'] = $uploadResult['public_id'];
                $data['logo_url'] = $uploadResult['secure_url'];
            } catch (\Exception $error) {
                throw new InvalidArgumentException("Logo yükleme hatası: {$error->getMessage()}");
            }
        }

        $companyInfo->update($data);
        return $companyInfo->fresh();
    }

    public function updateLogo(UploadedFile $logoFile): CompanyInfo
    {
        $companyInfo = $this->findOne();

        try {
            // Önce yeni logoyu yükle
            $uploadResult = $this->cloudinaryService->uploadFile($logoFile, [
                'folder' => 'anka-b2b/company',
                'public_id' => 'company-logo-' . time(),
                'transformation' => [
                    ['width' => 300, 'height' => 300, 'crop' => 'fit', 'quality' => 'auto'],
                    ['format' => 'webp']
                ],
                'resource_type' => 'image',
            ]);

            // Yeni logo başarıyla yüklendikten sonra eski logoyu sil
            if ($companyInfo->logo_public_id) {
                try {
                    $this->cloudinaryService->deleteFile($companyInfo->logo_public_id);
                } catch (\Exception $deleteError) {
                    \Log::warning("Eski logo silme uyarısı: {$deleteError->getMessage()}");
                }
            }

            $companyInfo->update([
                'logo_public_id' => $uploadResult['public_id'],
                'logo_url' => $uploadResult['secure_url'],
            ]);

            return $companyInfo->fresh();
        } catch (\Exception $error) {
            throw new InvalidArgumentException("Logo güncelleme hatası: {$error->getMessage()}");
        }
    }

    public function deleteLogo(): CompanyInfo
    {
        $companyInfo = $this->findOne();

        if ($companyInfo->logo_public_id) {
            try {
                $this->cloudinaryService->deleteFile($companyInfo->logo_public_id);
            } catch (\Exception $error) {
                \Log::warning("Logo silme uyarısı: {$error->getMessage()}");
            }
        }

        $companyInfo->update([
            'logo_public_id' => null,
            'logo_url' => '/assets/images/noImage.png',
        ]);

        return $companyInfo->fresh();
    }

    public function updateFavicon(UploadedFile $faviconFile): CompanyInfo
    {
        $companyInfo = $this->findOne();

        // Dosya uzantısı ve MIME type kontrolü
        $allowedExtensions = ['.ico', '.png', '.jpg', '.jpeg', '.gif', '.webp'];
        $allowedMimeTypes = [
            'image/x-icon',
            'image/vnd.microsoft.icon',
            'image/ico',
            'image/icon',
            'application/octet-stream', // .ico dosyaları bazen bu MIME type ile gelir
            'image/png',
            'image/jpeg',
            'image/jpg',
            'image/gif',
            'image/webp'
        ];

        $fileExtension = '.' . strtolower($faviconFile->getClientOriginalExtension());
        $isValidExtension = in_array($fileExtension, $allowedExtensions);
        $isValidMimeType = in_array($faviconFile->getMimeType(), $allowedMimeTypes);

        if (!$isValidExtension && !$isValidMimeType) {
            throw new InvalidArgumentException('Desteklenmeyen dosya formatı. Lütfen .ico, .png, .jpg, .jpeg, .gif veya .webp formatında bir dosya yükleyin.');
        }

        try {
            // Önce yeni favicon'u yükle
            $uploadResult = $this->cloudinaryService->uploadFile($faviconFile, [
                'folder' => 'anka-b2b/company',
                'public_id' => 'company-favicon-' . time(),
                'transformation' => [
                    ['width' => 32, 'height' => 32, 'crop' => 'fit', 'quality' => 'auto'],
                    ['format' => 'ico']
                ],
                'resource_type' => 'image',
            ]);

            // Yeni favicon başarıyla yüklendikten sonra eski favicon'u sil
            if ($companyInfo->favicon_public_id) {
                try {
                    $this->cloudinaryService->deleteFile($companyInfo->favicon_public_id);
                } catch (\Exception $deleteError) {
                    \Log::warning("Eski favicon silme uyarısı: {$deleteError->getMessage()}");
                }
            }

            $companyInfo->update([
                'favicon_public_id' => $uploadResult['public_id'],
                'favicon_url' => $uploadResult['secure_url'],
            ]);

            return $companyInfo->fresh();
        } catch (\Exception $error) {
            throw new InvalidArgumentException("Favicon güncelleme hatası: {$error->getMessage()}");
        }
    }

    public function deleteFavicon(): CompanyInfo
    {
        $companyInfo = $this->findOne();

        if ($companyInfo->favicon_public_id) {
            try {
                $this->cloudinaryService->deleteFile($companyInfo->favicon_public_id);
            } catch (\Exception $error) {
                \Log::warning("Favicon silme uyarısı: {$error->getMessage()}");
            }
        }

        $companyInfo->update([
            'favicon_public_id' => null,
            'favicon_url' => null,
        ]);

        return $companyInfo->fresh();
    }

    public function updateSocialMedia(array $socialMediaData): CompanyInfo
    {
        $companyInfo = $this->findOne();
        $companyInfo->update($socialMediaData);
        return $companyInfo->fresh();
    }

    public function updateBankInfo(array $bankData): CompanyInfo
    {
        $companyInfo = $this->findOne();
        $companyInfo->update($bankData);
        return $companyInfo->fresh();
    }

    public function updateContent(array $contentData): CompanyInfo
    {
        $companyInfo = $this->findOne();
        $companyInfo->update($contentData);
        return $companyInfo->fresh();
    }

    public function updateLocation(array $locationData): CompanyInfo
    {
        $companyInfo = CompanyInfo::first();
        if (!$companyInfo) {
            throw new ModelNotFoundException('Şirket bilgisi bulunamadı');
        }

        // Google Maps API Key varsa şifrele (model artık otomatik şifrelemiyor)
        if (!empty($locationData['google_maps_api_key'])) {
            $locationData['google_maps_api_key'] = $this->encryptionService->encrypt($locationData['google_maps_api_key']);
        }

        $companyInfo->update($locationData);
        return $companyInfo->fresh();
    }

    public function updateEcommerceSettings(array $ecommerceData): CompanyInfo
    {
        // E-ticaret ayarları güncellemesi için findOne kullanmadan direkt model al
        $companyInfo = CompanyInfo::first();
        if (!$companyInfo) {
            throw new ModelNotFoundException('Şirket bilgisi bulunamadı');
        }
        
        $companyInfo->update($ecommerceData);
        return $companyInfo->fresh();
    }

    public function getEcommerceSettings(): array
    {
        // E-ticaret ayarları için findOne kullanmadan direkt model al
        $companyInfo = CompanyInfo::first();
        if (!$companyInfo) {
            throw new ModelNotFoundException('Şirket bilgisi bulunamadı');
        }

        return [
            'vat_included' => $companyInfo->vat_included ?? true,
            'free_shipping_limit' => (float) ($companyInfo->free_shipping_limit ?? 0),
            'shipping_cost' => (float) ($companyInfo->shipping_cost ?? 0),
            'default_vat_rate' => (float) ($companyInfo->default_vat_rate ?? 18),
        ];
    }

    public function getPublicInfo(): array
    {
        $companyInfo = $this->findOne();

        // Sadece public bilgileri döndür
        return [
            'id' => $companyInfo->id,
            'name' => $companyInfo->name,
            'address' => $companyInfo->address,
            'phone' => $companyInfo->phone,
            'email' => $companyInfo->email,
            'logo_url' => $companyInfo->logo_url,
            'favicon_url' => $companyInfo->favicon_url,
            'whatsapp' => $companyInfo->whatsapp,
            'facebook' => $companyInfo->facebook,
            'twitter' => $companyInfo->twitter,
            'instagram' => $companyInfo->instagram,
            'youtube' => $companyInfo->youtube,
            'linkedin' => $companyInfo->linkedin,
            'footer_text' => $companyInfo->footer_text,
            'about' => $companyInfo->about,
            'location_lat' => $companyInfo->location_lat,
            'location_lng' => $companyInfo->location_lng,
            'google_maps_api_key' => $companyInfo->decrypted_google_maps_api_key,
            'vat_included' => $companyInfo->vat_included,
            'free_shipping_limit' => $companyInfo->free_shipping_limit,
            'shipping_cost' => $companyInfo->shipping_cost,
        ];
    }

    public function getCompanyInfo(): ?CompanyInfo
    {
        return CompanyInfo::first();
    }

    /**
     * Upload company logo
     */
    public function uploadLogo(UploadedFile $file): string
    {
        $companyInfo = $this->getOrCreateCompanyInfo();
        
        // Eski logoyu sil
        if ($companyInfo->logo_url) {
            $this->cloudinaryService->deleteFile($companyInfo->logo_url);
        }
        
        // Yeni logoyu yükle
        $logoUrl = $this->cloudinaryService->uploadFile($file, 'company/logos');
        
        // Veritabanını güncelle
        $companyInfo->update(['logo_url' => $logoUrl]);
        
        return $logoUrl;
    }

    /**
     * Upload company favicon
     */
    public function uploadFavicon(UploadedFile $file): string
    {
        try {
            $companyInfo = $this->findOne();
        } catch (ModelNotFoundException $e) {
            // Eğer company info yoksa oluştur
            $companyInfo = CompanyInfo::create([
                'name' => config('app.name', 'B2B Platform'),
                'default_vat_rate' => 18.00,
            ]);
        }
        
        try {
            // Yeni favicon'u yükle
            $uploadResult = $this->cloudinaryService->uploadFile($file, [
                'folder' => 'anka-b2b/company',
                'public_id' => 'company-favicon-' . time(),
                'transformation' => [
                    ['width' => 32, 'height' => 32, 'crop' => 'fit', 'quality' => 'auto'],
                    ['format' => 'png']
                ],
                'resource_type' => 'image',
            ]);

            // Eski favicon'u sil
            if ($companyInfo->favicon_public_id) {
                try {
                    $this->cloudinaryService->deleteFile($companyInfo->favicon_public_id);
                } catch (\Exception $deleteError) {
                    \Log::warning("Eski favicon silme uyarısı: {$deleteError->getMessage()}");
                }
            }

            // Veritabanını güncelle
            $companyInfo->update([
                'favicon_public_id' => $uploadResult['public_id'],
                'favicon_url' => $uploadResult['secure_url']
            ]);
            
            return $uploadResult['secure_url'];
        } catch (\Exception $error) {
            throw new InvalidArgumentException("Favicon yükleme hatası: {$error->getMessage()}");
        }
    }

    /**
     * Remove company logo
     */
    public function removeLogo(): void
    {
        $companyInfo = $this->findOne();
        
        if ($companyInfo->logo_url) {
            $this->cloudinaryService->deleteFile($companyInfo->logo_url);
            $companyInfo->update(['logo_url' => null]);
        }
    }

    /**
     * Remove company favicon
     */
    public function removeFavicon(): void
    {
        $companyInfo = $this->findOne();
        
        if ($companyInfo->favicon_url) {
            $this->cloudinaryService->deleteFile($companyInfo->favicon_url);
            $companyInfo->update(['favicon_url' => null]);
        }
    }

    /**
     * Get or create company info record
     */
    private function getOrCreateCompanyInfo(): CompanyInfo
    {
        $companyInfo = CompanyInfo::first();
        
        if (!$companyInfo) {
            $companyInfo = CompanyInfo::create([
                'name' => 'Firma Adı',
                'email' => 'info@firma.com'
            ]);
        }
        
        return $companyInfo;
    }
}