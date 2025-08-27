<?php

namespace App\Http\Controllers;

use App\Services\OrdersService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Inertia\Inertia;
use Inertia\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response as HttpResponse;

class CustomerOrdersController extends Controller
{
    public function __construct(
        private OrdersService $ordersService
    ) {}

    /**
     * Display customer orders page
     */
    public function index(Request $request): Response
    {
        $userId = auth()->id();
        
        // Sayfalama parametreleri
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);
        $status = $request->get('status');
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        // Tüm filtreleri al
        $paymentMethod = $request->get('payment_method');
        $isPaid = $request->get('is_paid');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $minTotal = $request->get('min_total');
        $maxTotal = $request->get('max_total');

        // Siparişleri getir
        $orders = $this->ordersService->getCustomerOrders($userId, [
            'per_page' => $perPage,
            'page' => $page,
            'status' => $status,
            'search' => $search,
            'payment_method' => $paymentMethod,
            'is_paid' => $isPaid,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'min_total' => $minTotal,
            'max_total' => $maxTotal,
            'sort_by' => $sortBy,
            'sort_order' => $sortOrder,
        ]);

        // İstatistikler
        $stats = $this->ordersService->getCustomerOrderStats($userId);

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
            'stats' => $stats,
            'filters' => [
                'status' => $status,
                'search' => $search,
                'payment_method' => $paymentMethod,
                'is_paid' => $isPaid,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'min_total' => $minTotal,
                'max_total' => $maxTotal,
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder,
                'per_page' => $perPage,
            ],
            'statusOptions' => $this->getStatusOptions(),
        ]);
    }

    /**
     * Get order details
     */
    public function show(Request $request, string $orderId): JsonResponse|Response
    {
        try {
            $userId = auth()->id();
            $order = $this->ordersService->getCustomerOrderDetails($userId, $orderId);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $order
                ]);
            }

            return Inertia::render('Customer/OrderDetail', [
                'order' => $order
            ]);

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Cancel order
     */
    public function cancel(Request $request, string $orderId): JsonResponse
    {
        try {
            $userId = auth()->id();
            $order = $this->ordersService->cancelCustomerOrder($userId, $orderId);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla iptal edildi',
                'data' => $order
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get available status options
     */
    private function getStatusOptions(): array
    {
        return [
            'bekliyor' => 'Beklemede',
            'hazirlaniyor' => 'Hazırlanıyor',
            'kargolandi' => 'Kargolandı',
            'teslim_edildi' => 'Teslim Edildi',
            'iptal_edildi' => 'İptal Edildi',
        ];
    }

    /**
     * Export order as PDF
     */
    public function exportPdf(string $orderId): HttpResponse
    {
        try {
            $userId = auth()->id();
            $order = $this->ordersService->getCustomerOrderDetails($userId, $orderId);
            
            if (!$order) {
                abort(404, 'Sipariş bulunamadı');
            }

            // Kullanıcının discount rate'ini al
            $user = auth()->user();
            $customerDiscountRate = $user->discount_rate ?? 0;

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
}