<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     */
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

    /**
     * Get custom attribute names for validation errors.
     */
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

    /**
     * Get custom validation messages.
     */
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
