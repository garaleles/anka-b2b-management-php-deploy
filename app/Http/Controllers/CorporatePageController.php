<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCorporatePageRequest;
use App\Http\Requests\UpdateCorporatePageRequest;
use App\Models\User;
use App\Services\CorporatePageService;
use App\Enums\CorporatePageType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Inertia\Inertia;
use Inertia\Response;

class CorporatePageController extends Controller
{
    public function __construct(
        private CorporatePageService $corporatePageService
    ) {}

    /**
     * Display a listing of corporate pages
     */
    public function index(Request $request): Response|JsonResponse
    {
        // Admin ve User görebilir
        if (!in_array(auth()->user()->role, [User::ROLE_ADMIN, User::ROLE_USER])) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $corporatePages = $this->corporatePageService->findAll();

        if ($request->expectsJson()) {
            return response()->json($corporatePages);
        }

        return Inertia::render('Admin/Settings/CorporatePages', [
            'corporatePages' => $corporatePages
        ]);
    }

    /**
     * Show the form for creating a new corporate page
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('Admin/Settings/CorporatePages/Create', [
            'pageTypes' => collect(CorporatePageType::cases())->map(function ($type) {
                return [
                    'value' => $type->value,
                    'label' => $type->getDisplayName(),
                ];
            })
        ]);
    }

    /**
     * Store a newly created corporate page
     */
    public function store(CreateCorporatePageRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $corporatePage = $this->corporatePageService->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json($corporatePage, 201);
        }

        return redirect()->route('corporate-pages.index')
            ->with('success', 'Kurumsal sayfa başarıyla oluşturuldu');
    }

    /**
     * Display the specified corporate page
     */
    public function show(string $id, Request $request): Response|JsonResponse
    {
        // Admin ve User görebilir
        if (!in_array(auth()->user()->role, [User::ROLE_ADMIN, User::ROLE_USER])) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $corporatePage = $this->corporatePageService->findOne($id);

            if ($request->expectsJson()) {
                return response()->json($corporatePage);
            }

            return Inertia::render('Admin/Settings/CorporatePages/Show', [
                'corporatePage' => $corporatePage
            ]);
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified corporate page
     */
    public function edit(string $id): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $corporatePage = $this->corporatePageService->findOne($id);

            return Inertia::render('Admin/Settings/CorporatePages/Edit', [
                'corporatePage' => $corporatePage,
                'pageTypes' => collect(CorporatePageType::cases())->map(function ($type) {
                    return [
                        'value' => $type->value,
                        'label' => $type->getDisplayName(),
                    ];
                })
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified corporate page
     */
    public function update(string $id, UpdateCorporatePageRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $corporatePage = $this->corporatePageService->update($id, $request->validated());

            if ($request->expectsJson()) {
                return response()->json($corporatePage);
            }

            return redirect()->route('corporate-pages.index')
                ->with('success', 'Kurumsal sayfa başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Remove the specified corporate page
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->corporatePageService->remove($id);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Kurumsal sayfa başarıyla silindi'], 200);
            }

            return redirect()->route('corporate-pages.index')
                ->with('success', 'Kurumsal sayfa başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Get page types for forms
     */
    public function getPageTypes(): JsonResponse
    {
        $pageTypes = collect(CorporatePageType::cases())->map(function ($type) {
            return [
                'value' => $type->value,
                'label' => $type->getDisplayName(),
            ];
        });

        return response()->json($pageTypes);
    }

    /**
     * Create default corporate pages
     */
    public function createDefaultPages(Request $request): JsonResponse|RedirectResponse
    {
        // Sadece admin initialize edebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $createdPages = $this->corporatePageService->createDefaultPages();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => count($createdPages) . ' varsayılan sayfa oluşturuldu',
                    'created_pages' => $createdPages
                ]);
            }

            return redirect()->route('corporate-pages.index')
                ->with('success', count($createdPages) . ' varsayılan kurumsal sayfa oluşturuldu');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Varsayılan sayfalar oluşturulurken hata oluştu'], 500);
            }

            return redirect()->route('corporate-pages.index')
                ->with('error', 'Varsayılan sayfalar oluşturulurken hata oluştu');
        }
    }

    /**
     * Get active corporate pages (Public)
     */
    public function findActive(Request $request): JsonResponse
    {
        $corporatePages = $this->corporatePageService->findActive();
        return response()->json($corporatePages);
    }
}

