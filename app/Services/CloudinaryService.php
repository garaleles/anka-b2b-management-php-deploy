<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Transformation\Resize;
use Cloudinary\Transformation\Quality;
use Cloudinary\Transformation\Format;
use Cloudinary\Transformation\Gravity;
use Exception;
use Illuminate\Http\UploadedFile;

class CloudinaryService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
        ]);
    }

    /**
     * Upload file to Cloudinary
     */
    public function uploadFile(UploadedFile $file, array $options = []): array
    {
        try {
            $uploadOptions = array_merge([
                'resource_type' => 'auto',
                'folder' => 'anka-b2b',
            ], $options);

            $result = $this->cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                $uploadOptions
            );

            return [
                'public_id' => $result['public_id'],
                'url' => $result['url'],
                'secure_url' => $result['secure_url'],
                'width' => $result['width'] ?? null,
                'height' => $result['height'] ?? null,
                'format' => $result['format'] ?? null,
                'resource_type' => $result['resource_type'] ?? null,
                'bytes' => $result['bytes'] ?? null,
            ];
        } catch (Exception $e) {
            throw new Exception("Dosya yükleme hatası: " . $e->getMessage());
        }
    }

    /**
     * Upload base64 string to Cloudinary
     */
    public function uploadBase64(string $base64String, array $options = []): array
    {
        try {
            $uploadOptions = array_merge([
                'resource_type' => 'auto',
                'folder' => 'anka-b2b',
            ], $options);

            $result = $this->cloudinary->uploadApi()->upload(
                $base64String,
                $uploadOptions
            );

            return [
                'public_id' => $result['public_id'],
                'url' => $result['url'],
                'secure_url' => $result['secure_url'],
                'width' => $result['width'] ?? null,
                'height' => $result['height'] ?? null,
                'format' => $result['format'] ?? null,
                'resource_type' => $result['resource_type'] ?? null,
                'bytes' => $result['bytes'] ?? null,
            ];
        } catch (Exception $e) {
            throw new Exception("Base64 yükleme hatası: " . $e->getMessage());
        }
    }

    /**
     * Upload from URL to Cloudinary
     */
    public function uploadFromUrl(string $url, array $options = []): array
    {
        try {
            $uploadOptions = array_merge([
                'resource_type' => 'auto',
                'folder' => 'anka-b2b',
            ], $options);

            $result = $this->cloudinary->uploadApi()->upload($url, $uploadOptions);

            return [
                'public_id' => $result['public_id'],
                'url' => $result['url'],
                'secure_url' => $result['secure_url'],
                'width' => $result['width'] ?? null,
                'height' => $result['height'] ?? null,
                'format' => $result['format'] ?? null,
                'resource_type' => $result['resource_type'] ?? null,
                'bytes' => $result['bytes'] ?? null,
            ];
        } catch (Exception $e) {
            throw new Exception("URL'den yükleme hatası: " . $e->getMessage());
        }
    }

    /**
     * Check if file exists in Cloudinary
     */
    public function fileExists(string $publicId): bool
    {
        try {
            $this->cloudinary->adminApi()->asset($publicId);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Delete file from Cloudinary
     */
    public function deleteFile(string $publicId): array
    {
        try {
            $result = $this->cloudinary->uploadApi()->destroy($publicId);
            // ApiResponse'u array'e çevir
            return $result->getArrayCopy();
        } catch (Exception $e) {
            throw new Exception("Dosya silme hatası: " . $e->getMessage());
        }
    }

    /**
     * Delete multiple files from Cloudinary
     */
    public function deleteFiles(array $publicIds): array
    {
        try {
            $result = $this->cloudinary->adminApi()->deleteResources($publicIds);
            // ApiResponse'u array'e çevir
            return $result->getArrayCopy();
        } catch (Exception $e) {
            throw new Exception("Dosyalar silme hatası: " . $e->getMessage());
        }
    }

    /**
     * Generate transformed URL
     */
    public function generateTransformedUrl(string $publicId, array $transformations = []): string
    {
        return $this->cloudinary->image($publicId)
            ->addTransformation($transformations)
            ->toUrl();
    }

    /**
     * Upload brand logo with specific transformations
     */
    public function uploadBrandLogo(UploadedFile $file, string $brandName): array
    {
        $options = [
            'folder' => 'anka-b2b/brands',
            'public_id' => 'brand-' . strtolower(str_replace(' ', '-', $brandName)) . '-' . time(),
            'transformation' => [
                ['width' => 300, 'height' => 300, 'crop' => 'fit', 'quality' => 'auto'],
                ['format' => 'webp']
            ],
            'resource_type' => 'image',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload category image with specific transformations
     */
    public function uploadCategoryImage(UploadedFile $file, string $categoryName): array
    {
        $options = [
            'folder' => 'anka-b2b/categories',
            'public_id' => 'category-' . strtolower(str_replace(' ', '-', $categoryName)) . '-' . time(),
            'transformation' => [
                ['width' => 400, 'height' => 400, 'crop' => 'fit', 'quality' => 'auto'],
                ['format' => 'webp']
            ],
            'resource_type' => 'image',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload product image with specific transformations
     */
    public function uploadProductImage(UploadedFile $file, string $productName, int $imageIndex = 0): array
    {
        $options = [
            'folder' => 'anka-b2b/products',
            'public_id' => 'product-' . strtolower(str_replace(' ', '-', $productName)) . '-' . $imageIndex . '-' . time(),
            'transformation' => [
                ['width' => 800, 'height' => 800, 'crop' => 'fit', 'quality' => 'auto'],
                ['format' => 'webp']
            ],
            'resource_type' => 'image',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload user profile picture with specific transformations
     */
    public function uploadUserProfilePicture(UploadedFile $file, string $userName): array
    {
        $options = [
            'folder' => 'anka-b2b/users/profiles',
            'public_id' => 'profile-' . strtolower(str_replace(' ', '-', $userName)) . '-' . time(),
            'transformation' => [
                ['width' => 300, 'height' => 300, 'crop' => 'fill', 'gravity' => 'face', 'quality' => 'auto'],
                ['format' => 'webp']
            ],
            'resource_type' => 'image',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload ticket image with specific transformations
     */
    public function uploadTicketImage(UploadedFile $file, string $ticketId, int $imageIndex = 0): array
    {
        $options = [
            'folder' => 'anka-b2b/tickets/images',
            'public_id' => 'ticket-' . $ticketId . '-image-' . $imageIndex . '-' . time(),
            'transformation' => [
                ['width' => 1200, 'height' => 1200, 'crop' => 'limit', 'quality' => 'auto'],
                ['format' => 'webp']
            ],
            'resource_type' => 'image',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload ticket document
     */
    public function uploadTicketDocument(UploadedFile $file, string $ticketId, int $documentIndex = 0): array
    {
        $options = [
            'folder' => 'anka-b2b/tickets/documents',
            'public_id' => 'ticket-' . $ticketId . '-doc-' . $documentIndex . '-' . time(),
            'resource_type' => 'raw',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload ticket response image with specific transformations
     */
    public function uploadTicketResponseImage(UploadedFile $file, string $responseId, int $imageIndex = 0): array
    {
        $options = [
            'folder' => 'anka-b2b/tickets/responses/images',
            'public_id' => 'response-' . $responseId . '-image-' . $imageIndex . '-' . time(),
            'transformation' => [
                ['width' => 1200, 'height' => 1200, 'crop' => 'limit', 'quality' => 'auto'],
                ['format' => 'webp']
            ],
            'resource_type' => 'image',
        ];

        return $this->uploadFile($file, $options);
    }

    /**
     * Upload ticket response document
     */
    public function uploadTicketResponseDocument(UploadedFile $file, string $responseId, int $documentIndex = 0): array
    {
        $options = [
            'folder' => 'anka-b2b/tickets/responses/documents',
            'public_id' => 'response-' . $responseId . '-doc-' . $documentIndex . '-' . time(),
            'resource_type' => 'raw',
        ];

        return $this->uploadFile($file, $options);
    }
}
