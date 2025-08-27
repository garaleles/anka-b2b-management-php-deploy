<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAnonymousMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email',
            'phone' => 'sometimes|string|min:10|max:20',
            'subject' => 'required|string|min:5|max:200',
            'message' => 'required|string|min:10|max:5000',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Ad soyad gereklidir',
            'name.string' => 'Ad soyad metin olmalıdır',
            'name.min' => 'Ad soyad en az 2 karakter olmalıdır',
            'name.max' => 'Ad soyad en fazla 100 karakter olmalıdır',
            'email.required' => 'E-posta adresi gereklidir',
            'email.email' => 'Geçerli bir e-posta adresi giriniz',
            'phone.string' => 'Telefon metin olmalıdır',
            'phone.min' => 'Telefon en az 10 karakter olmalıdır',
            'phone.max' => 'Telefon en fazla 20 karakter olmalıdır',
            'subject.required' => 'Konu gereklidir',
            'subject.string' => 'Konu metin olmalıdır',
            'subject.min' => 'Konu en az 5 karakter olmalıdır',
            'subject.max' => 'Konu en fazla 200 karakter olmalıdır',
            'message.required' => 'Mesaj gereklidir',
            'message.string' => 'Mesaj metin olmalıdır',
            'message.min' => 'Mesaj en az 10 karakter olmalıdır',
            'message.max' => 'Mesaj en fazla 5000 karakter olmalıdır',
        ];
    }
}
