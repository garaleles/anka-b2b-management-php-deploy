<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\CorporatePageType;

class CreateCorporatePageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $pageTypes = collect(CorporatePageType::cases())->pluck('value')->toArray();

        return [
            'type' => ['nullable', 'string', 'in:' . implode(',', $pageTypes)],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'type.in' => 'Geçersiz sayfa tipi.',
            'title.required' => 'Başlık zorunludur.',
            'title.max' => 'Başlık en fazla 255 karakter olabilir.',
            'content.required' => 'İçerik zorunludur.',
            'meta_title.max' => 'Meta başlık en fazla 255 karakter olabilir.',
            'meta_description.max' => 'Meta açıklama en fazla 500 karakter olabilir.',
        ];
    }
}
