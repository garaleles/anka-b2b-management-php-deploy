<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Models\User;
use App\Services\BrandService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class BrandController extends Controller
{
    public function __construct(
        private BrandService $brandService
    ) {}

    /**
     * Display a listing of brands
     */
    public function index(Request $request): Response|JsonResponse
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'status' => $request->string('status')->value(),
            'country' => $request->string('country')->trim()->value(),
            'page' => $request->integer('page', 1),
            'limit' => $request->integer('limit', 10),
            'sortBy' => $request->string('sortBy', 'created_at')->value(),
            'sortOrder' => $request->string('sortOrder', 'desc')->value(),
        ];

        $brands = $this->brandService->findAllWithFilters(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json($brands);
        }

        return Inertia::render('Admin/Brands', [
            'brands' => $brands,
            'filters' => $filters
        ]);
    }

    /**
     * Show the form for creating a new brand
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('Brands/Create');
    }

    /**
     * Store a newly created brand
     */
    public function store(CreateBrandRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            $data['created_by_id'] = auth()->id();

            $logoFile = $request->hasFile('logo') ? $request->file('logo') : null;
            $brand = $this->brandService->create($data, $logoFile);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Marka başarıyla oluşturuldu',
                    'data' => $brand->load(['createdBy', 'updatedBy'])
                ], 201);
            }

            return redirect()->route('brands.index')
                ->with('success', 'Marka başarıyla oluşturuldu');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified brand
     */
    public function show(string $id, Request $request): Response|JsonResponse
    {
        try {
            $brand = $this->brandService->findOne($id);

            if ($request->expectsJson()) {
                return response()->json($brand);
            }

            return Inertia::render('Brands/Show', [
                'brand' => $brand
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified brand
     */
    public function edit(string $id): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $brand = $this->brandService->findOne($id);

            return Inertia::render('Brands/Edit', [
                'brand' => $brand
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified brand
     */
    public function update(string $id, UpdateBrandRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            $data['updated_by_id'] = auth()->id();

            $logoFile = $request->hasFile('logo') ? $request->file('logo') : null;
            $brand = $this->brandService->update($id, $data, $logoFile);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Marka başarıyla güncellendi',
                    'data' => $brand->load(['createdBy', 'updatedBy'])
                ]);
            }

            return redirect()->route('brands.index')
                ->with('success', 'Marka başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified brand
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->brandService->remove($id);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Marka başarıyla silindi']);
            }

            return redirect()->route('brands.index')
                ->with('success', 'Marka başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Search brands
     */
    public function search(Request $request): JsonResponse
    {
        $searchTerm = $request->string('q')->trim()->value();
        
        if (!$searchTerm || strlen($searchTerm) < 2) {
            return response()->json(['error' => 'Arama terimi en az 2 karakter olmalıdır'], 400);
        }

        $brands = $this->brandService->searchBrands($searchTerm);
        return response()->json($brands);
    }

    /**
     * Get brands by country
     */
    public function getBrandsByCountry(string $country): JsonResponse
    {
        $brands = $this->brandService->getBrandsByCountry($country);
        return response()->json($brands);
    }

    /**
     * Get active brands count
     */
    public function getActiveCount(): JsonResponse
    {
        $count = $this->brandService->getActiveCount();
        return response()->json(['count' => $count]);
    }

    /**
     * Find brand by slug
     */
    public function findBySlug(string $slug, Request $request): Response|JsonResponse
    {
        try {
            $brand = $this->brandService->findBySlug($slug);

            if ($request->expectsJson()) {
                return response()->json($brand);
            }

            return Inertia::render('Brands/Show', [
                'brand' => $brand
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Toggle brand active status
     */
    public function toggleActive(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin toggle edebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $brand = $this->brandService->toggleActive($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'data' => $brand,
                    'message' => 'Marka durumu başarıyla güncellendi'
                ]);
            }

            return redirect()->back()
                ->with('success', 'Marka durumu başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update brand order
     */
    public function updateOrder(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin order güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'order' => 'required|integer|min:0'
        ], [
            'order.required' => 'Sıra numarası zorunludur',
            'order.integer' => 'Sıra numarası geçerli bir sayı olmalıdır',
            'order.min' => 'Sıra numarası 0 veya daha büyük olmalıdır'
        ]);

        try {
            $brand = $this->brandService->updateOrder($id, $request->integer('order'));

            if ($request->expectsJson()) {
                return response()->json($brand);
            }

            return redirect()->back()
                ->with('success', 'Marka sırası başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }
}