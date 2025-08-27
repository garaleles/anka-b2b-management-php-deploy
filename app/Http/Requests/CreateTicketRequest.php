<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\TicketStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketCategory;

class CreateTicketRequest extends FormRequest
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
            'title' => 'required|string|max:100',
            'content' => 'required|string|max:2000',
            'status' => 'nullable|string|in:' . implode(',', TicketStatus::values()),
            'priority' => ['required', 'string', Rule::in(['düşük', 'normal', 'yüksek', 'acil'])],
            'category' => ['required', 'string', Rule::in(['teknik', 'sipariş', 'ödeme', 'iade', 'diğer'])],
            'images' => 'nullable|array',
            'images.*.url' => 'required|string',
            'images.*.public_id' => 'nullable|string',
            'documents' => 'nullable|array',
            'documents.*.url' => 'required|string',
            'documents.*.name' => 'required|string',
            'documents.*.type' => 'required|string',
            'documents.*.public_id' => 'nullable|string',
            'lastResponseDate' => 'nullable|date',
            'lastResponseById' => 'nullable|uuid|exists:users,id',
            'isAdminResponded' => 'nullable|boolean',
            'closedAt' => 'nullable|date',
            'solvedAt' => 'nullable|date',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Başlık alanı zorunludur.',
            'title.string' => 'Başlık metin olmalıdır.',
            'title.max' => 'Başlık en fazla 100 karakter olabilir.',
            
            'content.required' => 'İçerik alanı zorunludur.',
            'content.string' => 'İçerik metin olmalıdır.',
            'content.max' => 'İçerik en fazla 2000 karakter olabilir.',
            
            'status.in' => 'Geçerli bir ticket durumu seçiniz.',
            'priority.in' => 'Geçerli bir öncelik seviyesi seçiniz.',
            'category.in' => 'Geçerli bir kategori seçiniz.',
            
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
            
            'lastResponseDate.date' => 'Son yanıt tarihi geçerli bir tarih olmalıdır.',
            'lastResponseById.uuid' => 'Son yanıt veren kullanıcı ID\'si geçerli bir UUID olmalıdır.',
            'lastResponseById.exists' => 'Belirtilen kullanıcı bulunamadı.',
            
            'isAdminResponded.boolean' => 'Admin yanıt durumu true/false olmalıdır.',
            
            'closedAt.date' => 'Kapatılma tarihi geçerli bir tarih olmalıdır.',
            'solvedAt.date' => 'Çözülme tarihi geçerli bir tarih olmalıdır.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'başlık',
            'content' => 'içerik',
            'status' => 'durum',
            'priority' => 'öncelik',
            'category' => 'kategori',
            'images' => 'resimler',
            'documents' => 'belgeler',
            'lastResponseDate' => 'son yanıt tarihi',
            'lastResponseById' => 'son yanıt veren',
            'isAdminResponded' => 'admin yanıt durumu',
            'closedAt' => 'kapatılma tarihi',
            'solvedAt' => 'çözülme tarihi',
        ];
    }
}
