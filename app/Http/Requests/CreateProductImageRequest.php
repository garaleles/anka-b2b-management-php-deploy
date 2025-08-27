<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductImageRequest extends FormRequest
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
            'public_id' => [
                'nullable',
                'string',
                'max:255'
            ],
            'url' => [
                'required',
                'string',
                'url',
                'max:500'
            ],
            'order' => [
                'nullable',
                'integer',
                'min:0'
            ],
            'is_main' => [
                'nullable',
                'boolean'
            ],
            'product_id' => [
                'required',
                'uuid',
                'exists:products,id'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'public_id.string' => 'Public ID metin olmalıdır',
            'public_id.max' => 'Public ID maksimum 255 karakter olabilir',
            
            'url.required' => 'URL gereklidir',
            'url.string' => 'URL metin olmalıdır',
            'url.url' => 'Geçerli bir URL giriniz',
            'url.max' => 'URL maksimum 500 karakter olabilir',
            
            'order.integer' => 'Sıra numarası geçerli bir sayı olmalıdır',
            'order.min' => 'Sıra numarası negatif olamaz',
            
            'is_main.boolean' => 'Ana resim durumu boolean olmalıdır',
            
            'product_id.required' => 'Ürün ID gereklidir',
            'product_id.uuid' => 'Geçerli bir ürün ID\'si giriniz',
            'product_id.exists' => 'Belirtilen ürün bulunamadı'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'order' => $this->order ?? 0,
            'is_main' => $this->is_main ?? false,
        ]);
    }
}
