<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QueryHomeContentRequest extends FormRequest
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
            'is_active' => 'nullable|boolean',
            'search' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'is_active.boolean' => 'Aktiflik durumu boolean olmalıdır',
            'search.string' => 'Arama terimi metin olmalıdır',
        ];
    }
}
