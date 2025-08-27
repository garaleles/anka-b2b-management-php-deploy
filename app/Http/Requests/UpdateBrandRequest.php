<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $brandId = $this->route('brand'); // Route parameter'dan brand ID'sini al

        return [
            'name' => [
                'sometimes',
                'string',
                'min:1',
                'max:50',
                Rule::unique('brands', 'name')->ignore($brandId)
            ],
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // 5MB
            'website' => 'nullable|url',
            'country' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Marka adı metin olmalıdır',
            'name.min' => 'Marka adı en az 1 karakter olmalıdır',
            'name.max' => 'Marka adı en fazla 50 karakter olmalıdır',
            'name.unique' => 'Bu marka adı zaten kullanılıyor',
            
            'description.string' => 'Açıklama metin olmalıdır',
            
            'logo.image' => 'Logo bir resim dosyası olmalıdır',
            'logo.mimes' => 'Logo jpeg, jpg, png, gif veya webp formatında olmalıdır',
            'logo.max' => 'Logo dosyası en fazla 5MB olmalıdır',
            
            'website.url' => 'Geçerli bir website URL\'si giriniz',
            
            'country.string' => 'Ülke metin olmalıdır',
            
            'is_active.boolean' => 'Aktif durumu boolean olmalıdır',
            
            'order.integer' => 'Sıra numarası sayı olmalıdır',
            'order.min' => 'Sıra numarası 0 veya daha büyük olmalıdır',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Boolean değerleri düzelt
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            ]);
        }

        // Integer değerleri düzelt
        if ($this->has('order')) {
            $this->merge([
                'order' => is_numeric($this->order) ? (int) $this->order : null
            ]);
        }
    }
}