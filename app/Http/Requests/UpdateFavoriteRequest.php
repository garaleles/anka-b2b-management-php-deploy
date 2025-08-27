<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFavoriteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled in controller
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'sometimes',
                'uuid',
                'exists:users,id'
            ],
            'product_id' => [
                'sometimes',
                'uuid',
                'exists:products,id'
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_id.uuid' => 'Geçerli bir kullanıcı ID\'si giriniz.',
            'user_id.exists' => 'Belirtilen kullanıcı bulunamadı.',
            'product_id.uuid' => 'Geçerli bir ürün ID\'si giriniz.',
            'product_id.exists' => 'Belirtilen ürün bulunamadı.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'kullanıcı',
            'product_id' => 'ürün',
        ];
    }
}
