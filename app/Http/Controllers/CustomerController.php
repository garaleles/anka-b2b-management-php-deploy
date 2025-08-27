<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\User;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService
    ) {}

    /**
     * Display a listing of customers
     */
    public function index(Request $request): Response|JsonResponse
    {
        // Sadece admin görebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'type' => $request->string('type')->value(),
            'status' => $request->string('status')->value(),
            'page' => $request->integer('page', 1),
            'limit' => $request->integer('limit', 10),
            'sortBy' => $request->string('sortBy', 'created_at')->value(),
            'sortOrder' => $request->string('sortOrder', 'desc')->value(),
        ];

        $customers = $this->customerService->findAllWithFilters(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json($customers);
        }

        return Inertia::render('Admin/Customers', [
            'customers' => $customers,
            'filters' => $filters
        ]);
    }

    /**
     * Show the form for creating a new customer
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('Customers/Create');
    }

    /**
     * Store a newly created customer
     */
    public function store(CreateCustomerRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $customer = $this->customerService->create($request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Müşteri başarıyla oluşturuldu',
                    'data' => $customer
                ], 201);
            }

            return redirect()->route('admin.musteriler')
                ->with('success', 'Müşteri başarıyla oluşturuldu');
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => []
                ], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => []
                ], 404);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Customer creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Müşteri oluşturulurken bir hata oluştu: ' . $e->getMessage(),
                    'errors' => []
                ], 500);
            }
            return redirect()->back()
                ->withErrors(['error' => 'Müşteri oluşturulurken bir hata oluştu: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified customer
     */
    public function show(Request $request, string $id): Response|JsonResponse
    {
        // Sadece admin görebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $customer = $this->customerService->findOne($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $customer
                ]);
            }

            return Inertia::render('Customers/Show', [
                'customer' => $customer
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
     * Show the form for editing the specified customer
     */
    public function edit(string $id): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $customer = $this->customerService->findOne($id);

            return Inertia::render('Customers/Edit', [
                'customer' => $customer
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified customer
     */
    public function update(string $id, UpdateCustomerRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $customer = $this->customerService->update($id, $request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Müşteri başarıyla güncellendi',
                    'data' => $customer
                ]);
            }

            return redirect()->route('admin.musteriler')
                ->with('success', 'Müşteri başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }
            abort(404, $e->getMessage());
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified customer
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->customerService->delete($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Müşteri başarıyla silindi'
                ]);
            }

            return redirect()->route('admin.musteriler')
                ->with('success', 'Müşteri başarıyla silindi');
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
     * Toggle customer verified status
     */
    public function toggleVerified(string $id, Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin toggle edebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $customer = $this->customerService->toggleVerified($id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $customer,
                    'message' => 'Müşteri doğrulama durumu başarıyla güncellendi'
                ]);
            }

            return redirect()->back()
                ->with('success', 'Müşteri doğrulama durumu başarıyla güncellendi');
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
     * Send password reset email to customer
     */
    public function sendPasswordReset(string $id, Request $request): JsonResponse
    {
        // Sadece admin gönderebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->customerService->sendPasswordResetEmail($id);

            return response()->json([
                'success' => true,
                'message' => 'Şifre sıfırlama e-postası başarıyla gönderildi'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'E-posta gönderilirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Get customer statistics
     */
    public function getStats(): JsonResponse
    {
        // Sadece admin görebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $stats = $this->customerService->getStats();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İstatistikler alınırken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Get individual customer statistics
     */
    public function getCustomerStats(string $id): JsonResponse
    {
        try {
            $customer = User::where('role', User::ROLE_USER)->findOrFail($id);
            
            $stats = [
                'total_orders' => $customer->orders()->count(),
                'total_spent' => $customer->orders()->sum('total') ?? 0,
                'last_order_date' => $customer->orders()->latest()->first()?->created_at,
                'customer_since' => $customer->created_at,
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting customer stats', [
                'customer_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Müşteri istatistikleri alınırken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Search customers
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q', '');
            $limit = min((int) $request->get('limit', 10), 100);

            $customers = User::where('role', User::ROLE_USER)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%")
                      ->orWhere('phone', 'LIKE', "%{$query}%");
                })
                ->select('id', 'name', 'email', 'phone', 'is_verified')
                ->orderBy('name')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $customers
            ]);
        } catch (\Exception $e) {
            \Log::error('Customer search error', [
                'query' => $request->get('q'),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Müşteri arama sırasında bir hata oluştu'
            ], 500);
        }
    }
}
