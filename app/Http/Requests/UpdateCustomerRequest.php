<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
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
        $customerId = $this->route('id') ?? $this->route('customer');

        return [
            'companyname' => ['nullable', 'string', 'max:100'],
            'name' => ['sometimes', 'required', 'string', 'max:50'],
            'lastname' => ['sometimes', 'required', 'string', 'max:50'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($customerId),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'taxoffice' => ['nullable', 'string', 'max:50'],
            'taxnumber' => ['nullable', 'string', 'max:11'],
            'type' => ['sometimes', 'required', Rule::in([User::TYPE_INDIVIDUAL, User::TYPE_CORPORATE])],
            'is_verified' => ['boolean'],
            'discount_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'companyname.max' => 'Şirket adı en fazla 100 karakter olabilir',
            'name.required' => 'Ad alanı zorunludur',
            'name.max' => 'Ad en fazla 50 karakter olabilir',
            'lastname.required' => 'Soyad alanı zorunludur',
            'lastname.max' => 'Soyad en fazla 50 karakter olabilir',
            'email.required' => 'E-posta adresi zorunludur',
            'email.email' => 'Geçerli bir e-posta adresi giriniz',
            'email.unique' => 'Bu e-posta adresi zaten kullanımda',
            'phone.max' => 'Telefon numarası en fazla 20 karakter olabilir',
            'password.min' => 'Şifre en az 8 karakter olmalıdır',
            'taxoffice.max' => 'Vergi dairesi en fazla 50 karakter olabilir',
            'taxnumber.max' => 'Vergi numarası en fazla 11 karakter olabilir',
            'type.required' => 'Müşteri tipi zorunludur',
            'type.in' => 'Geçersiz müşteri tipi',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Remove password if empty
        if ($this->has('password') && empty($this->input('password'))) {
            $this->request->remove('password');
        }

        // Set default verification status
        if ($this->has('is_verified')) {
            $this->merge([
                'is_verified' => $this->boolean('is_verified'),
            ]);
        }
    }
}
