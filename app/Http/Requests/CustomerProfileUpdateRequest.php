<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Normalize incoming data before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->email ? mb_strtolower(trim($this->email)) : null,
            'name' => $this->name ? trim($this->name) : null,
            'lastname' => $this->lastname ? trim($this->lastname) : null,
            'phone' => $this->phone ? trim($this->phone) : null,
            'companyname' => $this->companyname ? trim($this->companyname) : null,
            'taxoffice' => $this->taxoffice ? trim($this->taxoffice) : null,
            'taxnumber' => $this->taxnumber ? trim($this->taxnumber) : null,
            'type' => $this->type ? trim($this->type) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'companyname' => ['nullable', 'string', 'max:255'],
            'taxoffice' => ['nullable', 'string', 'max:255'],
            'taxnumber' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'in:individual,corporate'],
            'profile_pic' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Ad',
            'lastname' => 'Soyad',
            'email' => 'E-posta',
            'phone' => 'Telefon',
            'companyname' => 'Şirket Adı',
            'taxoffice' => 'Vergi Dairesi',
            'taxnumber' => 'Vergi Numarası',
            'type' => 'Hesap Türü',
            'profile_pic' => 'Profil Fotoğrafı',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor.',
            'profile_pic.image' => 'Profil fotoğrafı geçerli bir resim dosyası olmalıdır.',
            'profile_pic.mimes' => 'Profil fotoğrafı jpeg, png, jpg veya gif formatında olmalıdır.',
            'profile_pic.max' => 'Profil fotoğrafı maksimum 2MB olabilir.',
            'type.in' => 'Hesap türü bireysel veya kurumsal olmalıdır.',
        ];
    }
}
