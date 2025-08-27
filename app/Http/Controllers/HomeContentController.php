<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateHomeCarouselItemRequest;
use App\Http\Requests\UpdateHomeCarouselItemRequest;
use App\Http\Requests\QueryHomeContentRequest;
use App\Services\HomeContentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class HomeContentController extends Controller
{
    protected HomeContentService $homeContentService;

    public function __construct(HomeContentService $homeContentService)
    {
        $this->homeContentService = $homeContentService;
    }

    /**
     * Get home page content (public endpoint)
     */
    public function getHomePageContent(Request $request)
    {
        try {
            $result = $this->homeContentService->getHomePageContent();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return Inertia::render('Home/Content', [
                'content' => $result
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Carousel Items endpoints
    /**
     * Create a new carousel item (Admin only)
     */
    public function createCarouselItem(CreateHomeCarouselItemRequest $request)
    {
        try {
            // Admin kontrolü
            if (!Auth::user()->isAdmin()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
            }

            $data = $request->validated();
            $carouselItem = $this->homeContentService->createCarouselItem($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item başarıyla oluşturuldu',
                    'data' => $carouselItem
                ], 201);
            }

            return redirect()->route('home-content.carousel-items.show', $carouselItem->id)
                ->with('success', 'Carousel item başarıyla oluşturuldu');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get all carousel items
     */
    public function findAllCarouselItems(QueryHomeContentRequest $request)
    {
        try {
            $filters = $request->validated();
            $carouselItems = $this->homeContentService->findAllCarouselItems($filters);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $carouselItems
                ]);
            }

            return Inertia::render('HomeContent/CarouselItems/Index', [
                'carouselItems' => $carouselItems,
                'filters' => $filters
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get active carousel items
     */
    public function findActiveCarouselItems(Request $request)
    {
        try {
            $carouselItems = $this->homeContentService->findActiveCarouselItems();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $carouselItems
                ]);
            }

            return Inertia::render('HomeContent/CarouselItems/Active', [
                'carouselItems' => $carouselItems
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get single carousel item
     */
    public function findOneCarouselItem(string $id, Request $request)
    {
        try {
            $carouselItem = $this->homeContentService->findOneCarouselItem($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $carouselItem
                ]);
            }

            return Inertia::render('HomeContent/CarouselItems/Show', [
                'carouselItem' => $carouselItem
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update carousel item (Admin only)
     */
    public function updateCarouselItem(string $id, UpdateHomeCarouselItemRequest $request)
    {
        try {
            // Admin kontrolü
            if (!Auth::user()->isAdmin()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
            }

            $data = $request->validated();
            $carouselItem = $this->homeContentService->updateCarouselItem($id, $data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item başarıyla güncellendi',
                    'data' => $carouselItem
                ]);
            }

            return redirect()->route('home-content.carousel-items.show', $carouselItem->id)
                ->with('success', 'Carousel item başarıyla güncellendi');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Toggle carousel item active status (Admin only)
     */
    public function toggleCarouselItemActive(string $id, Request $request)
    {
        try {
            // Admin kontrolü
            if (!Auth::user()->isAdmin()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
            }

            $carouselItem = $this->homeContentService->toggleCarouselItemActive($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item durumu başarıyla değiştirildi',
                    'data' => $carouselItem
                ]);
            }

            return redirect()->back()->with('success', 'Carousel item durumu başarıyla değiştirildi');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove carousel item (Admin only)
     */
    public function removeCarouselItem(string $id, Request $request)
    {
        try {
            // Admin kontrolü
            if (!Auth::user()->isAdmin()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
            }

            $this->homeContentService->removeCarouselItem($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Carousel item başarıyla silindi'
                ]);
            }

            return redirect()->route('home-content.carousel-items.index')
                ->with('success', 'Carousel item başarıyla silindi');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get home content statistics (Admin only)
     */
    public function getHomeContentStats(Request $request)
    {
        try {
            // Admin kontrolü
            if (!Auth::user()->isAdmin()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu işlem için yetkiniz bulunmamaktadır'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Bu işlem için yetkiniz bulunmamaktadır']);
            }

            $stats = $this->homeContentService->getHomeContentStats();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $stats
                ]);
            }

            return Inertia::render('HomeContent/Stats', [
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
