<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSubcategoryRequest;
use App\Http\Requests\UpdateSubcategoryRequest;
use App\Models\User;
use App\Services\SubcategoryService;
use App\Services\CloudinaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Exception;
use Inertia\Inertia;
use Inertia\Response;

class SubcategoryController extends Controller
{
    public function __construct(
        private SubcategoryService $subcategoryService,
        private CloudinaryService $cloudinaryService
    ) {}

    /**
     * Display a listing of subcategories
     */
    public function index(Request $request): Response|JsonResponse
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'category_id' => $request->string('category_id')->value(),
            'sortBy' => $request->string('sortBy')->value(),
            'sortOrder' => $request->string('sortOrder')->value(),
        ];

        // Sadece request'te varsa filtrele
        if ($request->has('isActive') && $request->get('isActive') !== '') {
            $filters['isActive'] = $request->boolean('isActive');
        }

        $subcategories = $this->subcategoryService->findAllWithFilters(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        // Tüm kategorileri getir (dropdown için)
        $allCategories = \App\Models\Category::where('is_active', true)
            ->orderBy('name')
            ->select('id', 'name')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'subcategories' => $subcategories,
                'allCategories' => $allCategories
            ]);
        }

        return Inertia::render('Admin/SubCategories', [
            'subcategories' => $subcategories,
            'filters' => $filters,
            'allCategories' => $allCategories
        ]);
    }

    /**
     * Show the form for creating a new subcategory
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('Subcategories/Create');
    }

    /**
     * Store a newly created subcategory
     */
    public function store(CreateSubcategoryRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            $data['created_by_id'] = auth()->id();

            $imageFile = $request->hasFile('image') ? $request->file('image') : null;
            $subcategory = $this->subcategoryService->create($data, $imageFile);

            if ($request->expectsJson()) {
                return response()->json($subcategory, 201);
            }

            return redirect()->route('admin.alt-kategoriler')
                ->with('success', 'Alt kategori başarıyla oluşturuldu');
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
     * Display the specified subcategory
     */
    public function show(string $id, Request $request): Response|JsonResponse
    {
        try {
            $subcategory = $this->subcategoryService->findOne($id);

            if ($request->expectsJson()) {
                return response()->json($subcategory);
            }

            return Inertia::render('Subcategories/Show', [
                'subcategory' => $subcategory
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified subcategory
     */
    public function edit(string $id): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $subcategory = $this->subcategoryService->findOne($id);

            return Inertia::render('Subcategories/Edit', [
                'subcategory' => $subcategory
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified subcategory
     */
    public function update(string $id, UpdateSubcategoryRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            
            // Handle image upload if new image is provided
            $imageFile = $request->hasFile('image') ? $request->file('image') : null;
            if ($imageFile) {
                $uploadResult = $this->cloudinaryService->uploadCategoryImage($imageFile, $data['name']);
                $data['image'] = [
                    'url' => $uploadResult['secure_url'],
                    'public_id' => $uploadResult['public_id']
                ];
            }
            
            $subcategory = $this->subcategoryService->update($id, $data);

            if ($request->expectsJson()) {
                return response()->json($subcategory);
            }

            return redirect()->route('subcategories.index')
                ->with('success', 'Alt kategori başarıyla güncellendi');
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
     * Remove the specified subcategory
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->subcategoryService->remove($id);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Alt kategori başarıyla silindi']);
            }

            return redirect()->route('subcategories.index')
                ->with('success', 'Alt kategori başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Get subcategories by category
     */
    public function getByCategory(string $categoryId, Request $request): JsonResponse
    {
        try {
            $subcategories = $this->subcategoryService->findByCategory($categoryId);
            return response()->json($subcategories);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Toggle subcategory active status
     */
    public function toggleActive(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin toggle edebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $subcategory = $this->subcategoryService->toggleActive($id);

            if ($request->expectsJson()) {
                return response()->json($subcategory);
            }

            return redirect()->back()
                ->with('success', 'Alt kategori durumu başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }
}