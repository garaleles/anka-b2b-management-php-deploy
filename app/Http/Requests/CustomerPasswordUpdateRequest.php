<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class CustomerPasswordUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }

    public function attributes(): array
    {
        return [
            'current_password' => 'Mevcut Şifre',
            'password' => 'Yeni Şifre',
            'password_confirmation' => 'Yeni Şifre Onayı',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Mevcut şifre yanlış.',
            'password.confirmed' => 'Yeni şifre onayı eşleşmiyor.',
            'password.min' => 'Yeni şifre en az :min karakter olmalıdır.',
        ];
    }
}
