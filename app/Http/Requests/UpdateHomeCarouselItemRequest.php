<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomeCarouselItemRequest extends FormRequest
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
            'title' => 'sometimes|string|min:1|max:200',
            'description' => 'sometimes|string',
            'image' => 'sometimes|nullable|array',
            'button_text' => 'sometimes|nullable|string|min:1|max:100',
            'button_url' => 'sometimes|nullable|string|min:1|max:500',
            'bg_color' => 'sometimes|nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'order' => 'sometimes|nullable|integer',
            'is_active' => 'sometimes|nullable|boolean',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.string' => 'Başlık metin olmalıdır',
            'title.min' => 'Başlık en az 1 karakter olmalıdır',
            'title.max' => 'Başlık en fazla 200 karakter olmalıdır',
            'description.string' => 'Açıklama metin olmalıdır',
            'image.array' => 'Resim bilgisi geçerli formatta olmalıdır',
            'button_text.string' => 'Buton metni metin olmalıdır',
            'button_text.min' => 'Buton metni en az 1 karakter olmalıdır',
            'button_text.max' => 'Buton metni en fazla 100 karakter olmalıdır',
            'button_url.string' => 'Buton URL\'si metin olmalıdır',
            'button_url.min' => 'Buton URL\'si en az 1 karakter olmalıdır',
            'button_url.max' => 'Buton URL\'si en fazla 500 karakter olmalıdır',
            'bg_color.string' => 'Arka plan rengi metin olmalıdır',
            'bg_color.regex' => 'Geçerli bir hex renk kodu giriniz (örn: #FF0000)',
            'order.integer' => 'Sıra numarası sayı olmalıdır',
            'is_active.boolean' => 'Aktiflik durumu boolean olmalıdır',
        ];
    }
}
