<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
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
            'shipping_address' => 'required|array',
            'shipping_address.address_name' => 'required|string|max:255',
            'shipping_address.name' => 'required|string|max:255',
            'shipping_address.lastname' => 'required|string|max:255',
            'shipping_address.phone' => 'required|string|max:20',
            'shipping_address.address' => 'required|string|max:500',
            'shipping_address.district' => 'required|string|max:255',
            'shipping_address.city' => 'required|string|max:255',
            'shipping_address.postal_code' => 'nullable|string|max:10',
            'payment_method' => [
                'required',
                'string',
                'in:' . Order::PAYMENT_METHOD_CARI_HESAP . ',' . 
                       Order::PAYMENT_METHOD_HAVALE . ',' . 
                       Order::PAYMENT_METHOD_KREDI_KARTI
            ],
            'notes' => 'nullable|string|max:1000',
            
            // Kredi kartı bilgileri (sadece kredi kartı ödemesi seçildiğinde)
            'credit_card' => 'required_if:payment_method,' . Order::PAYMENT_METHOD_KREDI_KARTI . '|array',
            'credit_card.cardHolderName' => 'required_if:payment_method,' . Order::PAYMENT_METHOD_KREDI_KARTI . '|string|max:255',
            'credit_card.cardNumber' => 'required_if:payment_method,' . Order::PAYMENT_METHOD_KREDI_KARTI . '|string|min:16|max:19',
            'credit_card.expireMonth' => 'required_if:payment_method,' . Order::PAYMENT_METHOD_KREDI_KARTI . '|string|size:2',
            'credit_card.expireYear' => 'required_if:payment_method,' . Order::PAYMENT_METHOD_KREDI_KARTI . '|string|size:4',
            'credit_card.cvc' => 'required_if:payment_method,' . Order::PAYMENT_METHOD_KREDI_KARTI . '|string|min:3|max:4',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'shipping_address.required' => 'Teslimat adresi gereklidir.',
            'shipping_address.array' => 'Teslimat adresi geçerli bir format olmalıdır.',
            'shipping_address.address_name.required' => 'Adres adı gereklidir.',
            'shipping_address.name.required' => 'Ad gereklidir.',
            'shipping_address.lastname.required' => 'Soyad gereklidir.',
            'shipping_address.phone.required' => 'Telefon numarası gereklidir.',
            'shipping_address.address.required' => 'Adres gereklidir.',
            'shipping_address.district.required' => 'İlçe gereklidir.',
            'shipping_address.city.required' => 'İl gereklidir.',
            'payment_method.required' => 'Ödeme yöntemi seçilmelidir.',
            'payment_method.in' => 'Geçersiz ödeme yöntemi.',
            
            // Kredi kartı hata mesajları
            'credit_card.required_if' => 'Kredi kartı bilgileri gereklidir.',
            'credit_card.cardHolderName.required_if' => 'Kart sahibinin adı gereklidir.',
            'credit_card.cardNumber.required_if' => 'Kart numarası gereklidir.',
            'credit_card.cardNumber.min' => 'Kart numarası en az 16 haneli olmalıdır.',
            'credit_card.expireMonth.required_if' => 'Kartın son kullanma ayı gereklidir.',
            'credit_card.expireYear.required_if' => 'Kartın son kullanma yılı gereklidir.',
            'credit_card.cvc.required_if' => 'CVC kodu gereklidir.',
            'credit_card.cvc.min' => 'CVC kodu en az 3 haneli olmalıdır.',
        ];
    }
}