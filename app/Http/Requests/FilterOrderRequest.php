<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterOrderRequest extends FormRequest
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
            'order_number' => 'sometimes|string',
            'user_id' => 'sometimes|uuid',
            'payment_method' => 'sometimes|in:kredi_karti,havale',
            'status' => 'sometimes|in:bekliyor,hazirlaniyor,kargolandi,teslim_edildi,iptal_edildi,iade_edildi,kismi_iade',
            'is_paid' => 'sometimes|boolean',
            'is_delivered' => 'sometimes|boolean',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date',
            'paid_start_date' => 'sometimes|date',
            'paid_end_date' => 'sometimes|date',
            'delivered_start_date' => 'sometimes|date',
            'delivered_end_date' => 'sometimes|date',
            'min_total' => 'sometimes|numeric|min:0',
            'max_total' => 'sometimes|numeric|min:0',
            'city' => 'sometimes|string',
            'district' => 'sometimes|string',
            'tracking_number' => 'sometimes|string',
            'invoice_number' => 'sometimes|string',
            'page' => 'sometimes|integer|min:1',
            'limit' => 'sometimes|integer|min:1|max:100',
            'sort_by' => 'sometimes|string',
            'sort_order' => 'sometimes|in:ASC,DESC',
            'search' => 'sometimes|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'order_number.string' => 'Sipariş numarası metin olmalıdır',
            'user_id.uuid' => 'Geçerli bir kullanıcı ID\'si giriniz',
            'payment_method.in' => 'Geçerli bir ödeme yöntemi seçiniz',
            'status.in' => 'Geçerli bir sipariş durumu seçiniz',
            'is_paid.boolean' => 'Ödeme durumu boolean olmalıdır',
            'is_delivered.boolean' => 'Teslimat durumu boolean olmalıdır',
            'start_date.date' => 'Geçerli bir başlangıç tarihi formatı giriniz',
            'end_date.date' => 'Geçerli bir bitiş tarihi formatı giriniz',
            'paid_start_date.date' => 'Geçerli bir ödeme başlangıç tarihi formatı giriniz',
            'paid_end_date.date' => 'Geçerli bir ödeme bitiş tarihi formatı giriniz',
            'delivered_start_date.date' => 'Geçerli bir teslimat başlangıç tarihi formatı giriniz',
            'delivered_end_date.date' => 'Geçerli bir teslimat bitiş tarihi formatı giriniz',
            'min_total.numeric' => 'Minimum tutar geçerli bir sayı olmalıdır',
            'min_total.min' => 'Minimum tutar negatif olamaz',
            'max_total.numeric' => 'Maksimum tutar geçerli bir sayı olmalıdır',
            'max_total.min' => 'Maksimum tutar negatif olamaz',
            'city.string' => 'Şehir metin olmalıdır',
            'district.string' => 'İlçe metin olmalıdır',
            'tracking_number.string' => 'Takip numarası metin olmalıdır',
            'invoice_number.string' => 'Fatura numarası metin olmalıdır',
            'page.integer' => 'Sayfa numarası geçerli bir sayı olmalıdır',
            'page.min' => 'Sayfa numarası en az 1 olmalıdır',
            'limit.integer' => 'Sayfa boyutu geçerli bir sayı olmalıdır',
            'limit.min' => 'Sayfa boyutu en az 1 olmalıdır',
            'limit.max' => 'Sayfa boyutu en fazla 100 olmalıdır',
            'sort_by.string' => 'Sıralama alanı metin olmalıdır',
            'sort_order.in' => 'Sıralama yönü ASC veya DESC olmalıdır',
            'search.string' => 'Arama terimi metin olmalıdır',
        ];
    }
}
