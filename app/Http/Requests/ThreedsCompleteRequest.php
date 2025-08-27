<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThreedsCompleteRequest extends FormRequest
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
            'conversationId' => 'required|string',
            'paymentId' => 'required|string',
            'conversationData' => 'sometimes|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'conversationId.required' => 'Konuşma ID gereklidir.',
            'paymentId.required' => 'Ödeme ID gereklidir.',
        ];
    }
}
