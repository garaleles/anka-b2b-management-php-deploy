<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateRefundRequest extends FormRequest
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
            'refund_type' => 'required|in:full,partial,shipping_only',
            'refund_method' => 'required|in:credit_card,bank_transfer',
            'amount' => 'required|numeric|min:0',
            'payment_id' => 'sometimes|string',
            'iban' => 'sometimes|string|size:26',
            'account_number' => 'sometimes|string',
            'bank_name' => 'sometimes|string',
            'account_holder' => 'sometimes|string',
            'receipt_number' => 'sometimes|string',
            'transfer_date' => 'sometimes|date',
            'reason' => 'sometimes|string',
            'admin_notes' => 'sometimes|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'refund_type.required' => 'İade türü gereklidir',
            'refund_type.in' => 'Geçerli bir iade türü seçiniz',
            'refund_method.required' => 'İade yöntemi gereklidir',
            'refund_method.in' => 'Geçerli bir iade yöntemi seçiniz',
            'amount.required' => 'İade tutarı gereklidir',
            'amount.numeric' => 'İade tutarı geçerli bir sayı olmalıdır',
            'amount.min' => 'İade tutarı negatif olamaz',
            'payment_id.string' => 'Ödeme ID metin olmalıdır',
            'iban.string' => 'IBAN numarası metin olmalıdır',
            'iban.size' => 'IBAN numarası 26 karakter olmalıdır',
            'account_number.string' => 'Hesap numarası metin olmalıdır',
            'bank_name.string' => 'Banka adı metin olmalıdır',
            'account_holder.string' => 'Hesap sahibi adı metin olmalıdır',
            'receipt_number.string' => 'Dekont numarası metin olmalıdır',
            'transfer_date.date' => 'Geçerli bir tarih giriniz',
            'reason.string' => 'İade sebebi metin olmalıdır',
            'admin_notes.string' => 'Admin notları metin olmalıdır',
        ];
    }
}
