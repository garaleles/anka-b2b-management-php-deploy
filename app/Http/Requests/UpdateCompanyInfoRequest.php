<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|min:2|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|min:5|max:50',
            'email' => 'nullable|email',
            'tax_office' => 'nullable|string|min:2|max:255',
            'tax_number' => 'nullable|string|min:5|max:50',
            'google_maps_api_key' => 'nullable|string',
            'location_lat' => 'nullable|numeric',
            'location_lng' => 'nullable|numeric',
            
            // Bank 1 bilgileri
            'bank1_name' => 'nullable|string',
            'bank1_account_holder' => 'nullable|string',
            'bank1_account_number' => 'nullable|string',
            'bank1_iban' => 'nullable|string',
            
            // Bank 2 bilgileri
            'bank2_name' => 'nullable|string',
            'bank2_account_holder' => 'nullable|string',
            'bank2_account_number' => 'nullable|string',
            'bank2_iban' => 'nullable|string',
            
            // Sosyal medya linkları
            'whatsapp' => 'nullable|string',
            'facebook' => 'nullable|string',
            'twitter' => 'nullable|string',
            'instagram' => 'nullable|string',
            'youtube' => 'nullable|string',
            'linkedin' => 'nullable|string',
            
            // İçerik bilgileri
            'footer_text' => 'nullable|string',
            'about' => 'nullable|string',
            
            // Logo bilgileri
            'logo_public_id' => 'nullable|string',
            'logo_url' => 'nullable|string',
            
            // Favicon bilgileri
            'favicon_public_id' => 'nullable|string',
            'favicon_url' => 'nullable|string',
            
            // E-ticaret ayarları
            'vat_included' => 'nullable|boolean',
            'free_shipping_limit' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            
            // File uploads
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // 5MB
            'favicon' => 'nullable|file|mimes:ico,png,jpg,jpeg,gif,webp|max:2048', // 2MB
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Şirket adı string olmalıdır',
            'name.min' => 'Şirket adı en az 2 karakter olmalıdır',
            'name.max' => 'Şirket adı en fazla 255 karakter olmalıdır',
            
            'address.string' => 'Adres string olmalıdır',
            
            'phone.string' => 'Telefon string olmalıdır',
            'phone.min' => 'Telefon en az 5 karakter olmalıdır',
            'phone.max' => 'Telefon en fazla 50 karakter olmalıdır',
            
            'email.email' => 'Geçerli bir email adresi giriniz',
            
            'tax_office.string' => 'Vergi dairesi string olmalıdır',
            'tax_office.min' => 'Vergi dairesi en az 2 karakter olmalıdır',
            'tax_office.max' => 'Vergi dairesi en fazla 255 karakter olmalıdır',
            
            'tax_number.string' => 'Vergi numarası string olmalıdır',
            'tax_number.min' => 'Vergi numarası en az 5 karakter olmalıdır',
            'tax_number.max' => 'Vergi numarası en fazla 50 karakter olmalıdır',
            
            'google_maps_api_key.string' => 'Google Maps API anahtarı string olmalıdır',
            
            'location_lat.numeric' => 'Lokasyon enlem değeri sayı olmalıdır',
            'location_lng.numeric' => 'Lokasyon boylam değeri sayı olmalıdır',
            
            'vat_included.boolean' => 'KDV dahil/hariç seçimi boolean olmalıdır',
            
            'free_shipping_limit.numeric' => 'Ücretsiz kargo limiti sayı olmalıdır',
            'free_shipping_limit.min' => 'Ücretsiz kargo limiti 0 veya pozitif olmalıdır',
            
            'shipping_cost.numeric' => 'Kargo ücreti sayı olmalıdır',
            'shipping_cost.min' => 'Kargo ücreti 0 veya pozitif olmalıdır',
            
            'logo.image' => 'Logo bir resim dosyası olmalıdır',
            'logo.mimes' => 'Logo jpeg, jpg, png, gif veya webp formatında olmalıdır',
            'logo.max' => 'Logo dosyası en fazla 5MB olmalıdır',
            
            'favicon.file' => 'Favicon bir dosya olmalıdır',
            'favicon.mimes' => 'Favicon ico, png, jpg, jpeg, gif veya webp formatında olmalıdır',
            'favicon.max' => 'Favicon dosyası en fazla 2MB olmalıdır',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Boolean değerleri düzelt
        if ($this->has('vat_included')) {
            $this->merge([
                'vat_included' => filter_var($this->vat_included, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            ]);
        }

        // Numeric değerleri düzelt
        $numericFields = ['location_lat', 'location_lng', 'free_shipping_limit', 'shipping_cost'];
        
        foreach ($numericFields as $field) {
            if ($this->has($field) && is_numeric($this->input($field))) {
                $this->merge([
                    $field => (float) $this->input($field)
                ]);
            }
        }
    }
}