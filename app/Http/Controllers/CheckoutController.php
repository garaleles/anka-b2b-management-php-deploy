<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Services\CartService;
use App\Services\OrdersService;
use App\Services\AddressService;
use App\Services\IyzipayInfoService;
use App\Models\CompanyInfo;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;
use Iyzipay\Model\ThreedsInitialize;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrdersService $ordersService,
        private AddressService $addressService,
        private IyzipayInfoService $iyzipayService
    ) {}

    /**
     * Display checkout page
     */
    public function index(Request $request): Response|RedirectResponse
    {
        $userId = auth()->id();
        
        // Sepet kontrolü
        $cartItems = $this->cartService->getCartItems($userId);
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.sepetim')
                ->with('error', 'Sepetiniz boş. Checkout işlemi için sepetinizde ürün bulunmalıdır.');
        }

        // Sepet özeti
        $cartSummary = $this->cartService->getCartSummary($userId);
        
        // Kullanıcı adresleri
        $addresses = $this->addressService->findByUser($userId);
        $defaultAddress = $addresses->where('is_default', true)->first();
        
        // Şirket bilgileri
        $companyInfo = CompanyInfo::getInstance();
        
        return Inertia::render('Customer/Checkout', [
            'cartItems' => $cartItems,
            'cartSummary' => $cartSummary,
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress,
            'companyInfo' => $companyInfo,
            'currentUser' => auth()->user(),
            'paymentMethods' => [
                Order::PAYMENT_METHOD_CARI_HESAP => 'Cari Hesap',
                Order::PAYMENT_METHOD_HAVALE => 'Banka Transferi',
                Order::PAYMENT_METHOD_KREDI_KARTI => 'Kredi Kartı',
            ]
        ]);
    }

    /**
     * Process checkout and create order
     */
    public function store(CreateOrderRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $userId = auth()->id();
            $data = $request->validated();
            
            // Sepet kontrolü
            $cartItems = $this->cartService->getCartItems($userId);
            if ($cartItems->isEmpty()) {
                throw new InvalidArgumentException('Sepetiniz boş');
            }

            // Sepet özeti - gerçek işlenmiş veriler
            $cartSummary = $this->cartService->getCartSummary($userId);

            // Sepet öğelerini order items formatına çevir
            $orderItems = [];
            foreach ($cartItems as $cartItem) {
                $orderItems[] = [
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name ?? 'Ürün',
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->unit_price,
                    'total_price' => $cartItem->unit_price * $cartItem->quantity,
                ];
            }

            // Sipariş verilerini hazırla - gerçek sepet özeti verilerini kullan
            $orderData = [
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                'order_items' => $orderItems,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $cartSummary['subtotal'],
                'tax_price' => $cartSummary['vat_total'],
                'shipping_price' => $cartSummary['shipping_cost'],
                'total' => $cartSummary['grand_total'],
                'cart_summary' => $cartSummary, // Tüm sepet özetini de gönder
            ];

            // Ödeme yöntemine göre işlem yap
            switch ($data['payment_method']) {
                case Order::PAYMENT_METHOD_KREDI_KARTI:
                    // Kredi kartı ödemesi için Iyzipay 3D Secure başlat
                    try {
                        // Debug: Gelen veriyi logla
                        \Log::info('Checkout data received:', $data);
                        
                        // Kredi kartı bilgilerini kontrol et
                        if (!isset($data['credit_card'])) {
                            \Log::error('Credit card data missing in request');
                            throw new \Exception('Kredi kartı bilgileri eksik');
                        }
                        
                        \Log::info('Credit card data found:', $data['credit_card']);
                        
                        // Iyzipay ödeme başlatma
                        $paymentInitData = $this->iyzipayService->initializePayment([
                            'cart_summary' => $cartSummary,
                            'shipping_address' => $data['shipping_address'],
                            'notes' => $data['notes'] ?? null,
                            'order_items' => $orderItems,
                            'user_id' => $userId,
                            'credit_card' => $data['credit_card']
                        ]);
                        
                        // 3D Secure başlat
                        $threedsInitialize = ThreedsInitialize::create(
                            $paymentInitData['request'], 
                            $paymentInitData['options']
                        );
                        
                        if ($threedsInitialize->getStatus() != 'success') {
                            throw new \Exception('3D Secure başlatılamadı: ' . $threedsInitialize->getErrorMessage());
                        }
                        
                        $paymentResult = [
                            'threeds_url' => $threedsInitialize->getHtmlContent(),
                            'conversation_id' => $paymentInitData['conversation_id']
                        ];
                        
                        if ($request->expectsJson()) {
                            return response()->json([
                                'success' => true,
                                'use_iyzipay' => true,
                                'payment_data' => $paymentResult,
                                'message' => 'Kredi kartı ödeme formu açılıyor'
                            ]);
                        }
                        
                        // Web için 3D Secure sayfasına yönlendir
                        return redirect($paymentResult['threeds_url']);
                        
                    } catch (\Exception $e) {
                        \Log::error('Iyzipay payment initialization failed', ['error' => $e->getMessage()]);
                        
                        if ($request->expectsJson()) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Ödeme başlatılamadı: ' . $e->getMessage()
                            ], 500);
                        }
                        
                        return redirect()->back()->with('error', 'Ödeme başlatılamadı: ' . $e->getMessage());
                    }
                    
                case Order::PAYMENT_METHOD_CARI_HESAP:
                case Order::PAYMENT_METHOD_HAVALE:
                default:
                    // Diğer ödeme yöntemleri için direkt sipariş oluştur
                    $orderData['status'] = Order::STATUS_BEKLIYOR;
                    $orderData['is_paid'] = false;
                    break;
            }

            // Kredi kartı dışındaki ödemeler için siparişi oluştur
            $order = $this->ordersService->create($orderData, $userId);

            // Sepeti temizle
            $this->cartService->clearCart($userId);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Siparişiniz başarıyla oluşturuldu',
                    'data' => [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'payment_method' => $order->payment_method,
                    ]
                ]);
            }

            // Success sayfasına yönlendir
            return redirect()->route('customer.checkout.success', ['order' => $order->id])
                ->with('success', 'Siparişiniz başarıyla oluşturuldu');

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display success page
     */
    public function success(Request $request, string $orderId): Response
    {
        try {
            $order = $this->ordersService->findById($orderId);
            
            if (!$order || $order->user_id !== auth()->id()) {
                abort(404, 'Sipariş bulunamadı');
            }

            $companyInfo = CompanyInfo::getInstance();

            return Inertia::render('Customer/CheckoutSuccess', [
                'order' => $order,
                'companyInfo' => $companyInfo,
                'bankInfo' => $companyInfo->bank_info,
            ]);

        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Finalize payment after 3D Secure callback
     */
    public function finalizePayment(Request $request): JsonResponse
    {
        try {
            $userId = auth()->id();
            
            // Validate request data
            $request->validate([
                'paymentCallback' => 'required|array',
                'checkoutData' => 'required|array',
            ]);
            
            $requestData = [
                'paymentCallback' => $request->input('paymentCallback'),
                'checkoutData' => $request->input('checkoutData'),
                'userId' => $userId, // Use authenticated user ID instead of request data
            ];
            
            // Use Iyzipay service to finalize payment and create order
            $result = $this->iyzipayService->finalizePaymentAndCreateOrder($requestData);
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            \Log::error('Payment finalization error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}