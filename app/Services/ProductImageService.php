<?php

namespace App\Services;

use App\Models\ProductImage;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Services\CloudinaryService;

class ProductImageService
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    /**
     * Get all images for a product
     */
    public function getProductImages(string $productId): Collection
    {
        return ProductImage::where('product_id', $productId)
                          ->orderBy('order')
                          ->get();
    }

    /**
     * Create a new product image
     */
    public function create(array $data): ProductImage
    {
        // If this is set as main image, unset other main images for the same product
        if ($data['is_main'] ?? false) {
            $this->unsetMainImages($data['product_id']);
        }

        return ProductImage::create($data);
    }

    /**
     * Update product image
     */
    public function update(string $id, array $data): ?ProductImage
    {
        $image = ProductImage::find($id);
        
        if (!$image) {
            return null;
        }

        // If this is set as main image, unset other main images for the same product
        if (isset($data['is_main']) && $data['is_main']) {
            $this->unsetMainImages($image->product_id, $id);
        }

        $image->update($data);
        return $image->fresh();
    }

    /**
     * Delete product image
     */
    public function delete(string $id): bool
    {
        $image = ProductImage::find($id);
        
        if (!$image) {
            return false;
        }

        try {
            // Delete from Cloudinary if it has a public_id
            if ($image->public_id) {
                $this->cloudinaryService->deleteFile($image->public_id);
            }
            
            // Delete from local storage if it exists
            if ($image->public_id && Storage::exists($image->public_id)) {
                Storage::delete($image->public_id);
            }

            return $image->delete();
        } catch (Exception $e) {
            Log::warning("Failed to delete image from Cloudinary: {$e->getMessage()}", [
                'image_id' => $image->id,
                'public_id' => $image->public_id
            ]);
            
            // Still try to delete from database even if Cloudinary deletion fails
            return $image->delete();
        }
    }

    /**
     * Upload a single image
     */
    public function uploadImage(UploadedFile $file, array $imageData): ProductImage
    {
        try {
            // Upload to Cloudinary using the custom service
            $result = $this->cloudinaryService->uploadProductImage(
                $file,
                $imageData['alt_text'] ?? 'Product Image',
                $imageData['order'] ?? 0
            );

            // Prepare image data
            $data = array_merge($imageData, [
                'url' => $result['secure_url'],
                'public_id' => $result['public_id'],
            ]);

            return $this->create($data);
        } catch (Exception $e) {
            Log::error("Image upload failed: {$e->getMessage()}", [
                'file' => $file->getClientOriginalName(),
                'product_id' => $imageData['product_id'] ?? null
            ]);
            throw $e;
        }
    }

    /**
     * Upload multiple images for a product
     */
    public function uploadProductImages(string $productId, array $files): array
    {
        $uploadedImages = [];
        $errors = [];

        foreach ($files as $index => $file) {
            try {
                $imageData = $this->uploadSingleImage($file, $productId, $index);
                $uploadedImages[] = $imageData;
            } catch (Exception $e) {
                $errors[] = [
                    'file' => $file->getClientOriginalName(),
                    'error' => $e->getMessage()
                ];
                Log::warning("Image upload failed: {$e->getMessage()}", [
                    'file' => $file->getClientOriginalName(),
                    'product_id' => $productId
                ]);
            }
        }

        return [
            'uploaded' => $uploadedImages,
            'errors' => $errors
        ];
    }

    /**
     * Upload single image
     */
    public function uploadSingleImage(UploadedFile $file, string $productId, int $order = 0): ProductImage
    {
        // Validate file
        $this->validateImageFile($file);

        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = "products/{$productId}/{$filename}";

        // Store file
        $storedPath = $file->storeAs('public/' . dirname($path), basename($path));
        
        if (!$storedPath) {
            throw new Exception('Dosya yüklenemedi');
        }

        // Get public URL
        $url = Storage::url($storedPath);

        // Create database record
        $imageData = [
            'product_id' => $productId,
            'url' => $url,
            'public_id' => $storedPath,
            'order' => $order,
            'is_main' => $order === 0 // First image is main by default
        ];

        // If this is the first image, make it main
        if ($order === 0) {
            $this->unsetMainImages($productId);
        }

        return $this->create($imageData);
    }

    /**
     * Set image as main
     */
    public function setAsMain(string $imageId): ?ProductImage
    {
        $image = ProductImage::find($imageId);
        
        if (!$image) {
            return null;
        }

        // Unset other main images for the same product
        $this->unsetMainImages($image->product_id, $imageId);

        // Set this image as main
        $image->update(['is_main' => true]);
        
        return $image->fresh();
    }

    /**
     * Reorder product images
     */
    public function reorderImages(string $productId, array $imageOrders): bool
    {
        try {
            foreach ($imageOrders as $order) {
                ProductImage::where('id', $order['id'])
                           ->where('product_id', $productId)
                           ->update(['order' => $order['order']]);
            }
            
            return true;
        } catch (Exception $e) {
            Log::error("Image reordering failed: {$e->getMessage()}", [
                'product_id' => $productId,
                'orders' => $imageOrders
            ]);
            return false;
        }
    }

    /**
     * Get main image for a product
     */
    public function getMainImage(string $productId): ?ProductImage
    {
        return ProductImage::where('product_id', $productId)
                          ->where('is_main', true)
                          ->first();
    }

    /**
     * Create image from URL (for Excel import)
     */
    public function createFromUrl(string $productId, string $url, int $order = 0, bool $isMain = false): ProductImage
    {
        // If this is set as main image, unset other main images
        if ($isMain) {
            $this->unsetMainImages($productId);
        }

        return ProductImage::create([
            'product_id' => $productId,
            'url' => $url,
            'order' => $order,
            'is_main' => $isMain,
            'public_id' => null // External URL, no local storage
        ]);
    }

    /**
     * Bulk delete images for a product
     */
    public function deleteProductImages(string $productId): int
    {
        $images = ProductImage::where('product_id', $productId)->get();
        $deletedCount = 0;
        $cloudinaryPublicIds = [];

        // Collect all Cloudinary public IDs for bulk deletion
        foreach ($images as $image) {
            if ($image->public_id) {
                $cloudinaryPublicIds[] = $image->public_id;
            }
        }

        // Bulk delete from Cloudinary if there are any images
        if (!empty($cloudinaryPublicIds)) {
            try {
                $this->cloudinaryService->deleteFiles($cloudinaryPublicIds);
            } catch (Exception $e) {
                Log::warning("Failed to bulk delete images from Cloudinary: {$e->getMessage()}", [
                    'product_id' => $productId,
                    'public_ids' => $cloudinaryPublicIds
                ]);
            }
        }

        // Delete from database and local storage
        foreach ($images as $image) {
            try {
                // Delete from local storage if it exists
                if ($image->public_id && Storage::exists($image->public_id)) {
                    Storage::delete($image->public_id);
                }
                
                $image->delete();
                $deletedCount++;
            } catch (Exception $e) {
                Log::warning("Failed to delete image from database: {$e->getMessage()}", [
                    'image_id' => $image->id,
                    'product_id' => $productId
                ]);
            }
        }

        return $deletedCount;
    }

    /**
     * Get image statistics for a product
     */
    public function getImageStats(string $productId): array
    {
        $images = ProductImage::where('product_id', $productId)->get();
        
        return [
            'total' => $images->count(),
            'has_main' => $images->where('is_main', true)->count() > 0,
            'local_images' => $images->whereNotNull('public_id')->count(),
            'external_images' => $images->whereNull('public_id')->count()
        ];
    }

    /**
     * Validate image file
     */
    private function validateImageFile(UploadedFile $file): void
    {
        // Check if file is valid
        if (!$file->isValid()) {
            throw new Exception('Geçersiz dosya');
        }

        // Check file size (5MB max)
        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new Exception('Dosya boyutu 5MB\'dan büyük olamaz');
        }

        // Check mime type
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new Exception('Desteklenmeyen dosya formatı. Sadece JPG, PNG, GIF ve WebP dosyaları kabul edilir.');
        }

        // Check file extension
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedExtensions)) {
            throw new Exception('Desteklenmeyen dosya uzantısı');
        }
    }

    /**
     * Unset main images for a product (except the specified one)
     */
    private function unsetMainImages(string $productId, ?string $exceptImageId = null): void
    {
        $query = ProductImage::where('product_id', $productId)
                            ->where('is_main', true);
        
        if ($exceptImageId) {
            $query->where('id', '!=', $exceptImageId);
        }
        
        $query->update(['is_main' => false]);
    }
}
