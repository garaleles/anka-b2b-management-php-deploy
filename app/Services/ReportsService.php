<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Ticket;
use App\Models\OrderItem;
use App\Enums\OrderStatus;
use App\Enums\ReportPeriod;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportsService
{
    /**
     * Get sales report
     */
    public function getSalesReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            $orders = Order::whereBetween('created_at', [$startDate, $endDate])->get();

            // İptal ve iade edilmeyen tüm siparişler (gelir hesabı için)
            $validOrders = $orders->whereNotIn('status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI]);
            $cancelledOrders = $orders->where('status', OrderStatus::IPTAL_EDILDI);
            $returnedOrders = $orders->where('status', OrderStatus::IADE_EDILDI);
            $completedOrders = $orders->where('status', OrderStatus::TESLIM_EDILDI);

            $totalRevenue = $validOrders->sum('total');
            $averageOrderValue = $validOrders->count() > 0 ? $totalRevenue / $validOrders->count() : 0;
            $conversionRate = $orders->count() > 0 ? ($validOrders->count() / $orders->count()) * 100 : 0;

            return [[
                'period' => $this->formatPeriod($startDate, $endDate),
                'totalSales' => $validOrders->count(),
                'totalRevenue' => $totalRevenue,
                'averageOrderValue' => round($averageOrderValue, 2),
                'completedOrders' => $completedOrders->count(),
                'cancelledOrders' => $cancelledOrders->count(),
                'returnedOrders' => $returnedOrders->count(),
                'conversionRate' => round($conversionRate, 2)
            ]];

        } catch (\Exception $e) {
            Log::error('Sales report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get detailed sales report for export
     */
    public function getDetailedSalesReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            // Günlük satış verilerini al
            $salesData = Order::select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(CASE WHEN status NOT IN ("iptal edildi", "iade edildi") THEN total ELSE 0 END) as total_revenue'),
                DB::raw('COUNT(DISTINCT CASE WHEN status NOT IN ("iptal edildi", "iade edildi") THEN user_id END) as customer_count')
            ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

            return $salesData->map(function ($sale) {
                $averageOrderValue = $sale->order_count > 0 ? $sale->total_revenue / $sale->order_count : 0;
                
                return [
                    'date' => \Carbon\Carbon::parse($sale->date)->format('d.m.Y'),
                    'order_count' => $sale->order_count,
                    'total_revenue' => $sale->total_revenue,
                    'average_order_value' => round($averageOrderValue, 2),
                    'customer_count' => $sale->customer_count,
                ];
            })->toArray();

        } catch (\Exception $e) {
            Log::error('Detailed sales report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get products report
     */
    public function getProductsReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            $productStats = OrderItem::with(['product.category', 'product.brand', 'product.images'])
                ->whereHas('order', function ($query) use ($startDate, $endDate) {
                    $query->whereNotIn('status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI])
                          ->whereBetween('created_at', [$startDate, $endDate]);
                })
                ->get();

            $productMap = [];

            foreach ($productStats as $orderItem) {
                $productId = $orderItem->product->id;
                $quantity = $orderItem->quantity ?? 0;
                $price = $orderItem->price ?? 0;

                if (!isset($productMap[$productId])) {
                    // Get main image
                    $image = '/assets/images/no-image.png';
                    if ($orderItem->product->images->count() > 0) {
                        $mainImage = $orderItem->product->images->where('order', $orderItem->product->main_image)->first();
                        $image = $mainImage ? $mainImage->url : $orderItem->product->images->first()->url;
                    }

                    $productMap[$productId] = [
                        'id' => $orderItem->product->id,
                        'name' => $orderItem->product->name,
                        'category' => $orderItem->product->category->name ?? 'Kategori yok',
                        'categoryName' => $orderItem->product->category->name ?? 'Kategori yok',
                        'brand' => $orderItem->product->brand->name ?? 'Marka yok',
                        'brandName' => $orderItem->product->brand->name ?? 'Marka yok',
                        'totalSold' => 0,
                        'revenue' => 0,
                        'stock' => $orderItem->product->stock,
                        'image' => $image
                    ];
                }

                $productMap[$productId]['totalSold'] += $quantity;
                $productMap[$productId]['revenue'] += $quantity * $price;
            }

            return collect($productMap)
                ->sortByDesc('totalSold')
                ->take(20)
                ->values()
                ->toArray();

        } catch (\Exception $e) {
            Log::error('Products report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get customers report
     */
    public function getCustomersReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];
            $previousPeriod = $this->getPreviousPeriod($startDate, $endDate);

            $newCustomers = User::whereBetween('created_at', [$startDate, $endDate])->count();
            $totalCustomers = User::count();
            $activeCustomers = $this->getActiveCustomers($startDate, $endDate);
            $previousActiveCustomers = $this->getActiveCustomers($previousPeriod['start'], $previousPeriod['end']);
            $topCustomers = $this->getTopCustomers($startDate, $endDate);

            $customerRetentionRate = $previousActiveCustomers > 0
                ? ($activeCustomers / $previousActiveCustomers) * 100
                : 0;

            $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();
            $averageOrdersPerCustomer = $activeCustomers > 0 ? $totalOrders / $activeCustomers : 0;

            return [
                'period' => $this->formatPeriod($startDate, $endDate),
                'newCustomers' => $newCustomers,
                'totalCustomers' => $totalCustomers,
                'activeCustomers' => $activeCustomers,
                'customerRetentionRate' => round($customerRetentionRate, 2),
                'averageOrdersPerCustomer' => round($averageOrdersPerCustomer, 2),
                'topCustomers' => $topCustomers
            ];

        } catch (\Exception $e) {
            Log::error('Customers report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get order status report
     */
    public function getOrderStatusReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            $orderStats = Order::select([
                'status',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total) as revenue')
            ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get();

            $totalOrders = $orderStats->sum('count');

            return $orderStats->map(function ($stat) use ($totalOrders) {
                return [
                    'status' => $this->translateOrderStatus($stat->status),
                    'count' => $stat->count,
                    'percentage' => $totalOrders > 0 ? round(($stat->count / $totalOrders) * 100, 2) : 0,
                    'revenue' => $stat->revenue ?? 0
                ];
            })->toArray();

        } catch (\Exception $e) {
            Log::error('Order status report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get revenue report
     */
    public function getRevenueReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            $revenueStats = Order::select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CASE WHEN status NOT IN ("' . OrderStatus::IPTAL_EDILDI->value . '", "' . OrderStatus::IADE_EDILDI->value . '") THEN total ELSE 0 END) as revenue'),
                DB::raw('COUNT(CASE WHEN status NOT IN ("' . OrderStatus::IPTAL_EDILDI->value . '", "' . OrderStatus::IADE_EDILDI->value . '") THEN 1 END) as orders')
            ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

            return $revenueStats->map(function ($stat) {
                $orders = (int) $stat->orders;
                $revenue = (float) $stat->revenue ?? 0;
                
                return [
                    'date' => $stat->date,
                    'revenue' => $revenue,
                    'orders' => $orders,
                    'averageOrderValue' => $orders > 0 ? round($revenue / $orders, 2) : 0
                ];
            })->toArray();

        } catch (\Exception $e) {
            Log::error('Revenue report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get categories report
     */
    public function getCategoriesReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            $categoryStats = OrderItem::select([
                'categories.id',
                'categories.name',
                DB::raw('SUM(order_items.quantity) as totalSales'),
                DB::raw('SUM(order_items.quantity * order_items.price) as revenue')
            ])
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNotIn('orders.status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI])
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereNotNull('categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->get();

            $results = [];
            foreach ($categoryStats as $stat) {
                $productCount = Product::where('category_id', $stat->id)->count();
                $results[] = [
                    'id' => $stat->id,
                    'name' => $stat->name,
                    'productCount' => $productCount,
                    'totalSales' => $stat->totalSales ?? 0,
                    'revenue' => $stat->revenue ?? 0
                ];
            }

            return collect($results)->sortByDesc('revenue')->values()->toArray();

        } catch (\Exception $e) {
            Log::error('Categories report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get brands report
     */
    public function getBrandsReport(array $dateRange): array
    {
        try {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];

            $brandStats = OrderItem::select([
                'brands.id',
                'brands.name',
                DB::raw('COALESCE(SUM(order_items.quantity), 0) as totalSales'),
                DB::raw('COALESCE(SUM(order_items.quantity * order_items.price), 0) as revenue')
            ])
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNotIn('orders.status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI])
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereNotNull('brands.id')
            ->groupBy('brands.id', 'brands.name')
            ->get();

            $results = [];
            foreach ($brandStats as $stat) {
                $productCount = Product::where('brand_id', $stat->id)->count();

                $results[] = [
                    'id' => $stat->id,
                    'name' => $stat->name,
                    'productCount' => $productCount,
                    'totalSales' => $stat->totalSales ?? 0,
                    'revenue' => $stat->revenue ?? 0
                ];
            }

            return collect($results)->sortByDesc('revenue')->values()->toArray();

        } catch (\Exception $e) {
            Log::error('Brands report error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get monthly comparison
     */
    public function getMonthlyComparison(): array
    {
        try {
            $now = Carbon::now();
            $currentMonthStart = $now->copy()->startOfMonth();
            $currentMonthEnd = $now->copy()->endOfMonth();
            $previousMonthStart = $now->copy()->subMonth()->startOfMonth();
            $previousMonthEnd = $now->copy()->subMonth()->endOfMonth();

            $currentStats = $this->getMonthStats($currentMonthStart, $currentMonthEnd);
            $previousStats = $this->getMonthStats($previousMonthStart, $previousMonthEnd);

            $revenueGrowth = $previousStats['revenue'] > 0
                ? (($currentStats['revenue'] - $previousStats['revenue']) / $previousStats['revenue']) * 100
                : 0;

            $ordersGrowth = $previousStats['orders'] > 0
                ? (($currentStats['orders'] - $previousStats['orders']) / $previousStats['orders']) * 100
                : 0;

            $customersGrowth = $previousStats['customers'] > 0
                ? (($currentStats['customers'] - $previousStats['customers']) / $previousStats['customers']) * 100
                : 0;

            return [
                'currentMonth' => $currentStats,
                'previousMonth' => $previousStats,
                'growth' => [
                    'revenueGrowth' => round($revenueGrowth, 2),
                    'ordersGrowth' => round($ordersGrowth, 2),
                    'customersGrowth' => round($customersGrowth, 2)
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Monthly comparison error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get month statistics
     */
    private function getMonthStats(Carbon $startDate, Carbon $endDate): array
    {
        $revenue = Order::whereNotIn('status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total') ?? 0;

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        $customers = User::whereBetween('created_at', [$startDate, $endDate])->count();

        return [
            'revenue' => $revenue,
            'orders' => $orders,
            'customers' => $customers
        ];
    }

    /**
     * Get active customers
     */
    private function getActiveCustomers(Carbon $startDate, Carbon $endDate): int
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotIn('status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI])
            ->distinct('user_id')
            ->count('user_id');
    }

    /**
     * Get top customers
     */
    private function getTopCustomers(Carbon $startDate, Carbon $endDate): array
    {
        $customers = Order::select([
            'users.id',
            'users.name',
            'users.lastname',
            'users.email',
            'users.type',
            'users.companyname',
            'users.created_at',
            DB::raw('COALESCE(COUNT(*), 0) as totalOrders'),
            DB::raw('COALESCE(SUM(orders.total), 0) as totalSpent'),
            DB::raw('MAX(orders.created_at) as lastOrderDate')
        ])
        ->join('users', 'orders.user_id', '=', 'users.id')
        ->whereNotIn('orders.status', [OrderStatus::IPTAL_EDILDI, OrderStatus::IADE_EDILDI])
        ->whereBetween('orders.created_at', [$startDate, $endDate])
        ->whereNotNull('users.id')
        ->groupBy('users.id', 'users.name', 'users.lastname', 'users.email', 'users.type', 'users.companyname', 'users.created_at')
        ->orderByDesc('totalSpent')
        ->limit(10)
        ->get();

        return $customers->map(function ($customer) {
            $averageOrderValue = $customer->totalOrders > 0 ? $customer->totalSpent / $customer->totalOrders : 0;
            
            return [
                'id' => $customer->id,
                'name' => trim($customer->name . ' ' . $customer->lastname),
                'email' => $customer->email,
                'type' => $customer->type ?? 'individual',
                'companyname' => $customer->companyname ?? '',
                'totalOrders' => $customer->totalOrders ?? 0,
                'totalSpent' => $customer->totalSpent ?? 0,
                'averageOrderValue' => $averageOrderValue,
                'lastOrderDate' => $customer->lastOrderDate ? \Carbon\Carbon::parse($customer->lastOrderDate)->format('d.m.Y') : '',
                'createdAt' => $customer->created_at
            ];
        })->toArray();
    }

    /**
     * Get previous period
     */
    private function getPreviousPeriod(Carbon $startDate, Carbon $endDate): array
    {
        $duration = $endDate->diffInSeconds($startDate);
        return [
            'start' => $startDate->copy()->subSeconds($duration),
            'end' => $startDate->copy()
        ];
    }

    /**
     * Format period
     */
    private function formatPeriod(Carbon $startDate, Carbon $endDate): string
    {
        return $startDate->format('d.m.Y') . ' - ' . $endDate->format('d.m.Y');
    }

    /**
     * Translate order status
     */
    private function translateOrderStatus(string $status): string
    {
        $statusMap = [
            OrderStatus::BEKLIYOR->value => 'Bekliyor',
            OrderStatus::HAZIRLANIYOR->value => 'Hazırlanıyor',
            OrderStatus::KARGOLANDI->value => 'Kargolandı',
            OrderStatus::TESLIM_EDILDI->value => 'Teslim Edildi',
            OrderStatus::IPTAL_EDILDI->value => 'İptal Edildi',
            OrderStatus::IADE_EDILDI->value => 'İade Edildi',
            OrderStatus::KISMI_IADE->value => 'Kısmi İade'
        ];
        
        return $statusMap[$status] ?? $status;
    }
}
