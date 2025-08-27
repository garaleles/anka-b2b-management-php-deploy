<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\CreateRefundRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Services\OrdersService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Exception;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;

class OrdersController extends Controller
{
    public function __construct(
        private OrdersService $ordersService
    ) {}

    /**
     * Display a listing of orders.
     */
    public function index(Request $request): JsonResponse|Response
    {
        try {
            $filters = $request->only([
                'status', 'is_paid', 'is_delivered', 'payment_method',
                'order_number', 'user_id', 'date_from', 'date_to',
                'min_total', 'max_total', 'search'
            ]);

            $sortOptions = [
                'sort_by' => $request->get('sort_by', 'created_at'),
                'sort_order' => $request->get('sort_order', 'desc'),
            ];

            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 10);

            $result = $this->ordersService->findAll($filters, $sortOptions, $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result['data'],
                    'pagination' => [
                        'total' => $result['total'],
                        'current_page' => $result['current_page'],
                        'per_page' => $result['per_page'],
                        'last_page' => $result['last_page'],
                    ],
                ]);
            }

            // Bu controller artık sadece customer/API routes için kullanılıyor
            return Inertia::render('Orders/Index', [
                'orders' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'current_page' => $result['current_page'],
                    'per_page' => $result['per_page'],
                    'last_page' => $result['last_page'],
                ],
                'filters' => $filters,
            ]);
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siparişler yüklenirken hata oluştu: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['error' => 'Siparişler yüklenirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Display user's orders.
     */
    public function userOrders(Request $request): JsonResponse|Response
    {
        try {
            $userId = Auth::id();
            
            $filters = $request->only(['status', 'is_paid', 'is_delivered', 'date_from', 'date_to']);
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 10);

            $result = $this->ordersService->findByUserId($userId, $filters, $page, $limit);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $result['data'],
                    'pagination' => [
                        'total' => $result['total'],
                        'current_page' => $result['current_page'],
                        'per_page' => $result['per_page'],
                        'last_page' => $result['last_page'],
                    ],
                ]);
            }

            return Inertia::render('Orders/UserOrders', [
                'orders' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'current_page' => $result['current_page'],
                    'per_page' => $result['per_page'],
                    'last_page' => $result['last_page'],
                ],
                'filters' => $filters,
            ]);
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siparişleriniz yüklenirken hata oluştu: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['error' => 'Siparişleriniz yüklenirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Store a newly created order.
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        try {
            $userId = Auth::id();
            $order = $this->ordersService->create($request->validated(), $userId);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla oluşturuldu',
                'data' => $order,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, string $id): JsonResponse|Response
    {
        try {
            $order = $this->ordersService->findById($id);

            if (!$order) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sipariş bulunamadı',
                    ], 404);
                }

                return back()->withErrors(['error' => 'Sipariş bulunamadı']);
            }

            // Check authorization - users can only see their own orders
            if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bu siparişi görüntüleme yetkiniz yok',
                    ], 403);
                }

                return back()->withErrors(['error' => 'Bu siparişi görüntüleme yetkiniz yok']);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $order,
                ]);
            }

            return Inertia::render('Orders/Show', [
                'order' => $order,
            ]);
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş yüklenirken hata oluştu: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['error' => 'Sipariş yüklenirken hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Update the specified order (Admin only).
     */
    public function update(UpdateOrderRequest $request, string $id): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $order = $this->ordersService->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla güncellendi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark order as paid (Admin only).
     */
    public function markAsPaid(Request $request, string $id): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $order = $this->ordersService->markAsPaid($id);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş ödendi olarak işaretlendi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark order as delivered (Admin only).
     */
    public function markAsDelivered(Request $request, string $id): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $order = $this->ordersService->markAsDelivered($id);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş teslim edildi olarak işaretlendi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel order.
     */
    public function cancel(Request $request, string $id): JsonResponse
    {
        try {
            $order = $this->ordersService->findById($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı',
                ], 404);
            }

            // Check authorization - users can only cancel their own orders, admins can cancel any
            if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu siparişi iptal etme yetkiniz yok',
                ], 403);
            }

            $reason = $request->get('reason');
            $order = $this->ordersService->cancel($id, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla iptal edildi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş iptal edilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Return order (full return).
     */
    public function returnOrder(Request $request, string $id): JsonResponse
    {
        try {
            $order = $this->ordersService->findById($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı',
                ], 404);
            }

            // Check authorization - users can only return their own orders, admins can return any
            if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu siparişi iade etme yetkiniz yok',
                ], 403);
            }

            $reason = $request->get('reason');
            $order = $this->ordersService->returnOrder($id, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla iade edildi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş iade edilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Partial return of order items.
     */
    public function partialReturn(Request $request, string $id): JsonResponse
    {
        try {
            $order = $this->ordersService->findById($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı',
                ], 404);
            }

            // Check authorization - users can only return their own orders, admins can return any
            if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu siparişi iade etme yetkiniz yok',
                ], 403);
            }

            $request->validate([
                'return_items' => 'required|array|min:1',
                'return_items.*.order_item_id' => 'required|uuid',
                'return_items.*.quantity' => 'required|integer|min:1',
                'reason' => 'sometimes|string',
            ]);

            $returnItems = $request->get('return_items');
            $reason = $request->get('reason');

            $order = $this->ordersService->partialReturn($id, $returnItems, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş kısmi iade edildi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş iade edilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create refund transaction (Admin only).
     */
    public function createRefund(CreateRefundRequest $request, string $id): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $refund = $this->ordersService->createRefund($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'İade işlemi başarıyla oluşturuldu',
                'data' => $refund,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İade işlemi oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Soft delete order (Admin only).
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $reason = $request->get('reason');
            $order = $this->ordersService->softDelete($id, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla silindi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Restore soft deleted order (Admin only).
     */
    public function restore(Request $request, string $id): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $order = $this->ordersService->restore($id);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla geri yüklendi',
                'data' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş geri yüklenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate PDF for order.
     */
    public function generatePDF(Request $request, string $id): JsonResponse
    {
        try {
            $order = $this->ordersService->findById($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı',
                ], 404);
            }

            // Check authorization - users can only generate PDF for their own orders, admins can generate for any
            if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu sipariş için PDF oluşturma yetkiniz yok',
                ], 403);
            }

            $pdfPath = $this->ordersService->generatePDF($id);

            return response()->json([
                'success' => true,
                'message' => 'PDF başarıyla oluşturuldu',
                'data' => [
                    'pdf_path' => $pdfPath,
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'PDF oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get order statistics (Admin only).
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            if (!Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için yetkiniz yok',
                ], 403);
            }

            $statistics = $this->ordersService->getStatistics();

            return response()->json([
                'success' => true,
                'data' => $statistics,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İstatistikler yüklenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export order as PDF (Admin)
     */
    public function exportPdf(string $orderId): HttpResponse
    {
        try {
            $order = $this->ordersService->findById($orderId);
            
            if (!$order) {
                abort(404, 'Sipariş bulunamadı');
            }

            // CompanyInfo'yu al
            $companyInfo = \App\Models\CompanyInfo::getInstance();

            // Logo'yu cache'le
            $logoBase64 = null;
            if ($companyInfo->logo_url) {
                $cacheKey = 'company_logo_base64_' . md5($companyInfo->logo_url);
                $logoBase64 = \Cache::remember($cacheKey, 3600, function() use ($companyInfo) {
                    try {
                        $logoContent = file_get_contents($companyInfo->logo_url);
                        return $logoContent ? base64_encode($logoContent) : null;
                    } catch (\Exception $e) {
                        return null;
                    }
                });
            }

            // Müşterinin discount rate'ini al
            $customerDiscountRate = $order->user->discount_rate ?? 0;

            // PDF için sipariş verilerini hazırla
            $data = [
                'order' => $order,
                'companyInfo' => $companyInfo,
                'logoBase64' => $logoBase64,
                'customerDiscountRate' => $customerDiscountRate,
                'statusText' => $this->getStatusText($order->status),
                'paymentMethodText' => $this->getPaymentMethodText($order->payment_method),
            ];

            // PDF oluştur
            $pdf = Pdf::loadView('orders.pdf', $data);
            $pdf->setPaper('A4', 'portrait');

            // PDF'i indir
            return $pdf->download("siparis-{$order->order_number}.pdf");

        } catch (ModelNotFoundException $e) {
            abort(404, 'Sipariş bulunamadı');
        } catch (\Exception $e) {
            abort(500, 'PDF oluşturulurken bir hata oluştu');
        }
    }

    /**
     * Get status text
     */
    private function getStatusText(string $status): string
    {
        return match($status) {
            'bekliyor' => 'Beklemede',
            'hazirlaniyor' => 'Hazırlanıyor',
            'kargolandi' => 'Kargolandı',
            'teslim_edildi' => 'Teslim Edildi',
            'iptal_edildi' => 'İptal Edildi',
            'iade_edildi' => 'İade Edildi',
            'kismi_iade' => 'Kısmi İade',
            default => $status
        };
    }

    /**
     * Get payment method text
     */
    private function getPaymentMethodText(string $method): string
    {
        return match($method) {
            'cari_hesap' => 'Cari Hesap',
            'havale' => 'Banka Transferi',
            'kredi_karti' => 'Kredi Kartı',
            default => $method
        };
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, string $orderId): JsonResponse
    {
        try {
            Log::info('OrdersController updateStatus başlıyor', ['order_id' => $orderId, 'request_data' => $request->all()]);
            
            $request->validate([
                'status' => 'required|string|in:bekliyor,hazirlaniyor,kargolandi,teslim_edildi,iptal_edildi,iade_edildi,kismi_iade'
            ]);

            Log::info('Validation geçti', ['order_id' => $orderId, 'status' => $request->status]);

            $order = $this->ordersService->findById($orderId);
            if (!$order) {
                Log::error('OrdersController: Sipariş bulunamadı', ['order_id' => $orderId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı'
                ], 404);
            }

            Log::info('OrdersController: Sipariş bulundu, service çağrılıyor', ['order_id' => $orderId]);
            
            $this->ordersService->updateStatus($orderId, $request->status);

            Log::info('OrdersController: updateStatus tamamlandı', ['order_id' => $orderId]);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş durumu güncellendi'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('OrdersController: Validation hatası', ['order_id' => $orderId, 'errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz veri: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('OrdersController: updateStatus hatası', ['order_id' => $orderId, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Durum güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Request $request, string $orderId): JsonResponse
    {
        try {
            $request->validate([
                'is_paid' => 'required|boolean'
            ]);

            $order = $this->ordersService->findById($orderId);
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı'
                ], 404);
            }

            $this->ordersService->updatePaymentStatus($orderId, $request->is_paid);

            return response()->json([
                'success' => true,
                'message' => 'Ödeme durumu güncellendi'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ödeme durumu güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel order
     */
    public function cancelOrder(string $orderId): JsonResponse
    {
        try {
            $order = $this->ordersService->findById($orderId);
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı'
                ], 404);
            }

            $this->ordersService->updateStatus($orderId, 'iptal_edildi');

            return response()->json([
                'success' => true,
                'message' => 'Sipariş iptal edildi'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş iptal edilirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete order (Sadece iptal edilmiş siparişler)
     */
    public function deleteOrder(string $orderId): JsonResponse
    {
        try {
            $order = $this->ordersService->findById($orderId);
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sipariş bulunamadı'
                ], 404);
            }

            // Güvenlik kontrolü: Sadece iptal edilmiş siparişler silinebilir
            if ($order->status !== 'iptal_edildi') {
                return response()->json([
                    'success' => false,
                    'message' => 'Sadece iptal edilmiş siparişler silinebilir!'
                ], 400);
            }

            $this->ordersService->delete($orderId);

            Log::info('İptal edilmiş sipariş silindi', ['order_id' => $orderId, 'order_number' => $order->order_number]);

            return response()->json([
                'success' => true,
                'message' => 'İptal edilmiş sipariş başarıyla silindi'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş silinirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
}
