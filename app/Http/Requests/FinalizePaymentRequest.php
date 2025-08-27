<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinalizePaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'paymentCallback' => 'required|array',
            'checkoutData' => 'required|array',
            'userId' => 'required|integer|exists:users,id',
            
            // Checkout data validation
            'checkoutData.user_id' => 'required|integer',
            'checkoutData.shipping_address' => 'required|array',
            'checkoutData.payment_method' => 'required|string',
            'checkoutData.cart_summary' => 'required|array',
            'checkoutData.order_items' => 'required|array|min:1',
            
            // Shipping address validation
            'checkoutData.shipping_address.name' => 'required|string|max:255',
            'checkoutData.shipping_address.lastname' => 'required|string|max:255',
            'checkoutData.shipping_address.phone' => 'required|string|max:20',
            'checkoutData.shipping_address.address' => 'required|string',
            'checkoutData.shipping_address.city' => 'required|string|max:255',
            'checkoutData.shipping_address.district' => 'required|string|max:255',
            
            // Cart summary validation
            'checkoutData.cart_summary.grand_total' => 'required|numeric|min:0',
            'checkoutData.cart_summary.subtotal' => 'required|numeric|min:0',
            
            // Order items validation
            'checkoutData.order_items.*.product_id' => 'required|integer',
            'checkoutData.order_items.*.quantity' => 'required|integer|min:1',
            'checkoutData.order_items.*.unit_price' => 'required|numeric|min:0',
            'checkoutData.order_items.*.total_price' => 'required|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'paymentCallback.required' => 'Ödeme callback verisi gerekli.',
            'checkoutData.required' => 'Checkout verisi gerekli.',
            'userId.required' => 'Kullanıcı ID gerekli.',
            'userId.exists' => 'Geçersiz kullanıcı ID.',
            
            'checkoutData.shipping_address.required' => 'Teslimat adresi gerekli.',
            'checkoutData.payment_method.required' => 'Ödeme yöntemi gerekli.',
            'checkoutData.cart_summary.required' => 'Sepet özeti gerekli.',
            'checkoutData.order_items.required' => 'Sipariş ürünleri gerekli.',
            'checkoutData.order_items.min' => 'En az bir ürün gerekli.',
            
            'checkoutData.shipping_address.name.required' => 'Ad gerekli.',
            'checkoutData.shipping_address.lastname.required' => 'Soyad gerekli.',
            'checkoutData.shipping_address.phone.required' => 'Telefon gerekli.',
            'checkoutData.shipping_address.address.required' => 'Adres gerekli.',
            'checkoutData.shipping_address.city.required' => 'İl gerekli.',
            'checkoutData.shipping_address.district.required' => 'İlçe gerekli.',
            
            'checkoutData.cart_summary.grand_total.required' => 'Toplam tutar gerekli.',
            'checkoutData.cart_summary.subtotal.required' => 'Ara toplam gerekli.',
            
            'checkoutData.order_items.*.product_id.required' => 'Ürün ID gerekli.',
            'checkoutData.order_items.*.quantity.required' => 'Ürün miktarı gerekli.',
            'checkoutData.order_items.*.unit_price.required' => 'Birim fiyat gerekli.',
            'checkoutData.order_items.*.total_price.required' => 'Toplam fiyat gerekli.',
        ];
    }
}