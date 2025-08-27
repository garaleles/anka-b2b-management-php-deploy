<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketResponseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'ticketId' => 'sometimes|uuid|exists:tickets,id',
            'content' => 'sometimes|string|max:5000',
            'images' => 'sometimes|array',
            'images.*.url' => 'required|string',
            'images.*.public_id' => 'nullable|string',
            'documents' => 'sometimes|array',
            'documents.*.url' => 'required|string',
            'documents.*.name' => 'required|string',
            'documents.*.type' => 'required|string',
            'documents.*.public_id' => 'nullable|string',
            'isAdminResponse' => 'sometimes|boolean',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'ticketId.uuid' => 'Ticket ID\'si geçerli bir UUID olmalıdır.',
            'ticketId.exists' => 'Belirtilen ticket bulunamadı.',
            
            'content.string' => 'Yanıt içeriği metin olmalıdır.',
            'content.max' => 'Yanıt içeriği en fazla 5000 karakter olabilir.',
            
            'images.array' => 'Resimler dizi formatında olmalıdır.',
            'images.*.url.required' => 'Resim URL\'si zorunludur.',
            'images.*.url.string' => 'Resim URL\'si metin olmalıdır.',
            
            'documents.array' => 'Belgeler dizi formatında olmalıdır.',
            'documents.*.url.required' => 'Belge URL\'si zorunludur.',
            'documents.*.url.string' => 'Belge URL\'si metin olmalıdır.',
            'documents.*.name.required' => 'Belge adı zorunludur.',
            'documents.*.name.string' => 'Belge adı metin olmalıdır.',
            'documents.*.type.required' => 'Belge türü zorunludur.',
            'documents.*.type.string' => 'Belge türü metin olmalıdır.',
            
            'isAdminResponse.boolean' => 'Admin yanıt durumu true/false olmalıdır.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'ticketId' => 'ticket',
            'content' => 'yanıt içeriği',
            'images' => 'resimler',
            'documents' => 'belgeler',
            'isAdminResponse' => 'admin yanıt durumu',
        ];
    }
}
