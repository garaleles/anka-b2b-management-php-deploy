<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'short_description' => 'nullable|string|max:500',
            'product_code' => 'required|string|max:100|unique:products,product_code',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'price' => 'required|numeric|min:0.01',
            'cost_price' => 'nullable|numeric|min:0',
            // Frontend alanları backend ile hizalandı: stock & low_stock_threshold
            'stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string|max:100',
            'category_id' => 'required|uuid|exists:categories,id',
            'subcategory_id' => 'nullable|uuid|exists:subcategories,id',
            'sub_subcategory_id' => 'nullable|uuid|exists:sub_subcategories,id',
            'brand_id' => 'nullable|uuid|exists:brands,id',
            'unit_id' => 'nullable|uuid|exists:units,id',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'nullable|in:0,1,true,false',
            'is_featured' => 'nullable|in:0,1,true,false',
            'is_spot_product' => 'nullable|in:0,1,true,false',
            'sort_order' => 'nullable|integer|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_01' => 'nullable|numeric|min:0|max:100',
            'discount_02' => 'nullable|numeric|min:0|max:100',
            'items_per_package' => 'required|integer|min:1',
            'volume' => 'nullable|numeric|min:0',
            'packaging' => 'nullable|string|max:100',
            'features' => 'nullable|string|max:1000',
            'color' => 'nullable|array',
            'color.name' => 'nullable|string|max:50',
            'color.code' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            
            // Product Images - Form içinde birlikte gönderilecek
            'images' => 'nullable|array|max:5',
            'images.*' => 'file|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // 5MB
            'image_urls' => 'nullable|array|max:5',
            'image_urls.*' => 'url|max:500',
            'main_image_index' => 'nullable|integer|min:0|max:4',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'product_code.required' => 'Ürün kodu gereklidir.',
            'product_code.unique' => 'Bu ürün kodu zaten kullanılmaktadır.',
            'product_code.max' => 'Ürün kodu maksimum 50 karakter olabilir.',
            
            'barcode.unique' => 'Bu barkod zaten kullanılmaktadır.',
            'barcode.max' => 'Barkod maksimum 50 karakter olabilir.',
            
            'name.required' => 'Ürün adı gereklidir.',
            'name.max' => 'Ürün adı maksimum 200 karakter olabilir.',
            
            'category_id.required' => 'Kategori seçimi gereklidir.',
            'category_id.exists' => 'Seçilen kategori geçerli değildir.',
            
            'subcategory_id.exists' => 'Seçilen alt kategori geçerli değildir.',
            'sub_subcategory_id.exists' => 'Seçilen alt-alt kategori geçerli değildir.',
            
            'brand_id.exists' => 'Seçilen marka geçerli değildir.',
            
            'unit_id.required' => 'Birim seçimi gereklidir.',
            'unit_id.exists' => 'Seçilen birim geçerli değildir.',
            
            'price.required' => 'Fiyat gereklidir.',
            'price.numeric' => 'Fiyat sayısal bir değer olmalıdır.',
            'price.min' => 'Fiyat 0.01\'den büyük olmalıdır.',
            
            'tax_rate.numeric' => 'KDV oranı sayısal bir değer olmalıdır.',
            'tax_rate.min' => 'KDV oranı 0\'dan küçük olamaz.',
            'tax_rate.max' => 'KDV oranı 100\'den büyük olamaz.',
            
            'stock.required' => 'Stok miktarı gereklidir.',
            'stock.integer' => 'Stok miktarı tam sayı olmalıdır.',
            'stock.min' => 'Stok miktarı 0\'dan küçük olamaz.',
            
            'items_per_package.required' => 'Paket içi adet gereklidir.',
            'items_per_package.integer' => 'Paket içi adet tam sayı olmalıdır.',
            'items_per_package.min' => 'Paket içi adet 1\'den küçük olamaz.',
            
            'volume.numeric' => 'Hacim sayısal bir değer olmalıdır.',
            'volume.min' => 'Hacim 0\'dan küçük olamaz.',
            
            'packaging.max' => 'Ambalaj türü maksimum 100 karakter olabilir.',
            
            'low_stock_threshold.integer' => 'Düşük stok eşiği tam sayı olmalıdır.',
            'low_stock_threshold.min' => 'Düşük stok eşiği 0\'dan küçük olamaz.',
            
            'features.max' => 'Özellikler maksimum 1000 karakter olabilir.',
            'description.max' => 'Açıklama maksimum 2000 karakter olabilir.',
            
            'tags.array' => 'Etiketler dizi formatında olmalıdır.',
            'tags.*.max' => 'Her etiket maksimum 50 karakter olabilir.',
            
            'color.array' => 'Renk bilgisi dizi formatında olmalıdır.',
            'color.name.max' => 'Renk adı maksimum 50 karakter olabilir.',
            'color.code.regex' => 'Renk kodu geçerli hex formatında olmalıdır (örn: #FF0000).',
            
            'images.array' => 'Resimler dizi formatında olmalıdır.',
            'images.max' => 'Maksimum 5 resim yüklenebilir.',
            'images.*.image' => 'Yüklenen dosya geçerli bir resim olmalıdır.',
            'images.*.mimes' => 'Resim formatı jpeg, jpg, png, gif veya webp olmalıdır.',
            'images.*.max' => 'Resim boyutu maksimum 5MB olabilir.',
            'image_urls.array' => 'Resim URL\'leri dizi formatında olmalıdır.',
            'image_urls.max' => 'Maksimum 5 resim URL\'si eklenebilir.',
            'image_urls.*.url' => 'Resim URL\'si geçerli bir URL olmalıdır.',
            'image_urls.*.max' => 'Resim URL\'si maksimum 500 karakter olabilir.',
            'main_image_index.integer' => 'Ana resim indeksi tam sayı olmalıdır.',
            'main_image_index.min' => 'Ana resim indeksi 0\'dan küçük olamaz.',
            'main_image_index.max' => 'Ana resim indeksi 4\'ten büyük olamaz.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'tax_rate' => $this->tax_rate ?? 20,
            'low_stock_threshold' => $this->low_stock_threshold ?? 10,
            'is_active' => $this->is_active ?? true,
            'is_featured' => $this->is_featured ?? false,
        ]);
        
        // Parse tags if they come as JSON string
        if ($this->has('tags') && is_string($this->tags)) {
            try {
                $tags = json_decode($this->tags, true);
                if (is_array($tags)) {
                    $this->merge(['tags' => $tags]);
                } else {
                    // If not JSON, try comma-separated
                    $tags = array_map('trim', explode(',', $this->tags));
                    $this->merge(['tags' => array_filter($tags)]);
                }
            } catch (\Exception $e) {
                // Fallback to comma-separated
                $tags = array_map('trim', explode(',', $this->tags));
                $this->merge(['tags' => array_filter($tags)]);
            }
        }

        // Parse color if it comes as JSON string
        if ($this->has('color') && is_string($this->color)) {
            try {
                $color = json_decode($this->color, true);
                if (is_array($color)) {
                    $this->merge(['color' => $color]);
                }
            } catch (\Exception $e) {
                // Keep as is if not valid JSON
            }
        }

        // Eski frontend alan adları gelirse map et
        if ($this->has('stock_quantity') && !$this->has('stock')) {
            $this->merge(['stock' => $this->input('stock_quantity')]);
        }
        if ($this->has('min_stock_level') && !$this->has('low_stock_threshold')) {
            $this->merge(['low_stock_threshold' => $this->input('min_stock_level')]);
        }
    }
}
