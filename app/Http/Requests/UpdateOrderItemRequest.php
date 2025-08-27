<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderItemRequest extends FormRequest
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
            'order_id' => 'sometimes|uuid',
            'product_id' => 'sometimes|uuid',
            'name' => 'sometimes|string|min:1|max:200',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|numeric|min:1',
            'image' => 'sometimes|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'order_id.uuid' => 'Geçerli bir sipariş ID\'si giriniz',
            'product_id.uuid' => 'Geçerli bir ürün ID\'si giriniz',
            'name.string' => 'Ürün adı metin olmalıdır',
            'name.min' => 'Ürün adı en az 1 karakter olmalıdır',
            'name.max' => 'Ürün adı en fazla 200 karakter olmalıdır',
            'price.numeric' => 'Fiyat geçerli bir sayı olmalıdır',
            'price.min' => 'Fiyat negatif olamaz',
            'quantity.numeric' => 'Miktar geçerli bir sayı olmalıdır',
            'quantity.min' => 'Miktar en az 1 olmalıdır',
            'image.string' => 'Resim URL\'si metin olmalıdır',
        ];
    }
}
