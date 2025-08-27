<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|uuid|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Ürün ID gereklidir',
            'product_id.uuid' => 'Geçerli bir ürün ID giriniz',
            'product_id.exists' => 'Ürün bulunamadı',
            
            'quantity.required' => 'Miktar gereklidir',
            'quantity.integer' => 'Miktar sayı olmalıdır',
            'quantity.min' => 'Miktar en az 1 olmalıdır',
        ];
    }
}