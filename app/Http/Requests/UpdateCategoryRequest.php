<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category');

        return [
            'name' => [
                'sometimes',
                'string',
                'min:1',
                'max:50',
                Rule::unique('categories', 'name')->ignore($categoryId)
            ],
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // 5MB
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Kategori adı metin olmalıdır',
            'name.min' => 'Kategori adı en az 1 karakter olmalıdır',
            'name.max' => 'Kategori adı en fazla 50 karakter olmalıdır',
            'name.unique' => 'Bu kategori adı zaten kullanılıyor',
            
            'description.string' => 'Açıklama metin olmalıdır',
            
            'image.image' => 'Resim bir resim dosyası olmalıdır',
            'image.mimes' => 'Resim jpeg, jpg, png, gif veya webp formatında olmalıdır',
            'image.max' => 'Resim dosyası en fazla 5MB olmalıdır',
            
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
        if ($this->has('order') && is_numeric($this->order)) {
            $this->merge([
                'order' => (int) $this->order
            ]);
        }
    }
}