<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReplyAnonymousMessageRequest extends FormRequest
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
            'reply' => 'required|string|min:10|max:5000',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'reply.required' => 'Yanıt gereklidir',
            'reply.string' => 'Yanıt metin olmalıdır',
            'reply.min' => 'Yanıt en az 10 karakter olmalıdır',
            'reply.max' => 'Yanıt en fazla 5000 karakter olmalıdır',
        ];
    }
}
