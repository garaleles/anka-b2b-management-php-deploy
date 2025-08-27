<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\User;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $categoryService
    ) {}

    /**
     * Display a listing of categories
     */
    public function index(Request $request): Response|JsonResponse
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'sortBy' => $request->string('sortBy')->value(),
            'sortOrder' => $request->string('sortOrder')->value(),
        ];

        // Sadece request'te varsa filtrele
        if ($request->has('isActive') && $request->get('isActive') !== '') {
            $filters['isActive'] = $request->boolean('isActive');
        }
        
        if ($request->has('limit') && $request->get('limit') > 0) {
            $filters['limit'] = $request->integer('limit');
        }
        
        if ($request->has('minOrder') && $request->get('minOrder') > 0) {
            $filters['minOrder'] = $request->integer('minOrder');
        }
        
        if ($request->has('maxOrder') && $request->get('maxOrder') > 0) {
            $filters['maxOrder'] = $request->integer('maxOrder');
        }
        
        if ($request->has('minProductCount') && $request->get('minProductCount') > 0) {
            $filters['minProductCount'] = $request->integer('minProductCount');
        }

        $categories = $this->categoryService->findAllWithFilters(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        if ($request->expectsJson()) {
            return response()->json($categories);
        }

        return Inertia::render('Admin/Categories', [
            'categories' => $categories,
            'filters' => $filters
        ]);
    }

    /**
     * Show the form for creating a new category
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('Categories/Create');
    }

    /**
     * Store a newly created category
     */
    public function store(CreateCategoryRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            $data['created_by_id'] = auth()->id();

            $imageFile = $request->hasFile('image') ? $request->file('image') : null;
            $category = $this->categoryService->create($data, $imageFile);

            if ($request->expectsJson()) {
                return response()->json($category, 201);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Kategori başarıyla oluşturuldu');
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
     * Display the specified category
     */
    public function show(string $id, Request $request): Response|JsonResponse
    {
        try {
            $category = $this->categoryService->findOne($id);

            if ($request->expectsJson()) {
                return response()->json($category);
            }

            return Inertia::render('Categories/Show', [
                'category' => $category
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit(string $id): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $category = $this->categoryService->findOne($id);

            return Inertia::render('Categories/Edit', [
                'category' => $category
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified category
     */
    public function update(string $id, UpdateCategoryRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $data = $request->validated();
            $data['updated_by_id'] = auth()->id();

            $imageFile = $request->hasFile('image') ? $request->file('image') : null;
            $category = $this->categoryService->update($id, $data, $imageFile);

            if ($request->expectsJson()) {
                return response()->json($category);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Kategori başarıyla güncellendi');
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
     * Remove the specified category
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->categoryService->remove($id);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Kategori başarıyla silindi']);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Kategori başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Search categories
     */
    public function search(Request $request): JsonResponse
    {
        $searchTerm = $request->string('q')->trim()->value();
        
        if (!$searchTerm || strlen($searchTerm) < 2) {
            return response()->json(['error' => 'Arama terimi en az 2 karakter olmalıdır'], 400);
        }

        $categories = $this->categoryService->searchCategories($searchTerm);
        return response()->json($categories);
    }

    /**
     * Get active categories count
     */
    public function getActiveCount(): JsonResponse
    {
        $count = $this->categoryService->getActiveCount();
        return response()->json(['count' => $count]);
    }

    /**
     * Find category by slug
     */
    public function findBySlug(string $slug, Request $request): Response|JsonResponse
    {
        try {
            $category = $this->categoryService->findBySlug($slug);

            if ($request->expectsJson()) {
                return response()->json($category);
            }

            return Inertia::render('Categories/Show', [
                'category' => $category
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Toggle category active status
     */
    public function toggleActive(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin toggle edebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $category = $this->categoryService->toggleActive($id);

            if ($request->expectsJson()) {
                return response()->json($category);
            }

            return redirect()->back()
                ->with('success', 'Kategori durumu başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update category order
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
            $category = $this->categoryService->updateOrder($id, $request->integer('order'));

            if ($request->expectsJson()) {
                return response()->json($category);
            }

            return redirect()->back()
                ->with('success', 'Kategori sırası başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }
}