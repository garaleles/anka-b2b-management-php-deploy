<?php

namespace App\Http\Requests;

use App\Models\DownloadableFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDownloadableFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'category' => [
                'sometimes',
                'nullable',
                Rule::in([
                    DownloadableFile::CATEGORY_CATALOG,
                    DownloadableFile::CATEGORY_MANUAL,
                    DownloadableFile::CATEGORY_PRICE_LIST,
                    DownloadableFile::CATEGORY_OTHER,
                ])
            ],
            'file_path' => 'sometimes|string',
            'original_file_name' => 'sometimes|string',
            'file_type' => 'sometimes|string',
            'file_size' => 'sometimes|integer|min:0',
            'is_public' => 'sometimes|nullable|boolean',
            'show_in_header' => 'sometimes|nullable|boolean',
            'order' => 'sometimes|nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'title.string' => 'Dosya başlığı metin olmalıdır',
            'title.max' => 'Dosya başlığı en fazla 255 karakter olmalıdır',
            
            'description.string' => 'Açıklama metin olmalıdır',
            
            'category.in' => 'Geçerli bir kategori seçiniz',
            
            'file_path.string' => 'Dosya yolu metin olmalıdır',
            'original_file_name.string' => 'Orijinal dosya adı metin olmalıdır',
            'file_type.string' => 'Dosya tipi metin olmalıdır',
            
            'file_size.integer' => 'Dosya boyutu sayı olmalıdır',
            'file_size.min' => 'Dosya boyutu negatif olamaz',
            
            'is_public.boolean' => 'Herkese açık durumu boolean olmalıdır',
            'show_in_header.boolean' => 'Header\'da göster durumu boolean olmalıdır',
            
            'order.integer' => 'Sıra numarası sayı olmalıdır',
            'order.min' => 'Sıra numarası negatif olamaz',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Boolean değerleri düzelt
        if ($this->has('is_public')) {
            $this->merge([
                'is_public' => filter_var($this->is_public, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            ]);
        }

        if ($this->has('show_in_header')) {
            $this->merge([
                'show_in_header' => filter_var($this->show_in_header, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            ]);
        }

        // Integer değerleri düzelt
        if ($this->has('order')) {
            $this->merge([
                'order' => is_numeric($this->order) ? (int) $this->order : null
            ]);
        }

        if ($this->has('file_size')) {
            $this->merge([
                'file_size' => is_numeric($this->file_size) ? (int) $this->file_size : null
            ]);
        }
    }
}
