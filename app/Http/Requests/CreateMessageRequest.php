<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMessageRequest extends FormRequest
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
            'sender_id' => 'required|uuid',
            'receiver_id' => 'required|uuid',
            'content' => 'required|string|min:1|max:5000',
            'is_read' => 'sometimes|boolean',
            'timestamp' => 'sometimes|date',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'sender_id.required' => 'Gönderen ID\'si gereklidir',
            'sender_id.uuid' => 'Geçerli bir gönderen ID\'si giriniz',
            'receiver_id.required' => 'Alıcı ID\'si gereklidir',
            'receiver_id.uuid' => 'Geçerli bir alıcı ID\'si giriniz',
            'content.required' => 'İçerik gereklidir',
            'content.string' => 'İçerik metin olmalıdır',
            'content.min' => 'İçerik en az 1 karakter olmalıdır',
            'content.max' => 'İçerik en fazla 5000 karakter olmalıdır',
            'is_read.boolean' => 'Okundu durumu boolean olmalıdır',
            'timestamp.date' => 'Geçerli bir tarih formatı giriniz',
        ];
    }
}
