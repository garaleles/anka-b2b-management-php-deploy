# Iyzipay Entegrasyonu - Laravel Dönüşümü

Bu dokümantasyon, NestJS'den Laravel'e dönüştürülen Iyzipay ödeme sistemi entegrasyonunu açıklar.

## Kurulum

### 1. Composer Bağımlılıkları

```bash
composer install
```

Iyzipay PHP SDK otomatik olarak yüklenecektir (`iyzico/iyzipay-php: ^2.0`).

### 2. Ortam Değişkenleri

`.env` dosyanıza aşağıdaki değişkenleri ekleyin:

```env
# Frontend URL (Ödeme callback'leri için)
FRONTEND_URL=http://localhost:3000

# Iyzipay Ayarları (Opsiyonel - Veritabanından yönetiliyor)
IYZIPAY_API_KEY=your_api_key
IYZIPAY_SECRET_KEY=your_secret_key
IYZIPAY_BASE_URL=https://sandbox-api.iyzipay.com
IYZIPAY_TEST_MODE=true
```

### 3. Veritabanı Migration'ları

```bash
php artisan migrate
```

## Dosya Yapısı

### Controller
- `app/Http/Controllers/IyzipayInfoController.php` - Ana controller sınıfı

### Service
- `app/Services/IyzipayInfoService.php` - İş mantığı ve Iyzipay API işlemleri

### Request Validation
- `app/Http/Requests/CreateIyzipayInfoRequest.php` - Konfigürasyon oluşturma
- `app/Http/Requests/UpdateIyzipayInfoRequest.php` - Konfigürasyon güncelleme
- `app/Http/Requests/ThreedsInitializeRequest.php` - 3D Secure başlatma
- `app/Http/Requests/ThreedsCompleteRequest.php` - 3D Secure tamamlama
- `app/Http/Requests/PaymentRequest.php` - Standart ödeme
- `app/Http/Requests/InstallmentInfoRequest.php` - Taksit bilgileri
- `app/Http/Requests/FinalizePaymentRequest.php` - Ödeme finalizasyonu

### Model
- `app/Models/IyzipayInfo.php` - Iyzipay konfigürasyon modeli (zaten mevcut)

### Provider
- `app/Providers/IyzipayServiceProvider.php` - Service provider

### Middleware
- `app/Http/Middleware/AdminMiddleware.php` - Admin yetki kontrolü

## Rotalar

### Web Rotaları (routes/web.php)

#### Admin Konfigürasyon Yönetimi
```
GET    /iyzipay/configs                    - Tüm konfigürasyonları listele
GET    /iyzipay/configs/active             - Aktif konfigürasyonu getir
POST   /iyzipay/configs                    - Yeni konfigürasyon oluştur
GET    /iyzipay/configs/{id}               - Konfigürasyon detayı
PUT    /iyzipay/configs/{id}               - Konfigürasyon güncelle
PATCH  /iyzipay/configs/{id}/set-active    - Konfigürasyonu aktif yap
DELETE /iyzipay/configs/{id}               - Konfigürasyon sil
```

#### Ödeme İşlemleri
```
POST   /payments/threeds-initialize        - 3D Secure ödeme başlat
POST   /payments/threeds-complete          - 3D Secure ödeme tamamla
POST   /payments/create                    - Standart ödeme oluştur
POST   /payments/installment-info          - Taksit bilgilerini al
POST   /payments/finalize-and-create-order - Ödemeyi tamamla ve sipariş oluştur
```

#### Public Rotalar
```
GET/POST /payments/threeds-callback        - Iyzico callback endpoint
```

### API Rotaları (routes/api.php)

Aynı endpoint'ler API prefix'i ile (`/api/`) erişilebilir.

## Kullanım

### 1. Iyzipay Konfigürasyonu

#### Yeni Konfigürasyon Oluşturma
```php
POST /iyzipay/configs
{
    "name": "Production Config",
    "api_key": "your_api_key",
    "secret_key": "your_secret_key",
    "base_url": "https://api.iyzipay.com",
    "is_test_mode": false,
    "currency": "TRY",
    "is_active": true,
    "installment_options": [
        {
            "count": 2,
            "min_amount": 100,
            "max_amount": 1000
        }
    ]
}
```

### 2. 3D Secure Ödeme İşlemi

#### Adım 1: 3D Secure Başlatma
```php
POST /payments/threeds-initialize
{
    "conversationId": "unique-conversation-id",
    "price": 100.00,
    "paidPrice": 100.00,
    "currency": "TRY",
    "basketId": "basket-123",
    "paymentChannel": "WEB",
    "paymentGroup": "PRODUCT",
    "callbackUrl": "https://yoursite.com/payments/threeds-callback",
    "paymentCard": {
        "cardHolderName": "John Doe",
        "cardNumber": "5528790000000008",
        "expireMonth": "12",
        "expireYear": "2030",
        "cvc": "123"
    },
    "buyer": {
        "id": "user-123",
        "name": "John",
        "surname": "Doe",
        "email": "john@example.com"
    },
    "shippingAddress": {
        "contactName": "John Doe",
        "city": "Istanbul",
        "country": "Turkey",
        "address": "Test Address"
    },
    "billingAddress": {
        "contactName": "John Doe",
        "city": "Istanbul",
        "country": "Turkey",
        "address": "Test Address"
    },
    "basketItems": [
        {
            "id": "product-1",
            "name": "Product Name",
            "category1": "Electronics",
            "itemType": "PHYSICAL",
            "price": 100.00
        }
    ]
}
```

#### Adım 2: Callback İşlemi
Iyzico, ödeme sonucunu `/payments/threeds-callback` endpoint'ine gönderir. Bu endpoint otomatik olarak frontend'e yönlendirir.

#### Adım 3: Ödemeyi Tamamlama ve Sipariş Oluşturma
```php
POST /payments/finalize-and-create-order
{
    "paymentCallback": {
        "conversationId": "unique-conversation-id",
        "paymentId": "payment-id-from-callback"
    },
    "checkoutData": {
        "shipping_address": {...},
        "payment_method": "kredi_karti",
        "notes": "Sipariş notu"
    },
    "userId": "user-123"
}
```

### 3. Standart Ödeme (3D Secure Olmadan)
```php
POST /payments/create
{
    // ThreedsInitializeRequest ile aynı format
    // callbackUrl hariç
}
```

### 4. Taksit Bilgileri
```php
POST /payments/installment-info
{
    "price": 100.00,
    "binNumber": "552879"
}
```

## Güvenlik

### Encryption
- API Key ve Secret Key veritabanında Laravel'in `Crypt` facade'i ile şifrelenir
- Hassas veriler response'larda maskelenir

### Authorization
- Admin işlemleri `admin` middleware ile korunur
- Ödeme işlemleri `auth` middleware ile korunur
- Callback endpoint'i public (Iyzico tarafından çağrılır)

### Validation
- Tüm request'ler Form Request sınıfları ile validate edilir
- Türkçe hata mesajları

## Hata Yönetimi

### Exception Handling
- Iyzipay API hataları yakalanır ve anlamlı mesajlarla döndürülür
- Veritabanı işlemleri transaction içinde yapılır
- Detaylı loglar `storage/logs/laravel.log` dosyasında

### Debug Endpoint
```
GET /iyzipay/debug/production-status
```
Production ortamında Iyzipay durumunu kontrol eder.

## Önemli Notlar

1. **Aktif Konfigürasyon**: Sistemde her zaman sadece bir aktif konfigürasyon olmalıdır
2. **Callback URL**: Frontend URL'i `.env` dosyasında doğru tanımlanmalıdır
3. **SSL**: Production'da HTTPS kullanılmalıdır
4. **Webhook Security**: Iyzico callback'lerinin güvenliği için IP whitelist kullanılabilir

## Test

### Test Kartları (Sandbox)
```
Başarılı: 5528790000000008
Başarısız: 5528790000000004
3D Secure: 5528790000000008 (şifre: 123456)
```

### Test Ortamı
- Base URL: `https://sandbox-api.iyzipay.com`
- Test API Key ve Secret Key Iyzico'dan alınmalıdır

## Troubleshooting

### Yaygın Sorunlar

1. **"Iyzico service is not initialized"**
   - Aktif konfigürasyon kontrol edin
   - API Key/Secret Key şifreleme durumunu kontrol edin

2. **Callback çalışmıyor**
   - FRONTEND_URL doğru tanımlandığından emin olun
   - CORS ayarlarını kontrol edin

3. **Admin middleware hatası**
   - User modelinde `is_admin` alanının varlığını kontrol edin
   - Middleware'in bootstrap/app.php'de tanımlandığından emin olun

### Log Kontrol
```bash
tail -f storage/logs/laravel.log | grep -i iyzipay
```
