<?php

namespace App\Services;

use App\Models\IyzipayInfo;
use App\Models\Order;
use App\Models\Cart;
use App\Services\EncryptionService;
use Illuminate\Support\Facades\Log;
use Exception;

// Iyzipay imports
use Iyzipay\Options;
use Iyzipay\Model\ThreedsInitialize;
use Iyzipay\Request\CreatePaymentRequest;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\Address;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\PaymentCard;
use Iyzipay\Model\Locale;
use Iyzipay\Model\Currency;
use Iyzipay\Model\PaymentChannel;
use Iyzipay\Model\PaymentGroup;
use Iyzipay\Model\BasketItemType;

class IyzipayInfoService
{
    private $iyzipay;
    private $ordersService;
    private $cartService;
    private $encryptionService;

    public function __construct(OrdersService $ordersService, CartService $cartService, EncryptionService $encryptionService)
    {
        $this->ordersService = $ordersService;
        $this->cartService = $cartService;
        $this->encryptionService = $encryptionService;
        
        Log::info('[IyzipayService] Constructor çalıştı, aktif config aranıyor...');
        
        try {
            $config = $this->getActiveConfig();
            Log::info('[IyzipayService] Aktif config bulundu: ' . ($config ? 'VAR' : 'YOK'));
            $this->initializeIyzipay($config);
        } catch (Exception $e) {
            Log::info('[IyzipayService] Aktif config bulunamadı: ' . $e->getMessage());
            // Uygulama başlangıcında aktif config olmaması durumunda hatayı yut
        }
    }

    private function initializeIyzipay(?IyzipayInfo $config): void
    {
        if ($config) {
            $decryptedApiKey = $config->getDecryptedApiKey();
            $decryptedSecretKey = $config->getDecryptedSecretKey();

            if (!$decryptedApiKey || !$decryptedSecretKey) {
                Log::error('[IyzipayService] API Key veya Secret Key decrypt edilemedi');
                return;
            }

            try {
                $this->iyzipay = new \Iyzipay\Options();
                $this->iyzipay->setApiKey($decryptedApiKey);
                $this->iyzipay->setSecretKey($decryptedSecretKey);
                $this->iyzipay->setBaseUrl($config->base_url);

                Log::info('[IyzipayService] Iyzipay başarıyla initialize edildi');
            } catch (Exception $e) {
                Log::error('[IyzipayService] Iyzipay initialize hatası: ' . $e->getMessage());
                $this->iyzipay = null;
            }
        }
    }

    private function reinitializeIyzipay(): void
    {
        try {
            $activeConfig = $this->getActiveConfig();
            $this->initializeIyzipay($activeConfig);
        } catch (Exception $e) {
            $this->iyzipay = null;
        }
    }

    private function deactivateAllOthers(?string $excludeId = null): void
    {
        $query = IyzipayInfo::where('is_active', true);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        $query->update(['is_active' => false]);
    }

    // --- Configuration Methods ---

    public function create(array $createData): IyzipayInfo
    {
        if ($createData['is_active'] ?? false) {
            $this->deactivateAllOthers();
        } else {
            $activeCount = IyzipayInfo::where('is_active', true)->count();
            if ($activeCount === 0) {
                $createData['is_active'] = true; // İlk eklenen her zaman aktif olsun
            }
        }

        // Model'in mutator'ı şifrelemeyi yapacak
        $newConfig = IyzipayInfo::create($createData);

        $this->reinitializeIyzipay();
        return $newConfig;
    }

    public function findAll()
    {
        $configs = IyzipayInfo::orderBy('created_at', 'desc')->get();
        return $configs;
    }

    public function findOne(string $id): IyzipayInfo
    {
        $config = IyzipayInfo::find($id);
        if (!$config) {
            throw new Exception("Iyzico config with ID \"{$id}\" not found", 404);
        }
        // Normal görüntüleme için şifreli alanları gösterme, sadece masked versiyonlarını göster
        return $config;
    }

    public function getActiveConfig(): IyzipayInfo
    {
        $activeConfig = IyzipayInfo::where('is_active', true)->first();
        if (!$activeConfig) {
            throw new Exception('No active Iyzico configuration found.', 404);
        }
        return $activeConfig;
    }

    public function update(string $id, array $updateData): IyzipayInfo
    {
        $config = IyzipayInfo::findOrFail($id);
        
        if (($updateData['is_active'] ?? null) === true) {
            $this->deactivateAllOthers($id);
        } elseif (($updateData['is_active'] ?? null) === false) {
            $activeCount = IyzipayInfo::where('is_active', true)->count();
            if ($config->is_active && $activeCount <= 1) {
                throw new Exception('Cannot deactivate the only active Iyzico configuration.', 409);
            }
        }

        // Model'in mutator'ı şifrelemeyi yapacak
        $config->update($updateData);

        $this->reinitializeIyzipay();
        return $config;
    }

    public function setActive(string $id): IyzipayInfo
    {
        $this->deactivateAllOthers($id);
        $config = IyzipayInfo::findOrFail($id);
        
        $config->update(['is_active' => true]);

        $this->reinitializeIyzipay();
        return $config;
    }

    public function remove(string $id): void
    {
        $configToRemove = IyzipayInfo::find($id);
        if (!$configToRemove) {
            throw new Exception("Iyzico config with ID \"{$id}\" not found", 404);
        }

        if ($configToRemove->is_active) {
            $otherConfigs = IyzipayInfo::where('id', '!=', $id)
                ->orderBy('created_at', 'asc')
                ->get();

            if ($otherConfigs->count() > 0) {
                $this->setActive($otherConfigs->first()->id);
            } else {
                throw new Exception(
                    'Cannot delete the only active configuration. Please add a new configuration and activate it before deleting this one.',
                    409
                );
            }
        }

        $configToRemove->delete();
        $this->reinitializeIyzipay();
    }

    // --- Payment Methods ---

    /**
     * Initialize 3D Secure payment
     */
    public function initializePayment(array $data): array
    {
        $activeConfig = $this->getActiveConfig();
        
        if (!$activeConfig) {
            throw new \Exception('Aktif Iyzipay konfigürasyonu bulunamadı');
        }
        
        // Iyzipay options
        $options = new Options();
        $options->setApiKey($activeConfig->getDecryptedApiKey());
        $options->setSecretKey($activeConfig->getDecryptedSecretKey());
        $options->setBaseUrl($activeConfig->is_production ? 'https://api.iyzipay.com' : 'https://sandbox-api.iyzipay.com');
        
        // Create payment request
        $request = new CreatePaymentRequest();
        $request->setLocale(Locale::TR);
        $request->setConversationId(uniqid());
        $request->setPrice($data['cart_summary']['grand_total']);
        $request->setPaidPrice($data['cart_summary']['grand_total']);
        $request->setCurrency(Currency::TL);
        $request->setInstallment(1);
        $request->setBasketId(uniqid('basket_'));
        $request->setPaymentChannel(PaymentChannel::WEB);
        $request->setPaymentGroup(PaymentGroup::PRODUCT);
        $request->setCallbackUrl(route('payments.threeds-callback'));
        
        // Payment card
        $paymentCard = new PaymentCard();
        $paymentCard->setCardHolderName($data['credit_card']['cardHolderName']);
        $paymentCard->setCardNumber($data['credit_card']['cardNumber']);
        $paymentCard->setExpireMonth($data['credit_card']['expireMonth']);
        $paymentCard->setExpireYear($data['credit_card']['expireYear']);
        $paymentCard->setCvc($data['credit_card']['cvc']);
        $paymentCard->setRegisterCard(0);
        $request->setPaymentCard($paymentCard);
        
        // Buyer information
        $buyer = new Buyer();
        $buyer->setId($data['user_id']);
        $buyer->setName($data['shipping_address']['name']);
        $buyer->setSurname($data['shipping_address']['lastname']);
        $buyer->setGsmNumber($data['shipping_address']['phone']);
        $buyer->setEmail(auth()->user()->email);
        $buyer->setIdentityNumber('11111111111'); // Test identity number
        $buyer->setLastLoginDate(date('Y-m-d H:i:s'));
        $buyer->setRegistrationDate(auth()->user()->created_at->format('Y-m-d H:i:s'));
        $buyer->setRegistrationAddress($data['shipping_address']['address']);
        $buyer->setIp(request()->ip());
        $buyer->setCity($data['shipping_address']['city']);
        $buyer->setCountry('Turkey');
        $buyer->setZipCode($data['shipping_address']['postal_code']);
        $request->setBuyer($buyer);
        
        // Shipping address
        $shippingAddress = new Address();
        $shippingAddress->setContactName($data['shipping_address']['name'] . ' ' . $data['shipping_address']['lastname']);
        $shippingAddress->setCity($data['shipping_address']['city']);
        $shippingAddress->setCountry('Turkey');
        $shippingAddress->setAddress($data['shipping_address']['address']);
        $shippingAddress->setZipCode($data['shipping_address']['postal_code']);
        $request->setShippingAddress($shippingAddress);
        
        // Billing address (same as shipping)
        $billingAddress = new Address();
        $billingAddress->setContactName($data['shipping_address']['name'] . ' ' . $data['shipping_address']['lastname']);
        $billingAddress->setCity($data['shipping_address']['city']);
        $billingAddress->setCountry('Turkey');
        $billingAddress->setAddress($data['shipping_address']['address']);
        $billingAddress->setZipCode($data['shipping_address']['postal_code']);
        $request->setBillingAddress($billingAddress);
        
        // Basket items - Iyzipay için fiyat hesaplama
        $basketItems = [];
        
        // GERÇEK sepet özetini tekrar hesapla (frontend ile tutarlı olması için)
        $userId = $data['user_id'];
        $cartService = app(\App\Services\CartService::class);
        $realCartSummary = $cartService->getCartSummary($userId);
        
        Log::info('[Iyzipay] Real cart summary:', $realCartSummary);
        
        $grandTotal = $realCartSummary['grand_total'];
        
        // ÖNEMLI: Basket items toplamı grand_total'e eşit olmalı
        
        // Net toplam için tek bir basket item oluştur
        $netTotal = $realCartSummary['net_total'] ?? 0;
        if ($netTotal > 0) {
            $netItem = new BasketItem();
            $netItem->setId('PRODUCTS');
            $netItem->setName('Ürünler (Net)');
            $netItem->setCategory1('Ürünler');
            $netItem->setItemType(BasketItemType::PHYSICAL);
            $netItem->setPrice(number_format($netTotal, 2, '.', ''));
            $basketItems[] = $netItem;
        }
        
        // KDV varsa sepete ekle
        if (isset($realCartSummary['vat_total']) && $realCartSummary['vat_total'] > 0) {
            $vatItem = new BasketItem();
            $vatItem->setId('VAT');
            $vatItem->setName('KDV');
            $vatItem->setCategory1('Vergi');
            $vatItem->setItemType(BasketItemType::PHYSICAL);
            $vatItem->setPrice(number_format($realCartSummary['vat_total'], 2, '.', ''));
            $basketItems[] = $vatItem;
        }
        
        // Kargo varsa sepete ekle
        if (isset($realCartSummary['shipping_cost']) && $realCartSummary['shipping_cost'] > 0) {
            $shippingItem = new BasketItem();
            $shippingItem->setId('SHIPPING');
            $shippingItem->setName('Kargo');
            $shippingItem->setCategory1('Kargo');
            $shippingItem->setItemType(BasketItemType::PHYSICAL);
            $shippingItem->setPrice(number_format($realCartSummary['shipping_cost'], 2, '.', ''));
            $basketItems[] = $shippingItem;
        }
        
        $request->setBasketItems($basketItems);
        
        // Ana tutarı gerçek grand_total ile eşitle
        $finalPrice = number_format($grandTotal, 2, '.', '');
        $request->setPrice($finalPrice);
        $request->setPaidPrice($finalPrice);
        
        Log::info('[Iyzipay] Final price sent to Iyzipay: ' . $finalPrice);
        
        // Store payment data in session for callback
        session()->put('iyzipay_payment_data', $data);
        
        return [
            'request' => $request,
            'options' => $options,
            'conversation_id' => $request->getConversationId()
        ];
    }

    public function initializeThreedsPayment(array $request): array
    {
        if (!$this->iyzipay) {
            throw new Exception('Iyzico service is not initialized.', 404);
        }

        $threedsInitialize = new \Iyzipay\Request\CreateThreedsInitializeRequest();
        $threedsInitialize->setLocale(\Iyzipay\Model\Locale::TR);
        $threedsInitialize->setConversationId($request['conversationId']);
        $threedsInitialize->setPrice($request['price']);
        $threedsInitialize->setPaidPrice($request['paidPrice']);
        $threedsInitialize->setCurrency($request['currency']);
        $threedsInitialize->setInstallment($request['installment'] ?? 1);
        $threedsInitialize->setBasketId($request['basketId']);
        $threedsInitialize->setPaymentChannel($request['paymentChannel']);
        $threedsInitialize->setPaymentGroup($request['paymentGroup']);
        $threedsInitialize->setCallbackUrl($request['callbackUrl']);

        $paymentCard = new \Iyzipay\Model\PaymentCard();
        $paymentCard->setCardHolderName($request['paymentCard']['cardHolderName']);
        $paymentCard->setCardNumber($request['paymentCard']['cardNumber']);
        $paymentCard->setExpireMonth($request['paymentCard']['expireMonth']);
        $paymentCard->setExpireYear($request['paymentCard']['expireYear']);
        $paymentCard->setCvc($request['paymentCard']['cvc']);
        $paymentCard->setRegisterCard($request['paymentCard']['registerCard'] ?? 0);
        $threedsInitialize->setPaymentCard($paymentCard);

        $buyer = new \Iyzipay\Model\Buyer();
        $buyer->setId($request['buyer']['id']);
        $buyer->setName($request['buyer']['name']);
        $buyer->setSurname($request['buyer']['surname']);
        $buyer->setGsmNumber($request['buyer']['gsmNumber'] ?? '');
        $buyer->setEmail($request['buyer']['email']);
        $buyer->setIdentityNumber($request['buyer']['identityNumber'] ?? '');
        $buyer->setLastLoginDate($request['buyer']['lastLoginDate'] ?? date('Y-m-d H:i:s'));
        $buyer->setRegistrationDate($request['buyer']['registrationDate'] ?? date('Y-m-d H:i:s'));
        $buyer->setRegistrationAddress($request['buyer']['registrationAddress'] ?? '');
        $buyer->setIp($request['buyer']['ip'] ?? request()->ip());
        $buyer->setCity($request['buyer']['city'] ?? '');
        $buyer->setCountry($request['buyer']['country'] ?? '');
        $buyer->setZipCode($request['buyer']['zipCode'] ?? '');
        $threedsInitialize->setBuyer($buyer);

        $shippingAddress = new \Iyzipay\Model\Address();
        $shippingAddress->setContactName($request['shippingAddress']['contactName']);
        $shippingAddress->setCity($request['shippingAddress']['city']);
        $shippingAddress->setCountry($request['shippingAddress']['country']);
        $shippingAddress->setAddress($request['shippingAddress']['address']);
        $shippingAddress->setZipCode($request['shippingAddress']['zipCode'] ?? '');
        $threedsInitialize->setShippingAddress($shippingAddress);

        $billingAddress = new \Iyzipay\Model\Address();
        $billingAddress->setContactName($request['billingAddress']['contactName']);
        $billingAddress->setCity($request['billingAddress']['city']);
        $billingAddress->setCountry($request['billingAddress']['country']);
        $billingAddress->setAddress($request['billingAddress']['address']);
        $billingAddress->setZipCode($request['billingAddress']['zipCode'] ?? '');
        $threedsInitialize->setBillingAddress($billingAddress);

        $basketItems = [];
        foreach ($request['basketItems'] as $item) {
            $basketItem = new \Iyzipay\Model\BasketItem();
            $basketItem->setId($item['id']);
            $basketItem->setName($item['name']);
            $basketItem->setCategory1($item['category1']);
            $basketItem->setCategory2($item['category2'] ?? '');
            $basketItem->setItemType($item['itemType']);
            $basketItem->setPrice($item['price']);
            $basketItems[] = $basketItem;
        }
        $threedsInitialize->setBasketItems($basketItems);

        $result = \Iyzipay\Model\ThreedsInitialize::create($threedsInitialize, $this->iyzipay);

        if ($result->getStatus() !== 'success') {
            Log::error('Iyzico Error: ' . $result->getErrorMessage() . ' Error Code: ' . $result->getErrorCode());
            throw new Exception($result->getErrorMessage() ?: 'Payment failed', 400);
        }

        return json_decode($result->getRawResult(), true);
    }

    public function completeThreedsPayment(array $request): array
    {
        if (!$this->iyzipay) {
            throw new Exception('Iyzico service is not initialized.', 404);
        }

        $threedsPayment = new \Iyzipay\Request\CreateThreedsPaymentRequest();
        $threedsPayment->setLocale(\Iyzipay\Model\Locale::TR);
        $threedsPayment->setConversationId($request['conversationId']);
        $threedsPayment->setPaymentId($request['paymentId']);
        if (isset($request['conversationData'])) {
            $threedsPayment->setConversationData($request['conversationData']);
        }

        $result = \Iyzipay\Model\ThreedsPayment::create($threedsPayment, $this->iyzipay);

        if ($result->getStatus() !== 'success') {
            Log::error('Iyzico Error: ' . $result->getErrorMessage() . ' Error Code: ' . $result->getErrorCode());
            throw new Exception($result->getErrorMessage() ?: 'Payment failed', 400);
        }

        return json_decode($result->getRawResult(), true);
    }

    public function createPayment(array $request): array
    {
        if (!$this->iyzipay) {
            throw new Exception('Iyzico service is not initialized.', 404);
        }

        $paymentRequest = new \Iyzipay\Request\CreatePaymentRequest();
        $paymentRequest->setLocale(\Iyzipay\Model\Locale::TR);
        $paymentRequest->setConversationId($request['conversationId']);
        $paymentRequest->setPrice($request['price']);
        $paymentRequest->setPaidPrice($request['paidPrice']);
        $paymentRequest->setCurrency($request['currency']);
        $paymentRequest->setInstallment($request['installment'] ?? 1);
        $paymentRequest->setBasketId($request['basketId']);
        $paymentRequest->setPaymentChannel($request['paymentChannel']);
        $paymentRequest->setPaymentGroup($request['paymentGroup']);

        // Payment card setup (similar to threeds initialize)
        $paymentCard = new \Iyzipay\Model\PaymentCard();
        $paymentCard->setCardHolderName($request['paymentCard']['cardHolderName']);
        $paymentCard->setCardNumber($request['paymentCard']['cardNumber']);
        $paymentCard->setExpireMonth($request['paymentCard']['expireMonth']);
        $paymentCard->setExpireYear($request['paymentCard']['expireYear']);
        $paymentCard->setCvc($request['paymentCard']['cvc']);
        $paymentCard->setRegisterCard($request['paymentCard']['registerCard'] ?? 0);
        $paymentRequest->setPaymentCard($paymentCard);

        // Buyer, addresses and basket items setup (similar to threeds initialize)
        // ... (same as initializeThreedsPayment method)

        $result = \Iyzipay\Model\Payment::create($paymentRequest, $this->iyzipay);

        if ($result->getStatus() !== 'success') {
            Log::error('Iyzico Error: ' . $result->getErrorMessage() . ' Error Code: ' . $result->getErrorCode());
            throw new Exception($result->getErrorMessage() ?: 'Payment failed', 400);
        }

        return json_decode($result->getRawResult(), true);
    }

    public function getInstallmentInfo(array $request): array
    {
        if (!$this->iyzipay) {
            throw new Exception('Iyzico service is not initialized.', 404);
        }

        $installmentInfoRequest = new \Iyzipay\Request\RetrieveInstallmentInfoRequest();
        $installmentInfoRequest->setLocale(\Iyzipay\Model\Locale::TR);
        $installmentInfoRequest->setConversationId(uniqid());
        $installmentInfoRequest->setPrice($request['price']);
        $installmentInfoRequest->setBinNumber($request['binNumber']);

        $result = \Iyzipay\Model\InstallmentInfo::retrieve($installmentInfoRequest, $this->iyzipay);

        if ($result->getStatus() !== 'success') {
            Log::error('Iyzico Error: ' . $result->getErrorMessage() . ' Error Code: ' . $result->getErrorCode());
            throw new Exception($result->getErrorMessage() ?: 'Failed to retrieve installment info', 400);
        }

        return json_decode($result->getRawResult(), true);
    }

    public function finalizePaymentAndCreateOrder(array $requestData): array
    {
        $paymentCallback = $requestData['paymentCallback'];
        $checkoutData = $requestData['checkoutData'];
        $userId = $requestData['userId'];

        Log::info('=== FINALIZE PAYMENT DEBUG ===');
        Log::info('[FinalizePayment] UserId: ' . $userId);
        Log::info('[FinalizePayment] PaymentCallback: ' . json_encode($paymentCallback));
        Log::info('[FinalizePayment] CheckoutData: ' . json_encode($checkoutData));

        // 1. Complete the 3DS payment using Iyzipay
        try {
            $activeConfig = $this->getActiveConfig();
            
            // Iyzipay options
            $options = new \Iyzipay\Options();
            $options->setApiKey($activeConfig->getDecryptedApiKey());
            $options->setSecretKey($activeConfig->getDecryptedSecretKey());
            $options->setBaseUrl($activeConfig->is_production ? 'https://api.iyzipay.com' : 'https://sandbox-api.iyzipay.com');
            
            // Create 3DS payment completion request
            $request = new \Iyzipay\Request\CreateThreedsPaymentRequest();
            $request->setLocale(\Iyzipay\Model\Locale::TR);
            $request->setConversationId($paymentCallback['conversationId'] ?? uniqid());
            $request->setPaymentId($paymentCallback['paymentId'] ?? '');
            
            if (isset($paymentCallback['conversationData'])) {
                $request->setConversationData($paymentCallback['conversationData']);
            }
            
            $threedsPayment = \Iyzipay\Model\ThreedsPayment::create($request, $options);
            
            if ($threedsPayment->getStatus() !== 'success') {
                throw new Exception('Ödeme başarısız: ' . $threedsPayment->getErrorMessage(), 400);
            }
            
            Log::info('[FinalizePayment] 3DS Payment successful');
            
        } catch (Exception $e) {
            Log::error('[FinalizePayment] 3DS Payment failed: ' . $e->getMessage());
            throw new Exception('Ödeme tamamlanamadı: ' . $e->getMessage(), 400);
        }

        // 2. Prepare order data from checkout data
        $orderItems = [];
        foreach ($checkoutData['order_items'] as $item) {
            $orderItems[] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'] ?? 'Ürün',
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
            ];
        }

        // 3. Create order data
        $orderData = [
            'shipping_address' => $checkoutData['shipping_address'],
            'payment_method' => $checkoutData['payment_method'],
            'order_items' => $orderItems,
            'notes' => $checkoutData['notes'] ?? null,
            'subtotal' => $checkoutData['cart_summary']['subtotal'],
            'tax_price' => $checkoutData['cart_summary']['vat_total'] ?? 0,
            'shipping_price' => $checkoutData['cart_summary']['shipping_cost'] ?? 0,
            'total' => $checkoutData['cart_summary']['grand_total'],
            'cart_summary' => $checkoutData['cart_summary'], // Bu satır eksikti!
            'status' => \App\Models\Order::STATUS_HAZIRLANIYOR,
            'is_paid' => true,
        ];

        Log::info('[FinalizePayment] Order data prepared: ' . json_encode($orderData));

        // 4. Create the order
        $order = $this->ordersService->create($orderData, $userId);
        Log::info('[FinalizePayment] Order created with ID: ' . $order->id);

        // 5. Clear the cart after successful order creation
        $this->cartService->clearCart($userId);
        Log::info('[FinalizePayment] Cart cleared for user: ' . $userId);

        Log::info('=== END FINALIZE DEBUG ===');

        return [
            'success' => true,
            'message' => 'Ödeme başarılı ve sipariş oluşturuldu.',
            'order' => $order,
            'paymentResult' => [
                'status' => 'success',
                'paymentId' => $paymentCallback['paymentId'] ?? null,
                'conversationId' => $paymentCallback['conversationId'] ?? null,
            ],
        ];
    }
}
