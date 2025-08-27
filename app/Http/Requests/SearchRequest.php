<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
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
            'q' => [
                'nullable',
                'string',
                'min:1',
                'max:255'
            ],
            'categoryId' => [
                'nullable',
                'uuid',
                'exists:categories,id'
            ],
            'brandId' => [
                'nullable',
                'uuid',
                'exists:brands,id'
            ],
            'minPrice' => [
                'nullable',
                'numeric',
                'min:0'
            ],
            'maxPrice' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:minPrice'
            ],
            'sortBy' => [
                'nullable',
                'string',
                'in:relevance,price,price_desc,name,created_at,popularity'
            ],
            'sortOrder' => [
                'nullable',
                'string',
                'in:asc,desc,ASC,DESC'
            ],
            'limit' => [
                'nullable',
                'integer',
                'min:1',
                'max:100'
            ]
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'q.string' => 'Arama terimi metin olmalıdır',
            'q.min' => 'Arama terimi en az 1 karakter olmalıdır',
            'q.max' => 'Arama terimi en fazla 255 karakter olabilir',
            
            'categoryId.uuid' => 'Geçerli bir kategori ID\'si giriniz',
            'categoryId.exists' => 'Belirtilen kategori bulunamadı',
            
            'brandId.uuid' => 'Geçerli bir marka ID\'si giriniz',
            'brandId.exists' => 'Belirtilen marka bulunamadı',
            
            'minPrice.numeric' => 'Minimum fiyat sayısal değer olmalıdır',
            'minPrice.min' => 'Minimum fiyat 0\'dan küçük olamaz',
            
            'maxPrice.numeric' => 'Maksimum fiyat sayısal değer olmalıdır',
            'maxPrice.min' => 'Maksimum fiyat 0\'dan küçük olamaz',
            'maxPrice.gte' => 'Maksimum fiyat minimum fiyattan büyük veya eşit olmalıdır',
            
            'sortBy.in' => 'Geçerli bir sıralama kriteri seçiniz',
            'sortOrder.in' => 'Geçerli bir sıralama yönü seçiniz',
            
            'limit.integer' => 'Limit sayısal değer olmalıdır',
            'limit.min' => 'Limit en az 1 olmalıdır',
            'limit.max' => 'Limit en fazla 100 olabilir'
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'q' => 'arama terimi',
            'categoryId' => 'kategori',
            'brandId' => 'marka',
            'minPrice' => 'minimum fiyat',
            'maxPrice' => 'maksimum fiyat',
            'sortBy' => 'sıralama kriteri',
            'sortOrder' => 'sıralama yönü',
            'limit' => 'limit'
        ];
    }
}
