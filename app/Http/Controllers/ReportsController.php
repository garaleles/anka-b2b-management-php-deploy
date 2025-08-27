<?php

namespace App\Http\Controllers;

use App\Services\ReportsService;
use App\Http\Requests\ReportFilterRequest;
use App\Exports\SalesReportExport;
use App\Exports\ProductsReportExport;
use App\Exports\CustomersReportExport;
use App\Exports\RevenueReportExport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Inertia\Inertia;
use Inertia\Response;

class ReportsController extends Controller
{
    public function __construct(
        private ReportsService $reportsService
    ) {}

    /**
     * Get sales report
     */
    public function getSalesReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getSalesReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Satış raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Sales report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Satış raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get products report
     */
    public function getProductsReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getProductsReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Ürün raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Products report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ürün raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get customers report
     */
    public function getCustomersReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getCustomersReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Müşteri raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Customers report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Müşteri raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get order status report
     */
    public function getOrderStatusReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getOrderStatusReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş durum raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Order status report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Sipariş durum raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get revenue report
     */
    public function getRevenueReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getRevenueReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Gelir raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Revenue report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gelir raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get categories report
     */
    public function getCategoriesReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getCategoriesReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Kategori raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Categories report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Kategori raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get brands report
     */
    public function getBrandsReport(ReportFilterRequest $request): JsonResponse
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getBrandsReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Marka raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Brands report error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Marka raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get monthly comparison
     */
    public function getMonthlyComparison(): JsonResponse
    {
        try {
            $data = $this->reportsService->getMonthlyComparison();

            return response()->json([
                'success' => true,
                'message' => 'Aylık karşılaştırma raporu başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Monthly comparison error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Aylık karşılaştırma raporu alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Web Routes (Inertia.js için)

    /**
     * Show reports dashboard
     */
    public function index(): Response
    {
        try {
            // Get default dashboard data (monthly)
            $start = \Carbon\Carbon::now()->startOfMonth();
            $end = \Carbon\Carbon::now()->endOfMonth();
            $dateRange = ['start' => $start, 'end' => $end];

            $dashboardData = [
                'sales' => $this->reportsService->getSalesReport($dateRange)[0] ?? null,
                'monthlyComparison' => $this->reportsService->getMonthlyComparison(),
                'orderStatus' => $this->reportsService->getOrderStatusReport($dateRange),
                'topProducts' => array_slice($this->reportsService->getProductsReport($dateRange), 0, 5),
                'topCustomers' => $this->reportsService->getCustomersReport($dateRange)['topCustomers'] ?? [],
                'categories' => array_slice($this->reportsService->getCategoriesReport($dateRange), 0, 5),
                'brands' => array_slice($this->reportsService->getBrandsReport($dateRange), 0, 5),
            ];

            return Inertia::render('Admin/Reports', [
                'dashboardData' => $dashboardData
            ]);
        } catch (\Exception $e) {
            Log::error('Reports dashboard error: ' . $e->getMessage());
            return Inertia::render('Admin/Reports', [
                'dashboardData' => null,
                'error' => 'Dashboard verileri yüklenirken hata oluştu.'
            ]);
        }
    }

    /**
     * Show sales report page
     */
    public function salesReportPage(): Response
    {
        return Inertia::render('Reports/Sales');
    }

    /**
     * Show products report page
     */
    public function productsReportPage(): Response
    {
        return Inertia::render('Reports/Products');
    }

    /**
     * Show customers report page
     */
    public function customersReportPage(): Response
    {
        return Inertia::render('Reports/Customers');
    }

    /**
     * Show order status report page
     */
    public function orderStatusReportPage(): Response
    {
        return Inertia::render('Reports/OrderStatus');
    }

    /**
     * Show revenue report page
     */
    public function revenueReportPage(): Response
    {
        return Inertia::render('Reports/Revenue');
    }

    /**
     * Show categories report page
     */
    public function categoriesReportPage(): Response
    {
        return Inertia::render('Reports/Categories');
    }

    /**
     * Show brands report page
     */
    public function brandsReportPage(): Response
    {
        return Inertia::render('Reports/Brands');
    }

    /**
     * Show monthly comparison page
     */
    public function monthlyComparisonPage(): Response
    {
        return Inertia::render('Reports/MonthlyComparison');
    }

    /**
     * Get all reports data for dashboard
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        try {
            // Default to monthly period - Skip ReportFilterRequest validation for now
            $period = $request->get('period', 'monthly');
            
            // Simple date range calculation
            switch ($period) {
                case 'daily':
                    $start = \Carbon\Carbon::today();
                    $end = \Carbon\Carbon::today()->endOfDay();
                    break;
                case 'weekly':
                    $start = \Carbon\Carbon::now()->startOfWeek();
                    $end = \Carbon\Carbon::now()->endOfWeek();
                    break;
                case 'yearly':
                    $start = \Carbon\Carbon::now()->startOfYear();
                    $end = \Carbon\Carbon::now()->endOfYear();
                    break;
                case 'custom':
                    $start = $request->get('startDate') ? \Carbon\Carbon::parse($request->get('startDate'))->startOfDay() : \Carbon\Carbon::now()->startOfMonth();
                    $end = $request->get('endDate') ? \Carbon\Carbon::parse($request->get('endDate'))->endOfDay() : \Carbon\Carbon::now()->endOfMonth();
                    break;
                default: // monthly
                    $start = \Carbon\Carbon::now()->startOfMonth();
                    $end = \Carbon\Carbon::now()->endOfMonth();
                    break;
            }
            
            $dateRange = ['start' => $start, 'end' => $end];

            $data = [
                'sales' => $this->reportsService->getSalesReport($dateRange)[0] ?? null,
                'monthlyComparison' => $this->reportsService->getMonthlyComparison(),
                'orderStatus' => $this->reportsService->getOrderStatusReport($dateRange),
                'topProducts' => array_slice($this->reportsService->getProductsReport($dateRange), 0, 5),
                'topCustomers' => $this->reportsService->getCustomersReport($dateRange)['topCustomers'] ?? [],
                'categories' => array_slice($this->reportsService->getCategoriesReport($dateRange), 0, 5),
                'brands' => array_slice($this->reportsService->getBrandsReport($dateRange), 0, 5),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Dashboard verileri başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Dashboard data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Dashboard verileri alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sales data for AJAX requests
     */
    public function getSalesData(Request $request): JsonResponse
    {
        try {
            $start = \Carbon\Carbon::now()->startOfMonth();
            $end = \Carbon\Carbon::now()->endOfMonth();
            $dateRange = ['start' => $start, 'end' => $end];

            $data = $this->reportsService->getSalesReport($dateRange);
            
            // Add trend data (last 12 months)
            $trendData = [];
            for ($i = 11; $i >= 0; $i--) {
                $monthStart = \Carbon\Carbon::now()->subMonths($i)->startOfMonth();
                $monthEnd = \Carbon\Carbon::now()->subMonths($i)->endOfMonth();
                $monthRange = ['start' => $monthStart, 'end' => $monthEnd];
                $monthData = $this->reportsService->getSalesReport($monthRange)[0];
                
                $trendData[] = [
                    'month' => $monthStart->format('M Y'),
                    'revenue' => $monthData['totalRevenue'] ?? 0,
                    'orders' => $monthData['totalSales'] ?? 0
                ];
            }
            
            if (isset($data[0])) {
                $data[0]['trendData'] = $trendData;
            }

            return response()->json([
                'success' => true,
                'message' => 'Satış verileri başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Sales data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Satış verileri alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get products data for AJAX requests
     */
    public function getProductsData(Request $request): JsonResponse
    {
        try {
            $start = \Carbon\Carbon::now()->startOfMonth();
            $end = \Carbon\Carbon::now()->endOfMonth();
            $dateRange = ['start' => $start, 'end' => $end];

            $data = $this->reportsService->getProductsReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Ürün verileri başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Products data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ürün verileri alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get customers data for AJAX requests
     */
    public function getCustomersData(Request $request): JsonResponse
    {
        try {
            $start = \Carbon\Carbon::now()->startOfMonth();
            $end = \Carbon\Carbon::now()->endOfMonth();
            $dateRange = ['start' => $start, 'end' => $end];

            $data = $this->reportsService->getCustomersReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Müşteri verileri başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Customers data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Müşteri verileri alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get order status data for AJAX requests
     */
    public function getOrderStatusData(Request $request): JsonResponse
    {
        try {
            $start = \Carbon\Carbon::now()->startOfMonth();
            $end = \Carbon\Carbon::now()->endOfMonth();
            $dateRange = ['start' => $start, 'end' => $end];

            $data = $this->reportsService->getOrderStatusReport($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş durumu verileri başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Order status data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Sipariş durumu verileri alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get revenue data for AJAX requests
     */
    public function getRevenueData(Request $request): JsonResponse
    {
        try {
            $start = \Carbon\Carbon::now()->startOfMonth();
            $end = \Carbon\Carbon::now()->endOfMonth();
            $dateRange = ['start' => $start, 'end' => $end];

            // Get basic revenue data from sales report
            $salesData = $this->reportsService->getSalesReport($dateRange)[0] ?? null;
            
            // Create revenue data structure
            $data = [
                'totalRevenue' => $salesData['totalRevenue'] ?? 0,
                'netProfit' => ($salesData['totalRevenue'] ?? 0) * 0.2, // Assuming 20% profit margin
                'profitMargin' => 20.0,
                'averageRevenue' => ($salesData['totalRevenue'] ?? 0) / max(1, ($salesData['completedOrders'] ?? 1)),
                'monthlyBreakdown' => [
                    ['month' => 'Ocak', 'revenue' => 0],
                    ['month' => 'Şubat', 'revenue' => 0],
                    ['month' => 'Mart', 'revenue' => 0],
                    ['month' => 'Nisan', 'revenue' => 0],
                    ['month' => 'Mayıs', 'revenue' => 0],
                    ['month' => 'Haziran', 'revenue' => 0],
                    ['month' => 'Temmuz', 'revenue' => 0],
                    ['month' => 'Ağustos', 'revenue' => $salesData['totalRevenue'] ?? 0],
                ],
                'categoryRevenue' => $this->reportsService->getCategoriesReport($dateRange)
            ];

            return response()->json([
                'success' => true,
                'message' => 'Gelir verileri başarıyla alındı.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Revenue data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gelir verileri alınırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export sales report to Excel
     */
    public function exportSalesReport(ReportFilterRequest $request)
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getDetailedSalesReport($dateRange);
            $period = $request->get('period', 'custom');

            $filename = 'satış_raporu_' . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(new SalesReportExport($data, $period), $filename);

        } catch (\Exception $e) {
            Log::error('Sales export error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Satış raporu dışa aktarılırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export products report to Excel
     */
    public function exportProductsReport(ReportFilterRequest $request)
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getProductsReport($dateRange);
            $period = $request->get('period', 'custom');

            $filename = 'ürün_raporu_' . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(new ProductsReportExport($data, $period), $filename);

        } catch (\Exception $e) {
            Log::error('Products export error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ürün raporu dışa aktarılırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export customers report to Excel
     */
    public function exportCustomersReport(ReportFilterRequest $request)
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getCustomersReport($dateRange);
            $period = $request->get('period', 'custom');

            $filename = 'müşteri_raporu_' . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(new CustomersReportExport($data, $period), $filename);

        } catch (\Exception $e) {
            Log::error('Customers export error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Müşteri raporu dışa aktarılırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export revenue report to Excel
     */
    public function exportRevenueReport(ReportFilterRequest $request)
    {
        try {
            $dateRange = $request->getDateRange();
            $data = $this->reportsService->getRevenueReport($dateRange);
            $period = $request->get('period', 'custom');

            $filename = 'gelir_raporu_' . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(new RevenueReportExport($data, $period), $filename);

        } catch (\Exception $e) {
            Log::error('Revenue export error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gelir raporu dışa aktarılırken hata oluştu.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
