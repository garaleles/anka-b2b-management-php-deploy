<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_name' => 'required|string|min:1|max:100',
            'name' => 'nullable|string|min:1|max:50',
            'lastname' => 'nullable|string|min:1|max:50',
            'phone' => 'nullable|string|min:1|max:20',
            'address' => 'required|string|min:1|max:500',
            'district' => 'required|string|min:1|max:100',
            'city' => 'required|string|min:1|max:100',
            'postal_code' => 'nullable|string|min:1|max:20',
            'is_default' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'address_name.required' => 'Adres ismi zorunludur',
            'address_name.string' => 'Adres ismi metin olmalıdır',
            'address_name.min' => 'Adres ismi en az 1 karakter olmalıdır',
            'address_name.max' => 'Adres ismi en fazla 100 karakter olmalıdır',
            
            'name.string' => 'İsim metin olmalıdır',
            'name.min' => 'İsim en az 1 karakter olmalıdır',
            'name.max' => 'İsim en fazla 50 karakter olmalıdır',
            
            'lastname.string' => 'Soyisim metin olmalıdır',
            'lastname.min' => 'Soyisim en az 1 karakter olmalıdır',
            'lastname.max' => 'Soyisim en fazla 50 karakter olmalıdır',
            
            'phone.string' => 'Telefon metin olmalıdır',
            'phone.min' => 'Telefon en az 1 karakter olmalıdır',
            'phone.max' => 'Telefon en fazla 20 karakter olmalıdır',
            
            'address.required' => 'Adres zorunludur',
            'address.string' => 'Adres metin olmalıdır',
            'address.min' => 'Adres en az 1 karakter olmalıdır',
            'address.max' => 'Adres en fazla 500 karakter olmalıdır',
            
            'district.required' => 'İlçe zorunludur',
            'district.string' => 'İlçe metin olmalıdır',
            'district.min' => 'İlçe en az 1 karakter olmalıdır',
            'district.max' => 'İlçe en fazla 100 karakter olmalıdır',
            
            'city.required' => 'İl zorunludur',
            'city.string' => 'İl metin olmalıdır',
            'city.min' => 'İl en az 1 karakter olmalıdır',
            'city.max' => 'İl en fazla 100 karakter olmalıdır',
            
            'postal_code.string' => 'Posta kodu metin olmalıdır',
            'postal_code.min' => 'Posta kodu en az 1 karakter olmalıdır',
            'postal_code.max' => 'Posta kodu en fazla 20 karakter olmalıdır',
            
            'is_default.boolean' => 'Varsayılan adres boolean olmalıdır',
        ];
    }
}