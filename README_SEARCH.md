# Laravel Search System Documentation

## Genel Bakış

Bu dokümantasyon, NestJS'den Laravel'e dönüştürülen kapsamlı arama sistemini açıklar. Sistem, global arama, öneriler, popüler aramalar, trend aramalar ve gelişmiş filtreleme özelliklerini içerir.

## Özellikler

### 🔹 Temel Özellikler
- ✅ Global arama (ürün, kategori, marka)
- ✅ Akıllı arama önerileri
- ✅ Popüler ve trend aramalar
- ✅ Gelişmiş filtreleme (kategori, marka, fiyat)
- ✅ Relevance scoring (alakalılık puanlaması)
- ✅ Arama loglaması ve istatistikleri
- ✅ Spam koruması

### 🔹 Arama Türleri
- **Global Search**: Tüm veri türlerinde arama
- **Category Search**: Belirli kategoride arama
- **Brand Search**: Belirli markada arama
- **Price Range Search**: Fiyat aralığında arama
- **Suggestions**: Gerçek zamanlı öneriler

## Dosya Yapısı

```
app/
├── Http/
│   ├── Controllers/
│   │   └── SearchController.php        # Ana controller
│   └── Requests/
│       └── SearchRequest.php           # Arama validation
├── Models/
│   └── SearchLog.php                   # Arama logları
└── Services/
    └── SearchService.php               # İş mantığı servisi
```

## API Endpoints

### 🔸 Public Endpoints (Kimlik doğrulama gerektirmez)

```http
GET    /api/search                      # Global arama
GET    /api/search/suggestions          # Arama önerileri
GET    /api/search/popular              # Popüler aramalar
GET    /api/search/trending             # Trend aramalar
GET    /api/search/category             # Kategori bazlı arama
GET    /api/search/brand                # Marka bazlı arama
GET    /api/search/price-range          # Fiyat aralığı araması
```

### 🔸 Admin Endpoints (Admin yetkisi gerekli)

```http
GET    /api/admin/search/stats          # Arama istatistikleri
```

## Kullanım Örnekleri

### 1. Global Arama

```javascript
GET /api/search?q=mum&sortBy=relevance&limit=20
```

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [...],
    "categories": [...],
    "brands": [...],
    "total_products": 5,
    "total_categories": 2,
    "total_brands": 1
  }
}
```

### 2. Filtrelenmiş Arama

```javascript
GET /api/search?q=mum&categoryId=uuid&minPrice=10&maxPrice=100&sortBy=price
```

### 3. Arama Önerileri

```javascript
GET /api/search/suggestions?q=mu&limit=8
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "text": "Mum",
      "type": "product"
    },
    {
      "id": "uuid",
      "text": "Mumlar",
      "type": "category"
    }
  ]
}
```

### 4. Popüler Aramalar

```javascript
GET /api/search/popular?limit=10
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "keyword": "mum",
      "count": 150
    },
    {
      "keyword": "aromaterapi",
      "count": 120
    }
  ]
}
```

## Filtreleme Parametreleri

| Parametre | Tip | Açıklama |
|-----------|-----|----------|
| `q` | String | Arama terimi |
| `categoryId` | UUID | Kategori filtresi |
| `brandId` | UUID | Marka filtresi |
| `minPrice` | Number | Minimum fiyat |
| `maxPrice` | Number | Maximum fiyat |
| `sortBy` | String | relevance/price/price_desc/name/created_at/popularity |
| `sortOrder` | String | asc/desc |
| `limit` | Integer | Sonuç limiti (max: 100) |

## Sıralama Seçenekleri

- **relevance**: Alakalılık puanı (default)
- **price**: Fiyata göre artan
- **price_desc**: Fiyata göre azalan
- **name**: İsme göre alfabetik
- **created_at**: Tarihe göre
- **popularity**: Satış miktarına göre

## Relevance Scoring

Sistem akıllı alakalılık puanlaması kullanır:

1. **Tam eşleşme** (puan: 1) - Ürün adı tam olarak arama terimiyle eşleşir
2. **Başlangıç eşleşmesi** (puan: 2) - Ürün adı arama terimiyle başlar
3. **İçerik eşleşmesi** (puan: 3) - Ürün adı arama terimini içerir
4. **Diğer** (puan: 4) - Açıklama veya diğer alanlarda eşleşme

## Arama Loglaması

### Özellikler
- Tüm aramalar otomatik loglanır
- IP bazlı spam koruması (1 dakika içinde aynı arama)
- Sonuç sayısı ve başarı durumu kaydedilir
- İstatistiksel analiz için veri toplama

### SearchLog Modeli
```php
- keyword: string (arama terimi)
- result_count: integer (sonuç sayısı)
- has_results: boolean (sonuç var mı?)
- ip_address: string (IP adresi)
- user_agent: string (tarayıcı bilgisi)
- created_at: timestamp
```

## İstatistikler

Admin paneli için detaylı istatistikler:

```javascript
GET /api/admin/search/stats
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total_searches": 1250,
    "unique_keywords": 340,
    "average_result_count": 8.5,
    "success_rate": 85.2
  }
}
```

## Validation Kuralları

### SearchRequest
- `q`: Opsiyonel, 1-255 karakter string
- `categoryId`: Opsiyonel, geçerli UUID
- `brandId`: Opsiyonel, geçerli UUID
- `minPrice`: Opsiyonel, 0'dan büyük sayı
- `maxPrice`: Opsiyonel, minPrice'dan büyük sayı
- `sortBy`: Opsiyonel, belirlenen değerlerden biri
- `sortOrder`: Opsiyonel, asc/desc
- `limit`: Opsiyonel, 1-100 arası integer

## Performans Optimizasyonları

- **Eager Loading**: N+1 sorgu problemi önlendi
- **Index Kullanımı**: Arama alanları için veritabanı index'leri
- **Limit Kontrolü**: Maksimum sonuç limiti (100)
- **Cache Hazırlığı**: Popüler aramalar için cache yapısı
- **Spam Koruması**: Aynı IP'den tekrarlayan aramalar engellendi

## Güvenlik Özellikleri

1. **SQL Injection Koruması**: Laravel ORM kullanımı
2. **Rate Limiting**: IP bazlı spam koruması
3. **Input Validation**: Tüm girdiler doğrulanır
4. **XSS Koruması**: Output encoding

## Hata Yönetimi

Sistem aşağıdaki HTTP durum kodlarını kullanır:
- `200`: Başarılı arama
- `400`: Geçersiz parametreler
- `401`: Kimlik doğrulama hatası (admin endpoints)
- `403`: Yetki hatası
- `500`: Sunucu hatası

## Test Örnekleri

```bash
# Temel arama
curl -X GET "http://localhost:8080/api/search?q=mum" \
  -H "Accept: application/json"

# Filtrelenmiş arama
curl -X GET "http://localhost:8080/api/search?q=mum&minPrice=10&maxPrice=50&sortBy=price" \
  -H "Accept: application/json"

# Öneriler
curl -X GET "http://localhost:8080/api/search/suggestions?q=mu&limit=5" \
  -H "Accept: application/json"

# Popüler aramalar
curl -X GET "http://localhost:8080/api/search/popular?limit=10" \
  -H "Accept: application/json"
```

## Veritabanı Yapısı

### search_logs tablosu
```sql
- id: UUID primary key
- keyword: VARCHAR(255) - arama terimi
- result_count: INTEGER - sonuç sayısı
- has_results: BOOLEAN - sonuç var mı?
- ip_address: VARCHAR(45) - IP adresi
- user_agent: TEXT - tarayıcı bilgisi
- created_at: TIMESTAMP - oluşturma tarihi
```

### Önerilen Index'ler
```sql
INDEX idx_search_logs_keyword (keyword)
INDEX idx_search_logs_created_at (created_at)
INDEX idx_search_logs_has_results (has_results)
INDEX idx_products_search (name, description, is_active)
```

## Frontend Entegrasyonu

### Vue.js Örneği
```javascript
// Arama composable
const useSearch = () => {
  const search = async (query, filters = {}) => {
    const params = new URLSearchParams({
      q: query,
      ...filters
    });
    
    const response = await fetch(`/api/search?${params}`);
    return response.json();
  };
  
  const getSuggestions = async (query) => {
    const response = await fetch(`/api/search/suggestions?q=${query}`);
    return response.json();
  };
  
  return { search, getSuggestions };
};
```

## Sonraki Adımlar

1. ✅ **Elasticsearch Entegrasyonu**: Daha hızlı ve gelişmiş arama
2. ✅ **Auto-complete**: Gerçek zamanlı tamamlama
3. ✅ **Arama Filtreleri**: Daha detaylı filtreleme seçenekleri
4. ✅ **A/B Testing**: Arama algoritması optimizasyonu
5. ✅ **Machine Learning**: Kişiselleştirilmiş arama sonuçları
6. ✅ **Voice Search**: Sesli arama desteği

## Troubleshooting

### Yaygın Sorunlar

1. **Boş Sonuçlar**: Veritabanında `is_active = true` ürünler var mı?
2. **Yavaş Arama**: Index'ler oluşturuldu mu?
3. **Öneriler Çalışmıyor**: Minimum 2 karakter gerekli
4. **Log Hatası**: SearchLog tablosu oluşturuldu mu?

### Debug Komutları
```bash
# Rotaları kontrol et
php artisan route:list --name=search

# Cache temizle
php artisan cache:clear

# Config temizle
php artisan config:clear
```

---

**Not**: Bu sistem Laravel 11 ve PHP 8.2+ ile uyumludur. Production ortamında Elasticsearch veya Algolia gibi gelişmiş arama motorları kullanılması önerilir.
