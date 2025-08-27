<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class AdminPasswordUpdateRequest extends FormRequest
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
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     */
    public function attributes(): array
    {
        return [
            'current_password' => 'Mevcut Şifre',
            'password' => 'Yeni Şifre',
            'password_confirmation' => 'Yeni Şifre Onayı',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Mevcut şifre yanlış.',
            'password.confirmed' => 'Yeni şifre onayı eşleşmiyor.',
            'password.min' => 'Yeni şifre en az :min karakter olmalıdır.',
        ];
    }
}
