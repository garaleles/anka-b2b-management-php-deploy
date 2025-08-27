<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CompanyInfoService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class CartService
{
    public function __construct(
        private CompanyInfoService $companyInfoService
    ) {}

    public function addToCart(string $userId, array $data): Cart
    {
        $productId = $data['product_id'];
        $quantity = $data['quantity'];

        // Ürünü kontrol et
        $product = Product::find($productId);
        if (!$product) {
            throw new ModelNotFoundException('Ürün bulunamadı');
        }

        if ($product->stock < $quantity) {
            throw new InvalidArgumentException("Stokta yeterli ürün yok. Mevcut stok: {$product->stock}");
        }

        // Kullanıcının sepetinde bu ürün var mı kontrol et
        $existingCartItem = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingCartItem) {
            // Ürün zaten sepette var, miktarını güncelle
            $newQuantity = $existingCartItem->quantity + $quantity;
            
            if ($product->stock < $newQuantity) {
                throw new InvalidArgumentException("Maksimum {$product->stock} adet sipariş verebilirsiniz");
            }

            $existingCartItem->update([
                'quantity' => $newQuantity,
                'total_price' => $product->price * $newQuantity,
            ]);

            return $existingCartItem->fresh();
        } else {
            // Yeni ürün ekle
            return Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'total_price' => $product->price * $quantity,
            ]);
        }
    }

    public function getCartItems(string $userId): Collection
    {
        return Cart::where('user_id', $userId)
            ->with([
                'product' => function ($query) {
                    $query->with(['images', 'brand', 'category', 'unit']);
                }
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updateCartItem(string $userId, string $cartItemId, array $data): Cart
    {
        $quantity = $data['quantity'];

        $cartItem = Cart::where('id', $cartItemId)
            ->where('user_id', $userId)
            ->with('product')
            ->first();

        if (!$cartItem) {
            throw new ModelNotFoundException('Sepet öğesi bulunamadı');
        }

        if ($cartItem->product->stock < $quantity) {
            throw new InvalidArgumentException("Maksimum {$cartItem->product->stock} adet sipariş verebilirsiniz");
        }

        $cartItem->update([
            'quantity' => $quantity,
            'total_price' => $cartItem->unit_price * $quantity,
        ]);

        return $cartItem->fresh();
    }

    public function removeFromCart(string $userId, string $cartItemId): void
    {
        $cartItem = Cart::where('id', $cartItemId)
            ->where('user_id', $userId)
            ->first();

        if (!$cartItem) {
            throw new ModelNotFoundException('Sepet öğesi bulunamadı');
        }

        $cartItem->delete();
    }

    public function clearCart(string $userId): void
    {
        Cart::where('user_id', $userId)->delete();
    }

    public function getCartSummary(string $userId): array
    {
        $cartItems = $this->getCartItems($userId);
        $ecommerceSettings = $this->companyInfoService->getEcommerceSettings();

        if ($cartItems->isEmpty()) {
            return [
                'subtotal' => 0,
                'total_discounts' => 0,
                'net_total' => 0,
                'vat_total' => 0,
                'shipping_cost' => 0,
                'grand_total' => 0,
                'total_items' => 0,
                'total_quantity' => 0,
                'vat_included' => $ecommerceSettings['vat_included'] ?? true,
                'free_shipping_limit' => $ecommerceSettings['free_shipping_limit'] ?? 0,
                'remaining_for_free_shipping' => $ecommerceSettings['free_shipping_limit'] ?? 0,
            ];
        }

        $totalItems = $cartItems->count();
        $totalQuantity = $cartItems->sum('quantity');

        // Kullanıcının iskonto oranını al
        $user = auth()->user();
        $customerDiscountRate = $user ? $user->discount_rate : 0;

        $subtotal = 0;
        $totalDiscounts = 0;
        $vatTotal = 0;

        foreach ($cartItems as $item) {
            $itemSubtotal = $item->unit_price * $item->quantity;
            $subtotal += $itemSubtotal;

            // Spot ürün kontrolü - spot ürünlerde iskontolar sıfır
            if ($item->product->is_spot_product) {
                $itemTotalDiscounts = 0;
                
                // KDV hesaplama (sadece KDV hariç durumda)
                if (!($ecommerceSettings['vat_included'] ?? true)) {
                    $itemNetAmount = $itemSubtotal; // İskonto yok
                    $itemVatRate = $item->product->tax_rate ?? 0;
                    $itemVatAmount = ($itemNetAmount * $itemVatRate) / 100;
                    $vatTotal += $itemVatAmount;
                }
            } else {
                // Normal ürünler için iskonto hesaplamaları
                $discount01Rate = $item->product->discount_01 ?? 0;
                $discount02Rate = $item->product->discount_02 ?? 0;

                // İsk.1 hesaplama
                $discount01Amount = ($itemSubtotal * $discount01Rate) / 100;

                // İsk.2 hesaplama (İsk.1 düşüldükten sonra)
                $afterDiscount01 = $itemSubtotal - $discount01Amount;
                $discount02Amount = ($afterDiscount01 * $discount02Rate) / 100;

                // Müşteri iskontosu hesaplama (İsk.1 ve İsk.2 düşüldükten sonra)
                $afterDiscount02 = $afterDiscount01 - $discount02Amount;
                $customerDiscountAmount = ($afterDiscount02 * $customerDiscountRate) / 100;

                $itemTotalDiscounts = $discount01Amount + $discount02Amount + $customerDiscountAmount;

                // KDV hesaplama (sadece KDV hariç durumda)
                if (!($ecommerceSettings['vat_included'] ?? true)) {
                    $itemNetAmount = $itemSubtotal - $itemTotalDiscounts;
                    $itemVatRate = $item->product->tax_rate ?? 0;
                    $itemVatAmount = ($itemNetAmount * $itemVatRate) / 100;
                    $vatTotal += $itemVatAmount;
                }
            }
            
            $totalDiscounts += $itemTotalDiscounts;
        }

        $netTotal = $subtotal - $totalDiscounts;
        $shippingCost = $this->calculateShippingCost($netTotal, $ecommerceSettings);

        // Genel toplam hesaplama
        if ($ecommerceSettings['vat_included'] ?? true) {
            // KDV dahil durumda
            $grandTotal = $netTotal + $shippingCost;
        } else {
            // KDV hariç durumda
            $grandTotal = $netTotal + $vatTotal + $shippingCost;
        }

        // Ücretsiz kargo için kalan tutar hesaplama
        $freeShippingLimit = $ecommerceSettings['free_shipping_limit'] ?? 0;
        $remainingForFreeShipping = max(0, $freeShippingLimit - $netTotal);

        return [
            'subtotal' => round($subtotal, 2),
            'total_discounts' => round($totalDiscounts, 2),
            'net_total' => round($netTotal, 2),
            'vat_total' => round($vatTotal, 2),
            'shipping_cost' => round($shippingCost, 2),
            'grand_total' => round($grandTotal, 2),
            'total_items' => $totalItems,
            'total_quantity' => $totalQuantity,
            'vat_included' => $ecommerceSettings['vat_included'] ?? true,
            'free_shipping_limit' => $ecommerceSettings['free_shipping_limit'] ?? 0,
            'remaining_for_free_shipping' => round($remainingForFreeShipping, 2),
        ];
    }

    private function calculateDiscount(float $subtotal): float
    {
        // Şu anda aktif kampanya yok
        return 0;
    }

    private function calculateShippingCost(float $subtotal, array $ecommerceSettings): float
    {
        $freeShippingLimit = $ecommerceSettings['free_shipping_limit'] ?? 0;
        $shippingCost = $ecommerceSettings['shipping_cost'] ?? 0;

        return $subtotal >= $freeShippingLimit ? 0 : $shippingCost;
    }

    public function getCartItemCount(string $userId): int
    {
        return Cart::where('user_id', $userId)->sum('quantity');
    }
}