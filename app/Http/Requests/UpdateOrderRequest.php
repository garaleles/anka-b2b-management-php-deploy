<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
            'order_item_ids' => 'sometimes|array',
            'order_item_ids.*' => 'uuid',
            'shipping_address' => 'sometimes|array',
            'shipping_address.name' => 'sometimes|string|min:1|max:100',
            'shipping_address.lastname' => 'sometimes|string|min:1|max:100',
            'shipping_address.address' => 'sometimes|string|min:1|max:500',
            'shipping_address.city' => 'sometimes|string|min:1|max:100',
            'shipping_address.district' => 'sometimes|string|min:1|max:100',
            'shipping_address.postal_code' => 'sometimes|string|min:1|max:20',
            'shipping_address.phone' => 'sometimes|string|min:1|max:20',
            'payment_method' => 'sometimes|in:kredi_karti,havale',
            'payment_result' => 'sometimes|array',
            'payment_result.id' => 'sometimes|string',
            'payment_result.status' => 'sometimes|string',
            'payment_result.update_time' => 'sometimes|string',
            'payment_result.email_address' => 'sometimes|string',
            'tax_price' => 'sometimes|numeric|min:0',
            'shipping_price' => 'sometimes|numeric|min:0',
            'subtotal' => 'sometimes|numeric|min:0',
            'total' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:bekliyor,hazirlaniyor,kargolandi,teslim_edildi,iptal_edildi,iade_edildi,kismi_iade',
            'is_paid' => 'sometimes|boolean',
            'paid_at' => 'sometimes|date',
            'is_delivered' => 'sometimes|boolean',
            'delivered_at' => 'sometimes|date',
            'notes' => 'sometimes|string',
            'tracking_number' => 'sometimes|string',
            'invoice_number' => 'sometimes|string',
            'cargo_company' => 'sometimes|string',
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
            'order_item_ids.array' => 'Sipariş kalemleri dizi olmalıdır',
            'order_item_ids.*.uuid' => 'Her sipariş kalemi geçerli bir ID olmalıdır',
            'shipping_address.array' => 'Teslimat adresi dizi olmalıdır',
            'shipping_address.name.string' => 'Ad metin olmalıdır',
            'shipping_address.name.min' => 'Ad en az 1 karakter olmalıdır',
            'shipping_address.name.max' => 'Ad en fazla 100 karakter olmalıdır',
            'shipping_address.lastname.string' => 'Soyad metin olmalıdır',
            'shipping_address.lastname.min' => 'Soyad en az 1 karakter olmalıdır',
            'shipping_address.lastname.max' => 'Soyad en fazla 100 karakter olmalıdır',
            'shipping_address.address.string' => 'Adres metin olmalıdır',
            'shipping_address.address.min' => 'Adres en az 1 karakter olmalıdır',
            'shipping_address.address.max' => 'Adres en fazla 500 karakter olmalıdır',
            'shipping_address.city.string' => 'Şehir metin olmalıdır',
            'shipping_address.city.min' => 'Şehir en az 1 karakter olmalıdır',
            'shipping_address.city.max' => 'Şehir en fazla 100 karakter olmalıdır',
            'shipping_address.district.string' => 'İlçe metin olmalıdır',
            'shipping_address.district.min' => 'İlçe en az 1 karakter olmalıdır',
            'shipping_address.district.max' => 'İlçe en fazla 100 karakter olmalıdır',
            'shipping_address.postal_code.string' => 'Posta kodu metin olmalıdır',
            'shipping_address.postal_code.min' => 'Posta kodu en az 1 karakter olmalıdır',
            'shipping_address.postal_code.max' => 'Posta kodu en fazla 20 karakter olmalıdır',
            'shipping_address.phone.string' => 'Telefon metin olmalıdır',
            'shipping_address.phone.min' => 'Telefon en az 1 karakter olmalıdır',
            'shipping_address.phone.max' => 'Telefon en fazla 20 karakter olmalıdır',
            'payment_method.in' => 'Geçerli bir ödeme yöntemi seçiniz',
            'payment_result.array' => 'Ödeme sonucu dizi olmalıdır',
            'payment_result.id.string' => 'Ödeme ID metin olmalıdır',
            'payment_result.status.string' => 'Ödeme durumu metin olmalıdır',
            'payment_result.update_time.string' => 'Güncelleme zamanı metin olmalıdır',
            'payment_result.email_address.string' => 'E-posta adresi metin olmalıdır',
            'tax_price.numeric' => 'Vergi tutarı geçerli bir sayı olmalıdır',
            'tax_price.min' => 'Vergi tutarı negatif olamaz',
            'shipping_price.numeric' => 'Kargo ücreti geçerli bir sayı olmalıdır',
            'shipping_price.min' => 'Kargo ücreti negatif olamaz',
            'subtotal.numeric' => 'Ara toplam geçerli bir sayı olmalıdır',
            'subtotal.min' => 'Ara toplam negatif olamaz',
            'total.numeric' => 'Toplam tutar geçerli bir sayı olmalıdır',
            'total.min' => 'Toplam tutar negatif olamaz',
            'status.in' => 'Geçerli bir sipariş durumu seçiniz',
            'is_paid.boolean' => 'Ödeme durumu boolean olmalıdır',
            'paid_at.date' => 'Geçerli bir ödeme tarihi giriniz',
            'is_delivered.boolean' => 'Teslimat durumu boolean olmalıdır',
            'delivered_at.date' => 'Geçerli bir teslimat tarihi giriniz',
            'notes.string' => 'Notlar metin olmalıdır',
            'tracking_number.string' => 'Takip numarası metin olmalıdır',
            'invoice_number.string' => 'Fatura numarası metin olmalıdır',
            'cargo_company.string' => 'Kargo şirketi adı metin olmalıdır',
        ];
    }
}
