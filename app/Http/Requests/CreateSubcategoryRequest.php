<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // 5MB
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
            'category_id' => 'required|uuid|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Alt kategori adı gereklidir',
            'name.string' => 'Alt kategori adı metin olmalıdır',
            'name.min' => 'Alt kategori adı en az 1 karakter olmalıdır',
            'name.max' => 'Alt kategori adı en fazla 50 karakter olmalıdır',
            
            'description.string' => 'Açıklama metin olmalıdır',
            
            'image.image' => 'Resim bir resim dosyası olmalıdır',
            'image.mimes' => 'Resim jpeg, jpg, png, gif veya webp formatında olmalıdır',
            'image.max' => 'Resim dosyası en fazla 5MB olmalıdır',
            
            'is_active.boolean' => 'Aktiflik durumu boolean olmalıdır',
            
            'order.integer' => 'Sıra numarası sayı olmalıdır',
            'order.min' => 'Sıra numarası 0 veya daha büyük olmalıdır',
            
            'category_id.required' => 'Ana kategori ID gereklidir',
            'category_id.uuid' => 'Geçerli bir kategori ID giriniz',
            'category_id.exists' => 'Ana kategori bulunamadı',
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