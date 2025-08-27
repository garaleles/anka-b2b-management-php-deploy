<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductImageRequest;
use App\Http\Requests\UpdateProductImageRequest;
use App\Services\ProductImageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProductImageController extends Controller
{
    public function __construct(
        private ProductImageService $productImageService
    ) {}

    /**
     * Display product images
     */
    public function index(string $productId, Request $request)
    {
        $images = $this->productImageService->getProductImages($productId);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $images
            ]);
        }
        
        return Inertia::render('ProductImages/Index', [
            'images' => $images,
            'productId' => $productId
        ]);
    }

    /**
     * Store a new product image
     */
    public function store(CreateProductImageRequest $request): JsonResponse
    {
        try {
            $image = $this->productImageService->create($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Resim başarıyla eklendi.',
                'data' => $image
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resim eklenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified product image
     */
    public function show(string $id, Request $request)
    {
        $image = $this->productImageService->getProductImages('')->find($id);
        
        if (!$image) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resim bulunamadı.'
                ], 404);
            }
            
            abort(404, 'Resim bulunamadı.');
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $image
            ]);
        }
        
        return Inertia::render('ProductImages/Show', [
            'image' => $image
        ]);
    }

    /**
     * Update the specified product image
     */
    public function update(UpdateProductImageRequest $request, string $id): JsonResponse
    {
        try {
            $image = $this->productImageService->update($id, $request->validated());
            
            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resim bulunamadı.'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Resim başarıyla güncellendi.',
                'data' => $image
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resim güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified product image
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->productImageService->delete($id);
            
            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resim bulunamadı.'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Resim başarıyla silindi.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resim silinirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload multiple images for a product
     */
    public function uploadImages(Request $request, string $productId): JsonResponse
    {
        $request->validate([
            'images' => 'required|array|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120' // 5MB
        ], [
            'images.required' => 'En az bir resim seçmelisiniz.',
            'images.array' => 'Resimler dizi formatında olmalıdır.',
            'images.max' => 'Maksimum 5 resim yükleyebilirsiniz.',
            'images.*.required' => 'Resim dosyası gereklidir.',
            'images.*.image' => 'Dosya bir resim olmalıdır.',
            'images.*.mimes' => 'Sadece JPEG, PNG, JPG, GIF ve WebP formatları kabul edilir.',
            'images.*.max' => 'Her resim maksimum 5MB olabilir.'
        ]);

        try {
            $result = $this->productImageService->uploadProductImages($productId, $request->file('images'));
            
            return response()->json([
                'success' => true,
                'message' => count($result['uploaded']) . ' resim başarıyla yüklendi.',
                'data' => [
                    'uploaded' => $result['uploaded'],
                    'errors' => $result['errors']
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resimler yüklenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Set image as main
     */
    public function setAsMain(string $id): JsonResponse
    {
        try {
            $image = $this->productImageService->setAsMain($id);
            
            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resim bulunamadı.'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Ana resim başarıyla ayarlandı.',
                'data' => $image
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ana resim ayarlanırken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reorder product images
     */
    public function reorder(Request $request, string $productId): JsonResponse
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|uuid|exists:product_images,id',
            'orders.*.order' => 'required|integer|min:0'
        ], [
            'orders.required' => 'Sıralama verileri gereklidir.',
            'orders.array' => 'Sıralama verileri dizi formatında olmalıdır.',
            'orders.*.id.required' => 'Resim ID gereklidir.',
            'orders.*.id.uuid' => 'Geçerli bir resim ID giriniz.',
            'orders.*.id.exists' => 'Resim bulunamadı.',
            'orders.*.order.required' => 'Sıra numarası gereklidir.',
            'orders.*.order.integer' => 'Sıra numarası tam sayı olmalıdır.',
            'orders.*.order.min' => 'Sıra numarası 0\'dan küçük olamaz.'
        ]);

        try {
            $success = $this->productImageService->reorderImages($productId, $request->orders);
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resim sıralaması güncellenirken hata oluştu.'
                ], 500);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Resim sıralaması başarıyla güncellendi.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resim sıralaması güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get main image for a product
     */
    public function getMainImage(string $productId): JsonResponse
    {
        try {
            $image = $this->productImageService->getMainImage($productId);
            
            return response()->json([
                'success' => true,
                'data' => $image
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ana resim alınırken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete all images for a product
     */
    public function deleteProductImages(string $productId): JsonResponse
    {
        try {
            $deletedCount = $this->productImageService->deleteProductImages($productId);
            
            return response()->json([
                'success' => true,
                'message' => "{$deletedCount} resim başarıyla silindi.",
                'data' => ['deleted_count' => $deletedCount]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resimler silinirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get image statistics for a product
     */
    public function getImageStats(string $productId): JsonResponse
    {
        try {
            $stats = $this->productImageService->getImageStats($productId);
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resim istatistikleri alınırken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
}
