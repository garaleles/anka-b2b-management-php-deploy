<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThreedsInitializeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'conversationId' => 'required|string',
            'price' => 'required|numeric|min:0',
            'paidPrice' => 'required|numeric|min:0',
            'currency' => 'required|string',
            'installment' => 'sometimes|integer',
            'basketId' => 'required|string',
            'paymentChannel' => 'required|string',
            'paymentGroup' => 'required|string',
            'callbackUrl' => 'required|url',
            
            // Payment Card
            'paymentCard' => 'required|array',
            'paymentCard.cardHolderName' => 'required|string',
            'paymentCard.cardNumber' => 'required|string',
            'paymentCard.expireMonth' => 'required|string',
            'paymentCard.expireYear' => 'required|string',
            'paymentCard.cvc' => 'required|string',
            'paymentCard.registerCard' => 'sometimes|integer',
            'paymentCard.paymentId' => 'sometimes|string',
            'paymentCard.conversationId' => 'sometimes|string',
            
            // Buyer
            'buyer' => 'required|array',
            'buyer.id' => 'required|string',
            'buyer.name' => 'required|string',
            'buyer.surname' => 'required|string',
            'buyer.gsmNumber' => 'sometimes|string',
            'buyer.email' => 'required|email',
            'buyer.identityNumber' => 'sometimes|string',
            'buyer.registrationDate' => 'sometimes|string',
            'buyer.lastLoginDate' => 'sometimes|string',
            'buyer.registrationAddress' => 'sometimes|string',
            'buyer.ip' => 'sometimes|string',
            'buyer.city' => 'sometimes|string',
            'buyer.country' => 'sometimes|string',
            'buyer.zipCode' => 'sometimes|string',
            
            // Shipping Address
            'shippingAddress' => 'required|array',
            'shippingAddress.contactName' => 'required|string',
            'shippingAddress.city' => 'required|string',
            'shippingAddress.country' => 'required|string',
            'shippingAddress.address' => 'required|string',
            'shippingAddress.zipCode' => 'sometimes|string',
            
            // Billing Address
            'billingAddress' => 'required|array',
            'billingAddress.contactName' => 'required|string',
            'billingAddress.city' => 'required|string',
            'billingAddress.country' => 'required|string',
            'billingAddress.address' => 'required|string',
            'billingAddress.zipCode' => 'sometimes|string',
            
            // Basket Items
            'basketItems' => 'required|array',
            'basketItems.*.id' => 'required|string',
            'basketItems.*.name' => 'required|string',
            'basketItems.*.category1' => 'required|string',
            'basketItems.*.category2' => 'sometimes|string',
            'basketItems.*.itemType' => 'required|string|in:PHYSICAL,VIRTUAL',
            'basketItems.*.price' => 'required|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'conversationId.required' => 'Konuşma ID gereklidir.',
            'price.required' => 'Fiyat gereklidir.',
            'price.numeric' => 'Fiyat sayısal bir değer olmalıdır.',
            'price.min' => 'Fiyat 0 veya daha büyük olmalıdır.',
            'paidPrice.required' => 'Ödenen fiyat gereklidir.',
            'paidPrice.numeric' => 'Ödenen fiyat sayısal bir değer olmalıdır.',
            'paidPrice.min' => 'Ödenen fiyat 0 veya daha büyük olmalıdır.',
            'currency.required' => 'Para birimi gereklidir.',
            'basketId.required' => 'Sepet ID gereklidir.',
            'paymentChannel.required' => 'Ödeme kanalı gereklidir.',
            'paymentGroup.required' => 'Ödeme grubu gereklidir.',
            'callbackUrl.required' => 'Callback URL gereklidir.',
            'callbackUrl.url' => 'Callback URL geçerli bir URL olmalıdır.',
            'paymentCard.required' => 'Ödeme kartı bilgileri gereklidir.',
            'buyer.required' => 'Alıcı bilgileri gereklidir.',
            'buyer.email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'shippingAddress.required' => 'Teslimat adresi gereklidir.',
            'billingAddress.required' => 'Fatura adresi gereklidir.',
            'basketItems.required' => 'Sepet öğeleri gereklidir.',
            'basketItems.*.itemType.in' => 'Öğe tipi PHYSICAL veya VIRTUAL olmalıdır.',
        ];
    }
}
