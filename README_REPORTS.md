# Reports Sistemi Dokümantasyonu

## Genel Bakış

Reports sistemi, Laravel uygulaması için kapsamlı raporlama ve analitik özellikleri sağlar. NestJS'den Laravel'e dönüştürülmüş bu sistem, satış, ürün, müşteri ve gelir raporları sunar.

## Özellikler

### Rapor Türleri
- **Satış Raporu**: Toplam satış, gelir, ortalama sipariş değeri
- **Ürün Raporu**: En çok satan ürünler, stok durumu, değerlendirmeler
- **Müşteri Raporu**: Yeni müşteriler, aktif müşteriler, müşteri tutma oranı
- **Sipariş Durum Raporu**: Sipariş durumlarına göre dağılım
- **Gelir Raporu**: Günlük gelir analizi
- **Kategori Raporu**: Kategorilere göre satış performansı
- **Marka Raporu**: Markalara göre satış performansı
- **Aylık Karşılaştırma**: Bu ay vs geçen ay karşılaştırması

### Rapor Periyotları
- **Günlük**: Bugünkü veriler
- **Haftalık**: Son 7 gün
- **Aylık**: Bu ay
- **Yıllık**: Bu yıl
- **Özel**: Belirli tarih aralığı

## API Endpoints

### Admin Endpoints (Yetki Gerekli)

#### Dashboard Verileri
```http
GET /api/reports/dashboard-data
```
**Query Parameters:**
- `period`: Rapor periyodu (daily, weekly, monthly, yearly, custom)
- `startDate`: Başlangıç tarihi (custom için)
- `endDate`: Bitiş tarihi (custom için)

#### Satış Raporu
```http
GET /api/reports/sales
```

#### Ürün Raporu
```http
GET /api/reports/products
```

#### Müşteri Raporu
```http
GET /api/reports/customers
```

#### Sipariş Durum Raporu
```http
GET /api/reports/order-status
```

#### Gelir Raporu
```http
GET /api/reports/revenue
```

#### Kategori Raporu
```http
GET /api/reports/categories
```

#### Marka Raporu
```http
GET /api/reports/brands
```

#### Aylık Karşılaştırma
```http
GET /api/reports/monthly-comparison
```

### Web Routes (Inertia.js)

```http
GET /reports                    # Ana rapor sayfası
GET /reports/sales              # Satış raporu sayfası
GET /reports/products           # Ürün raporu sayfası
GET /reports/customers          # Müşteri raporu sayfası
GET /reports/order-status       # Sipariş durum raporu sayfası
GET /reports/revenue            # Gelir raporu sayfası
GET /reports/categories         # Kategori raporu sayfası
GET /reports/brands             # Marka raporu sayfası
GET /reports/monthly-comparison # Aylık karşılaştırma sayfası
```

## Kullanım Örnekleri

### Dashboard Verilerini Alma
```bash
curl -X GET "http://127.0.0.1:8080/api/reports/dashboard-data?period=monthly" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Accept: application/json"
```

### Özel Tarih Aralığı ile Satış Raporu
```bash
curl -X GET "http://127.0.0.1:8080/api/reports/sales?period=custom&startDate=2024-01-01&endDate=2024-01-31" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Accept: application/json"
```

### En Çok Satan Ürünler
```bash
curl -X GET "http://127.0.0.1:8080/api/reports/products?period=weekly" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Accept: application/json"
```

## Yanıt Formatları

### Satış Raporu Yanıtı
```json
{
  "success": true,
  "message": "Satış raporu başarıyla alındı.",
  "data": [
    {
      "period": "01.01.2024 - 31.01.2024",
      "totalSales": 150,
      "totalRevenue": 45000.00,
      "averageOrderValue": 300.00,
      "completedOrders": 150,
      "cancelledOrders": 5,
      "returnedOrders": 2,
      "conversionRate": 95.54
    }
  ]
}
```

### Ürün Raporu Yanıtı
```json
{
  "success": true,
  "message": "Ürün raporu başarıyla alındı.",
  "data": [
    {
      "id": "uuid",
      "name": "Ürün Adı",
      "category": "Kategori",
      "brand": "Marka",
      "totalSold": 50,
      "revenue": 15000.00,
      "stock": 100,
      "averageRating": 4.5,
      "reviewCount": 25,
      "image": "/storage/images/product.jpg"
    }
  ]
}
```

### Müşteri Raporu Yanıtı
```json
{
  "success": true,
  "message": "Müşteri raporu başarıyla alındı.",
  "data": {
    "period": "01.01.2024 - 31.01.2024",
    "newCustomers": 25,
    "totalCustomers": 500,
    "activeCustomers": 150,
    "customerRetentionRate": 85.5,
    "averageOrdersPerCustomer": 2.5,
    "topCustomers": [
      {
        "id": "uuid",
        "name": "Müşteri Adı",
        "email": "musteri@email.com",
        "totalOrders": 10,
        "totalSpent": 5000.00,
        "lastOrderDate": "2024-01-30T10:00:00Z"
      }
    ]
  }
}
```

## Validation Kuralları

### ReportFilterRequest
- `period`: Opsiyonel, enum değeri (daily, weekly, monthly, yearly, custom)
- `startDate`: Opsiyonel, geçerli tarih, endDate'den önce veya eşit
- `endDate`: Opsiyonel, geçerli tarih, startDate'den sonra veya eşit
- `type`: Opsiyonel, enum değeri (sales, products, customers, orders, revenue)

## Enum Sınıfları

### ReportPeriod
```php
enum ReportPeriod: string
{
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
    case MONTHLY = 'monthly';
    case YEARLY = 'yearly';
    case CUSTOM = 'custom';
}
```

### ReportType
```php
enum ReportType: string
{
    case SALES = 'sales';
    case PRODUCTS = 'products';
    case CUSTOMERS = 'customers';
    case ORDERS = 'orders';
    case REVENUE = 'revenue';
}
```

## Güvenlik

### Yetkilendirme
- Tüm rapor endpoints'i admin yetkisi gerektirir
- `auth:sanctum` middleware ile token doğrulama
- `admin` middleware ile admin kontrolü

### Veri Güvenliği
- SQL injection koruması (Eloquent ORM)
- Input validation (FormRequest)
- Rate limiting (Laravel varsayılan)

## Performans Optimizasyonları

### Veritabanı
- İndeksli sorgular
- Eager loading ile N+1 problem önleme
- Aggregate fonksiyonlar kullanımı
- Query builder optimizasyonları

### Önbellekleme
- Rapor sonuçları önbelleklenebilir
- Cache invalidation stratejileri
- Redis desteği

## Hata Yönetimi

### Yaygın Hatalar
- **401 Unauthorized**: Token eksik veya geçersiz
- **403 Forbidden**: Admin yetkisi yok
- **422 Validation Error**: Geçersiz parametreler
- **500 Internal Server Error**: Sunucu hatası

### Hata Yanıt Formatı
```json
{
  "success": false,
  "message": "Hata mesajı",
  "error": "Detaylı hata bilgisi"
}
```

## Sorun Giderme

### Yaygın Sorunlar

1. **Rapor verisi gelmiyor**
   - Admin token kontrolü
   - Tarih aralığı kontrolü
   - Veritabanı bağlantısı

2. **Performans sorunları**
   - Büyük tarih aralıkları
   - İndeks eksikliği
   - N+1 query problemi

3. **Validation hataları**
   - Tarih formatı kontrolü
   - Enum değer kontrolü
   - Required field kontrolü

### Log Kontrolü
```bash
tail -f storage/logs/laravel.log | grep "report"
```

### Debug Modu
```php
// .env dosyasında
APP_DEBUG=true
LOG_LEVEL=debug
```

## Geliştirme Notları

### Yeni Rapor Türü Ekleme
1. ReportsService'e yeni method ekle
2. ReportsController'a endpoint ekle
3. Route tanımla
4. Validation kuralları ekle
5. Test yaz

### Performans İyileştirmeleri
- Query optimizasyonu
- Önbellekleme stratejisi
- Pagination ekleme
- Background job kullanımı

### Test Stratejisi
- Unit testler (Service methods)
- Feature testler (API endpoints)
- Performance testler
- Integration testler

## Bağımlılıklar

### Laravel Paketleri
- Eloquent ORM
- Sanctum (API authentication)
- Inertia.js (Web routes)
- Carbon (Date handling)

### Veritabanı Tabloları
- users
- orders
- order_items
- products
- categories
- brands
- reviews

## Versiyon Geçmişi

- **v1.0**: İlk sürüm, temel raporlar
- **v1.1**: Performans optimizasyonları
- **v1.2**: Yeni rapor türleri eklendi

## Lisans

Bu proje MIT lisansı altında lisanslanmıştır.
