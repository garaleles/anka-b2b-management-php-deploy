<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SoftDeleteOrderRequest extends FormRequest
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
            'delete_reason' => 'sometimes|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'delete_reason.string' => 'Silme sebebi metin olmalıdır',
        ];
    }
}
