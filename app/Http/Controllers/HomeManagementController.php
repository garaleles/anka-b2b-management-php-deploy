<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateHomeCarouselItemRequest;
use App\Http\Requests\UpdateHomeCarouselItemRequest;
use App\Http\Requests\QueryHomeContentRequest;
use App\Models\HomeCarouselItem;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class HomeManagementController extends Controller
{
    /**
     * Display the home management index page
     */
    public function index(Request $request): Response|JsonResponse
    {
        try {
            $carouselItems = HomeCarouselItem::orderBy('order')->orderBy('created_at', 'desc')->get();

            $stats = [
                'total_carousel_items' => HomeCarouselItem::count(),
                'active_carousel_items' => HomeCarouselItem::where('is_active', true)->count(),
            ];

            $data = [
                'carouselItems' => $carouselItems,
                'stats' => $stats
            ];

            if ($request->expectsJson()) {
                return response()->json($data);
            }

            return Inertia::render('Admin/HomeManagement/Index', $data);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Veriler yüklenirken hata oluştu: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withErrors(['error' => 'Veriler yüklenirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    // Carousel Items Methods
    /**
     * Store a new carousel item
     */
    public function storeCarouselItem(CreateHomeCarouselItemRequest $request): JsonResponse|RedirectResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Bu işlem için yetkiniz bulunmamaktadır'], 403);
            }
            return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
        }

        try {
            $data = $request->validated();
            
            // Set order if not provided
            if (!isset($data['order'])) {
                $data['order'] = HomeCarouselItem::max('order') + 1;
            }
            
            // Set default active state
            if (!isset($data['is_active'])) {
                $data['is_active'] = true;
            }

            // Set default background color if not provided
            if (!isset($data['bg_color']) || empty($data['bg_color'])) {
                $data['bg_color'] = '#ffffff';
            }

            $carouselItem = HomeCarouselItem::create($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item başarıyla oluşturuldu',
                    'data' => $carouselItem,
                    '$toaster' => [
                        'type' => 'success',
                        'message' => 'Carousel item başarıyla oluşturuldu'
                    ]
                ], 201);
            }

            return redirect()->back()->with('success', 'Carousel item başarıyla oluşturuldu');

        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item oluşturulurken hata oluştu: ' . $e->getMessage()], 500);
            }
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Carousel item oluşturulurken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Upload image for carousel item
     */
    public function uploadCarouselItemImage(Request $request, $id, CloudinaryService $cloudinaryService): JsonResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlem için yetkiniz bulunmamaktadır'], 403);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048'
        ]);

        try {
            $carouselItem = HomeCarouselItem::findOrFail($id);
            
            // Delete old image if exists
            if ($carouselItem->image && isset($carouselItem->image['public_id'])) {
                $cloudinaryService->deleteFile($carouselItem->image['public_id']);
            }

            // Upload new image
            $uploadResult = $cloudinaryService->uploadFile(
                $request->file('image'),
                [
                    'folder' => 'home-carousel-items',
                    'transformation' => [
                        'width' => 1200,
                        'height' => 600,
                        'crop' => 'fill',
                        'quality' => 'auto'
                    ]
                ]
            );

            $carouselItem->update(['image' => $uploadResult]);

            return response()->json([
                'success' => true,
                'message' => 'Resim başarıyla yüklendi',
                'data' => $carouselItem->fresh(),
                '$toaster' => [
                    'type' => 'success',
                    'message' => 'Resim başarıyla yüklendi'
                ]
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Carousel item bulunamadı',
                '$toaster' => [
                    'type' => 'error',
                    'message' => 'Carousel item bulunamadı'
                ]
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Resim yüklenirken hata oluştu: ' . $e->getMessage(),
                '$toaster' => [
                    'type' => 'error',
                    'message' => 'Resim yüklenirken hata oluştu'
                ]
            ], 500);
        }
    }

    /**
     * Update carousel item
     */
    public function updateCarouselItem(UpdateHomeCarouselItemRequest $request, $id): JsonResponse|RedirectResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Bu işlem için yetkiniz bulunmamaktadır'], 403);
            }
            return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
        }

        try {
            $carouselItem = HomeCarouselItem::findOrFail($id);
            $data = $request->validated();

            $carouselItem->update($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item başarıyla güncellendi',
                    'data' => $carouselItem->fresh()
                ]);
            }

            return redirect()->back()->with('success', 'Carousel item başarıyla güncellendi');

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item bulunamadı'], 404);
            }
            return redirect()->back()->withErrors(['error' => 'Carousel item bulunamadı']);
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item güncellenirken hata oluştu: ' . $e->getMessage()], 500);
            }
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Carousel item güncellenirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle carousel item active status
     */
    public function toggleCarouselItem($id, Request $request): JsonResponse|RedirectResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Bu işlem için yetkiniz bulunmamaktadır'], 403);
            }
            return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
        }

        try {
            $carouselItem = HomeCarouselItem::findOrFail($id);
            $carouselItem->update(['is_active' => !$carouselItem->is_active]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item durumu başarıyla değiştirildi',
                    'data' => $carouselItem->fresh()
                ]);
            }

            return redirect()->back()->with('success', 'Carousel item durumu başarıyla değiştirildi');

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item bulunamadı'], 404);
            }
            return redirect()->back()->withErrors(['error' => 'Carousel item bulunamadı']);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item durumu değiştirilirken hata oluştu: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withErrors(['error' => 'Carousel item durumu değiştirilirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete carousel item
     */
    public function deleteCarouselItem($id, Request $request, CloudinaryService $cloudinaryService): JsonResponse|RedirectResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Bu işlem için yetkiniz bulunmamaktadır'], 403);
            }
            return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
        }

        try {
            $carouselItem = HomeCarouselItem::findOrFail($id);

            // Delete image from Cloudinary if exists
            if ($carouselItem->image && isset($carouselItem->image['public_id'])) {
                $cloudinaryService->deleteFile($carouselItem->image['public_id']);
            }

            $carouselItem->delete();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item başarıyla silindi'
                ]);
            }

            return redirect()->back()->with('success', 'Carousel item başarıyla silindi');

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item bulunamadı'], 404);
            }
            return redirect()->back()->withErrors(['error' => 'Carousel item bulunamadı']);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Carousel item silinirken hata oluştu: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withErrors(['error' => 'Carousel item silinirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Reorder carousel items
     */
    public function reorderCarouselItems(Request $request): JsonResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlem için yetkiniz bulunmamaktadır'], 403);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*' => 'required|string|exists:home_carousel_items,id'
        ]);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->items as $index => $itemId) {
                    HomeCarouselItem::where('id', $itemId)->update(['order' => $index + 1]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Carousel item sıralaması başarıyla güncellendi',
                '$toaster' => [
                    'type' => 'success',
                    'message' => 'Carousel item sıralaması başarıyla güncellendi'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Sıralama güncellenirken hata oluştu: ' . $e->getMessage(),
                '$toaster' => [
                    'type' => 'error',
                    'message' => 'Sıralama güncellenirken hata oluştu'
                ]
            ], 500);
        }
    }
}
