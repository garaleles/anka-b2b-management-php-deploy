<?php

namespace App\Http\Requests;

use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unitId = $this->route('unit') ?? $this->route('id');
        
        return [
            'name' => [
                'sometimes',
                'string',
                'min:1',
                'max:50',
                Rule::unique('units', 'name')->ignore($unitId)
            ],
            'abbreviation' => [
                'sometimes',
                'string',
                'min:1',
                'max:10',
                Rule::unique('units', 'abbreviation')->ignore($unitId)
            ],
            'description' => 'sometimes|nullable|string',
            'type' => [
                'sometimes',
                'nullable',
                Rule::in([
                    Unit::TYPE_ADET,
                    Unit::TYPE_AGIRLIK,
                    Unit::TYPE_HACIM,
                    Unit::TYPE_UZUNLUK,
                    Unit::TYPE_ALAN,
                    Unit::TYPE_PAKET,
                    Unit::TYPE_KOLI,
                    Unit::TYPE_DUZINE,
                    Unit::TYPE_KUTU,
                    Unit::TYPE_SET,
                    Unit::TYPE_DIGER,
                ])
            ],
            'base_unit_id' => [
                'sometimes',
                'nullable',
                'uuid',
                'exists:units,id',
                Rule::notIn([$unitId]) // Kendisine temel birim olamaz
            ],
            'conversion_factor' => 'sometimes|nullable|numeric|min:0.000001|decimal:0,6',
            'is_active' => 'sometimes|nullable|boolean',
            'order' => 'sometimes|nullable|integer|min:0',
            'icon' => 'sometimes|nullable|string',
            'created_by_id' => 'sometimes|nullable|uuid|exists:users,id',
            'updated_by_id' => 'sometimes|nullable|uuid|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Birim adı metin olmalıdır',
            'name.min' => 'Birim adı en az 1 karakter olmalıdır',
            'name.max' => 'Birim adı en fazla 50 karakter olmalıdır',
            'name.unique' => 'Bu birim adı zaten kullanılıyor',
            
            'abbreviation.string' => 'Birim kısaltması metin olmalıdır',
            'abbreviation.min' => 'Birim kısaltması en az 1 karakter olmalıdır',
            'abbreviation.max' => 'Birim kısaltması en fazla 10 karakter olmalıdır',
            'abbreviation.unique' => 'Bu birim kısaltması zaten kullanılıyor',
            
            'description.string' => 'Açıklama metin olmalıdır',
            
            'type.in' => 'Geçerli bir birim türü seçiniz',
            
            'base_unit_id.uuid' => 'Geçerli bir temel birim ID\'si giriniz',
            'base_unit_id.exists' => 'Seçilen temel birim bulunamadı',
            'base_unit_id.not_in' => 'Bir birim kendisine temel birim olamaz',
            
            'conversion_factor.numeric' => 'Dönüşüm faktörü geçerli bir sayı olmalıdır',
            'conversion_factor.min' => 'Dönüşüm faktörü çok küçük',
            'conversion_factor.decimal' => 'Dönüşüm faktörü en fazla 6 ondalık basamağa sahip olabilir',
            
            'is_active.boolean' => 'Aktif durumu boolean olmalıdır',
            
            'order.integer' => 'Sıra numarası sayı olmalıdır',
            'order.min' => 'Sıra numarası 0 veya daha büyük olmalıdır',
            
            'icon.string' => 'İkon metin olmalıdır',
            
            'created_by_id.uuid' => 'Geçerli bir kullanıcı ID\'si giriniz',
            'created_by_id.exists' => 'Seçilen kullanıcı bulunamadı',
            
            'updated_by_id.uuid' => 'Geçerli bir kullanıcı ID\'si giriniz',
            'updated_by_id.exists' => 'Seçilen kullanıcı bulunamadı',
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

        // Decimal değerleri düzelt
        if ($this->has('conversion_factor')) {
            $this->merge([
                'conversion_factor' => is_numeric($this->conversion_factor) ? (float) $this->conversion_factor : null
            ]);
        }
    }
}
