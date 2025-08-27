<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Services\UnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class UnitController extends Controller
{
    public function __construct(
        private UnitService $unitService
    ) {}

    /**
     * Display a listing of units
     */
    public function index(Request $request): Response|JsonResponse
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'status' => $request->string('status')->value(),
            'page' => $request->integer('page', 1),
            'limit' => $request->integer('limit', 10),
            'sortBy' => $request->string('sortBy', 'created_at')->value(),
            'sortOrder' => $request->string('sortOrder', 'desc')->value(),
        ];

        $units = $this->unitService->findAll(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json($units);
        }

        return Inertia::render('Admin/Units', [
            'units' => $units,
            'filters' => $filters
        ]);
    }

    /**
     * Show the form for creating a new unit
     */
    public function create(): Response
    {
        $baseUnits = $this->unitService->getBaseUnits();
        
        return Inertia::render('Units/Create', [
            'baseUnits' => $baseUnits
        ]);
    }

    /**
     * Store a newly created unit
     */
    public function store(CreateUnitRequest $request): JsonResponse
    {
        try {
            \Log::info('Unit creation started', [
                'request_data' => $request->all(),
                'user_id' => auth()->id()
            ]);

            $data = $request->validated();
            
            // Authenticated user'ı created_by olarak ekle
            if (auth()->check()) {
                $data['created_by_id'] = auth()->id();
            }

            \Log::info('Unit data prepared for service', $data);

            $unit = $this->unitService->create($data);

            \Log::info('Unit created successfully', ['unit_id' => $unit->id]);

            return response()->json([
                'success' => true,
                'message' => 'Birim başarıyla oluşturuldu',
                'data' => $unit->load(['baseUnit', 'createdBy'])
            ], 201);

        } catch (InvalidArgumentException $e) {
            \Log::error('Unit creation failed - Invalid argument', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => []
            ], 409);

        } catch (ModelNotFoundException $e) {
            \Log::error('Unit creation failed - Model not found', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => []
            ], 404);

        } catch (\Exception $e) {
            \Log::error('Unit creation failed - General error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Birim oluşturulurken bir hata oluştu: ' . $e->getMessage(),
                'errors' => []
            ], 500);
        }
    }

    /**
     * Display the specified unit
     */
    public function show(Request $request, string $id): Response|JsonResponse
    {
        try {
            $unit = $this->unitService->findOne($id);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $unit
                ]);
            }

            return Inertia::render('Units/Show', [
                'unit' => $unit
            ]);

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            abort(404, $e->getMessage());
        }
    }

    /**
     * Display unit by slug
     */
    public function showBySlug(Request $request, string $slug): Response|JsonResponse
    {
        try {
            $unit = $this->unitService->findBySlug($slug);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $unit
                ]);
            }

            return Inertia::render('Units/Show', [
                'unit' => $unit
            ]);

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified unit
     */
    public function edit(string $id): Response
    {
        try {
            $unit = $this->unitService->findOne($id);
            $baseUnits = $this->unitService->getBaseUnits();

            return Inertia::render('Units/Edit', [
                'unit' => $unit,
                'baseUnits' => $baseUnits
            ]);

        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified unit
     */
    public function update(UpdateUnitRequest $request, string $id): JsonResponse
    {
        try {
            $data = $request->validated();
            
            // Authenticated user'ı updated_by olarak ekle
            if (auth()->check()) {
                $data['updated_by_id'] = auth()->id();
            }

            $unit = $this->unitService->update($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Birim başarıyla güncellendi',
                'data' => $unit
            ]);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 409);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Birim güncellenirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Remove the specified unit
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->unitService->remove($id);

            return response()->json([
                'success' => true,
                'message' => 'Birim başarıyla silindi'
            ], 204);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Birim silinirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Search units
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->string('q')->trim()->value();
        $limit = $request->integer('limit', 10);

        if (empty($query)) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $units = $this->unitService->search($query, $limit);

        return response()->json([
            'success' => true,
            'data' => $units
        ]);
    }

    /**
     * Get active units count
     */
    public function getActiveCount(): JsonResponse
    {
        $count = $this->unitService->getActiveCount();

        return response()->json([
            'success' => true,
            'data' => ['count' => $count]
        ]);
    }

    /**
     * Get base units only
     */
    public function getBaseUnits(): JsonResponse
    {
        $units = $this->unitService->getBaseUnits();

        return response()->json([
            'success' => true,
            'data' => $units
        ]);
    }

    /**
     * Get units by type
     */
    public function getUnitsByType(Request $request, string $type): JsonResponse
    {
        $units = $this->unitService->getUnitsByType($type);

        return response()->json([
            'success' => true,
            'data' => $units
        ]);
    }
}
