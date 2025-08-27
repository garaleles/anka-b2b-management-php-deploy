<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmailConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'host' => 'sometimes|string|max:255',
            'port' => 'sometimes|integer|min:1|max:65535',
            'secure' => 'sometimes|boolean',
            'user' => 'sometimes|string|max:255',
            'password' => 'sometimes|string|max:255',
            'from_name' => 'sometimes|string|max:255',
            'from_address' => 'sometimes|email|max:255',
            'frontend_url' => 'sometimes|nullable|url|max:255',
            'admin_notification_email' => 'sometimes|nullable|email|max:255',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'host.string' => 'SMTP sunucu adresi metin olmalıdır',
            'host.max' => 'SMTP sunucu adresi en fazla 255 karakter olmalıdır',
            
            'port.integer' => 'SMTP sunucu portu sayı olmalıdır',
            'port.min' => 'SMTP sunucu portu 1 veya daha büyük olmalıdır',
            'port.max' => 'SMTP sunucu portu 65535 veya daha küçük olmalıdır',
            
            'secure.boolean' => 'Güvenli bağlantı durumu boolean olmalıdır',
            
            'user.string' => 'SMTP kullanıcı adı metin olmalıdır',
            'user.max' => 'SMTP kullanıcı adı en fazla 255 karakter olmalıdır',
            
            'password.string' => 'SMTP şifresi metin olmalıdır',
            'password.max' => 'SMTP şifresi en fazla 255 karakter olmalıdır',
            
            'from_name.string' => 'Gönderici adı metin olmalıdır',
            'from_name.max' => 'Gönderici adı en fazla 255 karakter olmalıdır',
            
            'from_address.email' => 'Geçerli bir e-posta adresi giriniz',
            'from_address.max' => 'Gönderici e-posta adresi en fazla 255 karakter olmalıdır',
            
            'frontend_url.url' => 'Geçerli bir URL giriniz',
            'frontend_url.max' => 'Frontend URL en fazla 255 karakter olmalıdır',
            
            'is_active.boolean' => 'Aktif durumu boolean olmalıdır',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Boolean değerleri düzelt
        if ($this->has('secure')) {
            $this->merge([
                'secure' => filter_var($this->secure, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            ]);
        }

        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            ]);
        }

        // Integer değerleri düzelt
        if ($this->has('port')) {
            $this->merge([
                'port' => is_numeric($this->port) ? (int) $this->port : null
            ]);
        }

        // Boş string'leri null'a çevir
        $mergeData = [];
        if ($this->has('frontend_url') && $this->frontend_url === '') {
            $mergeData['frontend_url'] = null;
        }
        if ($this->has('admin_notification_email') && $this->admin_notification_email === '') {
            $mergeData['admin_notification_email'] = null;
        }
        
        if (!empty($mergeData)) {
            $this->merge($mergeData);
        }
    }
}
