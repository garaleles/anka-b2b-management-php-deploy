<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateIyzipayInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // You may want to add authorization logic here
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'api_key' => 'required|string|min:1|max:500',
            'secret_key' => 'required|string|min:1|max:500',
            'base_url' => 'sometimes|url',
            'installment' => 'sometimes|integer|min:1|max:12',
            'is_test_mode' => 'sometimes|boolean',
            'currency' => 'sometimes|string|in:TRY,USD,EUR',
            'is_active' => 'sometimes|boolean',
            'installment_options' => 'sometimes|array',
            'installment_options.*.count' => 'required_with:installment_options|integer|min:1|max:12',
            'installment_options.*.min_amount' => 'required_with:installment_options|numeric|min:0',
            'installment_options.*.max_amount' => 'required_with:installment_options|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Konfigürasyon adı gereklidir.',
            'name.min' => 'Konfigürasyon adı en az 2 karakter olmalıdır.',
            'name.max' => 'Konfigürasyon adı en fazla 100 karakter olmalıdır.',
            'api_key.required' => 'API Key gereklidir.',
            'api_key.min' => 'API Key en az 1 karakter olmalıdır.',
            'api_key.max' => 'API Key en fazla 500 karakter olmalıdır.',
            'secret_key.required' => 'Secret Key gereklidir.',
            'secret_key.min' => 'Secret Key en az 1 karakter olmalıdır.',
            'secret_key.max' => 'Secret Key en fazla 500 karakter olmalıdır.',
            'base_url.url' => 'Base URL geçerli bir URL olmalıdır.',
            'installment.integer' => 'Taksit sayısı tam sayı olmalıdır.',
            'installment.min' => 'Taksit sayısı en az 1 olmalıdır.',
            'installment.max' => 'Taksit sayısı en fazla 12 olmalıdır.',
            'currency.in' => 'Para birimi TRY, USD veya EUR olmalıdır.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'base_url' => $this->base_url ?: 'https://sandbox-api.iyzipay.com',
            'installment' => $this->installment ?: 1,
            'is_test_mode' => $this->is_test_mode ?? true,
            'currency' => $this->currency ?: 'TRY',
            'is_active' => $this->is_active ?? true,
            'installment_options' => $this->installment_options ?: [],
        ]);
    }
}
