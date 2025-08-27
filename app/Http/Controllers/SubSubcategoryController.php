<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSubSubcategoryRequest;
use App\Http\Requests\UpdateSubSubcategoryRequest;
use App\Models\User;
use App\Services\SubSubcategoryService;
use App\Services\CloudinaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class SubSubcategoryController extends Controller
{
    public function __construct(
        private SubSubcategoryService $subSubcategoryService,
        private CloudinaryService $cloudinaryService
    ) {}

    /**
     * Display a listing of sub-subcategories
     */
    public function index(Request $request): Response|JsonResponse
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'category_id' => $request->string('category_id')->value(),
            'subcategory_id' => $request->string('subcategory_id')->value(),
            'sortBy' => $request->string('sortBy')->value(),
            'sortOrder' => $request->string('sortOrder')->value(),
        ];

        // Sadece request'te varsa filtrele
        if ($request->has('isActive') && $request->get('isActive') !== '') {
            $filters['isActive'] = $request->boolean('isActive');
        }

        $subSubcategories = $this->subSubcategoryService->findAllWithFilters(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        // Tüm kategorileri ve alt kategorileri getir (dropdown için)
        $allCategories = \App\Models\Category::where('is_active', true)
            ->orderBy('name')
            ->select('id', 'name')
            ->get();

        $allSubcategories = \App\Models\Subcategory::with('category')
            ->where('is_active', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->select('id', 'name', 'category_id')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'subSubcategories' => $subSubcategories,
                'allCategories' => $allCategories,
                'allSubcategories' => $allSubcategories
            ]);
        }

        return Inertia::render('Admin/SubSubCategories', [
            'subSubcategories' => $subSubcategories,
            'filters' => $filters,
            'allCategories' => $allCategories,
            'allSubcategories' => $allSubcategories
        ]);
    }

    /**
     * Show the form for creating a new sub-subcategory
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('SubSubcategories/Create');
    }

    /**
     * Store a newly created sub-subcategory
     */
    public function store(CreateSubSubcategoryRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            $data['created_by_id'] = auth()->id();

            $imageFile = $request->hasFile('image') ? $request->file('image') : null;
            $subSubcategory = $this->subSubcategoryService->create($data, $imageFile);

            if ($request->expectsJson()) {
                return response()->json($subSubcategory, 201);
            }

            return redirect()->route('admin.alt-alt-kategoriler')
                ->with('success', 'Alt-alt kategori başarıyla oluşturuldu');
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
     * Display the specified sub-subcategory
     */
    public function show(string $id, Request $request): Response|JsonResponse
    {
        try {
            $subSubcategory = $this->subSubcategoryService->findOne($id);

            if ($request->expectsJson()) {
                return response()->json($subSubcategory);
            }

            return Inertia::render('SubSubcategories/Show', [
                'subSubcategory' => $subSubcategory
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified sub-subcategory
     */
    public function edit(string $id): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $subSubcategory = $this->subSubcategoryService->findOne($id);

            return Inertia::render('SubSubcategories/Edit', [
                'subSubcategory' => $subSubcategory
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified sub-subcategory
     */
    public function update(string $id, UpdateSubSubcategoryRequest $request): RedirectResponse|JsonResponse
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
            
            $subSubcategory = $this->subSubcategoryService->update($id, $data);

            if ($request->expectsJson()) {
                return response()->json($subSubcategory);
            }

            return redirect()->route('sub-subcategories.index')
                ->with('success', 'Alt-alt kategori başarıyla güncellendi');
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
     * Remove the specified sub-subcategory
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->subSubcategoryService->remove($id);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Alt-alt kategori başarıyla silindi']);
            }

            return redirect()->route('sub-subcategories.index')
                ->with('success', 'Alt-alt kategori başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Get sub-subcategories by subcategory
     */
    public function getBySubcategory(string $subcategoryId, Request $request): JsonResponse
    {
        try {
            $subSubcategories = $this->subSubcategoryService->findBySubcategory($subcategoryId);
            return response()->json($subSubcategories);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Toggle sub-subcategory active status
     */
    public function toggleActive(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin toggle edebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $subSubcategory = $this->subSubcategoryService->toggleActive($id);

            if ($request->expectsJson()) {
                return response()->json($subSubcategory);
            }

            return redirect()->back()
                ->with('success', 'Alt-alt kategori durumu başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }
}