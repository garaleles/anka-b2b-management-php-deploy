<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderItemRequest extends FormRequest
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
            'product_id' => 'required|uuid',
            'quantity' => 'required|numeric|min:1',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'product_id.required' => 'Ürün ID\'si gereklidir',
            'product_id.uuid' => 'Geçerli bir ürün ID\'si giriniz',
            'quantity.required' => 'Miktar gereklidir',
            'quantity.numeric' => 'Miktar geçerli bir sayı olmalıdır',
            'quantity.min' => 'Miktar en az 1 olmalıdır',
        ];
    }
}
