<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class CustomerDashboardController extends Controller
{
    /**
     * Show customer dashboard page
     */
    public function index(): Response
    {
        return Inertia::render('Customer/Dashboard');
    }

    /**
     * Get customer dashboard data
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Kullanıcı bulunamadı'], 401);
            }

            // Sipariş istatistikleri
            $orders = Order::where('user_id', $user->id);
            $totalOrders = $orders->count();
            $totalSpent = $orders->sum('total') ?? 0;
            
            // Durum bazında sipariş sayıları
            $ordersByStatus = Order::where('user_id', $user->id)
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            // Son siparişler (Son 5 sipariş)
            $recentOrders = Order::where('user_id', $user->id)
                ->with(['orderItems.product'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'total' => $order->total,
                        'status' => $order->status,
                        'created_at' => $order->created_at->format('d.m.Y'),
                        'items_count' => $order->orderItems->count(),
                        'items' => $order->orderItems->take(3)->map(function ($item) {
                            return [
                                'product_name' => $item->product->name ?? 'Ürün bulunamadı',
                                'quantity' => $item->quantity,
                                'price' => $item->price,
                            ];
                        })
                    ];
                });

            // Favoriler
            $favoritesCount = Favorite::where('user_id', $user->id)->count();
            
            // Son favoriler (Son 6 favori)
            $recentFavorites = Favorite::where('user_id', $user->id)
                ->with(['product' => function ($query) {
                    $query->with('images');
                }])
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get()
                ->map(function ($favorite) {
                    $product = $favorite->product;
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'image_url' => $product->images->first()?->image_url ?? null,
                        'slug' => $product->slug,
                    ];
                });

            // Ortalama sipariş tutarı
            $averageOrderValue = $totalOrders > 0 ? $totalSpent / $totalOrders : 0;

            // Bu ayki siparişler
            $thisMonthOrders = Order::where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            // Bu ayki harcama
            $thisMonthSpent = Order::where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total') ?? 0;

            // Bekleyen siparişler
            $pendingOrders = Order::where('user_id', $user->id)
                ->whereIn('status', [Order::STATUS_BEKLIYOR, Order::STATUS_HAZIRLANIYOR])
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'statistics' => [
                        'total_orders' => $totalOrders,
                        'total_spent' => $totalSpent,
                        'favorites_count' => $favoritesCount,
                        'average_order_value' => $averageOrderValue,
                        'this_month_orders' => $thisMonthOrders,
                        'this_month_spent' => $thisMonthSpent,
                        'pending_orders' => $pendingOrders,
                    ],
                    'orders_by_status' => $ordersByStatus,
                    'recent_orders' => $recentOrders,
                    'recent_favorites' => $recentFavorites,
                    'user_info' => [
                        'name' => $user->name,
                        'lastname' => $user->lastname,
                        'email' => $user->email,
                        'type' => $user->type,
                        'companyname' => $user->companyname,
                        'discount_rate' => $user->discount_rate ?? 0,
                        'profile_pic' => $user->profile_pic,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Customer dashboard data error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Dashboard verileri yüklenirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Get customer statistics by period
     */
    public function getStatisticsByPeriod(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $period = $request->get('period', 'month'); // day, week, month, year
            
            $query = Order::where('user_id', $user->id);
            
            switch ($period) {
                case 'day':
                    $query->whereDate('created_at', now()->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
                case 'year':
                    $query->whereYear('created_at', now()->year);
                    break;
                case 'custom':
                    $startDate = $request->get('start_date');
                    $endDate = $request->get('end_date');
                    if ($startDate && $endDate) {
                        $query->whereBetween('created_at', [$startDate, $endDate]);
                    }
                    break;
            }

            $orders = $query->get();
            $totalOrders = $orders->count();
            $totalSpent = $orders->sum('total') ?? 0;
            $averageOrderValue = $totalOrders > 0 ? $totalSpent / $totalOrders : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'total_orders' => $totalOrders,
                    'total_spent' => $totalSpent,
                    'average_order_value' => $averageOrderValue,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Customer statistics by period error: ' . $e->getMessage());

            return response()->json([
                'error' => 'İstatistikler yüklenirken bir hata oluştu'
            ], 500);
        }
    }
}
