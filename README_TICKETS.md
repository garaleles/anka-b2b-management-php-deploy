# Laravel Tickets System Documentation

## Genel Bakış

Bu dokümantasyon, NestJS'den Laravel'e dönüştürülen kapsamlı destek ticket sistemini açıklar. Sistem, ticket oluşturma, yanıtlama, durum yönetimi, dosya yükleme ve gelişmiş filtreleme özelliklerini içerir.

## Özellikler

### 🔹 Temel Özellikler
- ✅ Ticket oluşturma ve yönetimi
- ✅ Ticket yanıtlama sistemi
- ✅ Dosya yükleme desteği (resim ve belgeler)
- ✅ Durum yönetimi (Açık, İşlemde, Çözüldü, Kapatıldı)
- ✅ Öncelik seviyeleri (Düşük, Orta, Yüksek, Kritik)
- ✅ Kategori sistemi (Teknik, Faturalama, Ürün, vb.)
- ✅ Admin ve kullanıcı yetki kontrolü
- ✅ Gelişmiş filtreleme ve arama
- ✅ İstatistikler ve raporlama

### 🔹 Ticket Durumları
- **ACIK**: Yeni oluşturulan ticket
- **ISLEMDE**: Yanıt verilmiş, işlem devam ediyor
- **COZULDU**: Problem çözülmüş
- **KAPATILDI**: Ticket kapatılmış

### 🔹 Öncelik Seviyeleri
- **DUSUK**: Düşük öncelik
- **ORTA**: Orta öncelik (varsayılan)
- **YUKSEK**: Yüksek öncelik
- **KRITIK**: Kritik öncelik

### 🔹 Kategoriler
- **TEKNIK**: Teknik Destek
- **FATURALAMA**: Faturalama
- **URUN**: Ürün Sorunu
- **HESAP**: Hesap İşlemleri
- **SIPARIS**: Sipariş
- **IADE**: İade/İptal
- **DIGER**: Diğer (varsayılan)

## Dosya Yapısı

```
app/
├── Enums/
│   ├── TicketStatus.php               # Ticket durumları
│   ├── TicketPriority.php             # Öncelik seviyeleri
│   └── TicketCategory.php             # Ticket kategorileri
├── Http/
│   ├── Controllers/
│   │   └── TicketsController.php      # Ana controller
│   └── Requests/
│       ├── CreateTicketRequest.php    # Ticket oluşturma validation
│       ├── UpdateTicketRequest.php    # Ticket güncelleme validation
│       ├── CreateTicketResponseRequest.php  # Yanıt oluşturma validation
│       └── UpdateTicketResponseRequest.php  # Yanıt güncelleme validation
├── Models/
│   ├── Ticket.php                     # Ticket modeli
│   └── TicketResponse.php             # Ticket yanıt modeli
└── Services/
    └── TicketsService.php             # İş mantığı servisi
```

## API Endpoints

### 🔸 Kullanıcı Endpoints (Kimlik doğrulama gerekli)

```http
POST   /api/tickets                    # Ticket oluştur
POST   /api/tickets/with-files         # Dosyalı ticket oluştur
GET    /api/tickets/my-tickets         # Kendi ticketlarını listele
GET    /api/tickets/{id}               # Ticket detayı
PATCH  /api/tickets/{id}               # Ticket güncelle

POST   /api/tickets/responses          # Yanıt oluştur
POST   /api/tickets/responses/with-files  # Dosyalı yanıt oluştur
GET    /api/tickets/responses/{id}     # Yanıt detayı
PATCH  /api/tickets/responses/{id}     # Yanıt güncelle
```

### 🔸 Admin Endpoints (Admin yetkisi gerekli)

```http
GET    /api/tickets                    # Tüm ticketları listele
GET    /api/tickets/stats              # Ticket istatistikleri
GET    /api/tickets/user/{userId}      # Kullanıcının ticketları
DELETE /api/tickets/{id}               # Ticket sil

PATCH  /api/tickets/{id}/close         # Ticket kapat
PATCH  /api/tickets/{id}/solve         # Ticket çöz
PATCH  /api/tickets/{id}/reopen        # Ticket yeniden aç

DELETE /api/tickets/responses/{id}     # Yanıt sil
```

## Kullanım Örnekleri

### 1. Ticket Oluşturma

```javascript
POST /api/tickets
Content-Type: application/json
Authorization: Bearer {token}

{
  "title": "Ürün görüntülenmiyor",
  "content": "Katalogda ürünler yüklenmiyor, sayfa boş görünüyor.",
  "priority": "YUKSEK",
  "category": "TEKNIK"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "title": "Ürün görüntülenmiyor",
    "content": "Katalogda ürünler yüklenmiyor, sayfa boş görünüyor.",
    "status": "ACIK",
    "priority": "YUKSEK",
    "category": "TEKNIK",
    "user": {...},
    "created_at": "2025-01-16T20:44:00Z"
  },
  "message": "Ticket başarıyla oluşturuldu"
}
```

### 2. Dosyalı Ticket Oluşturma

```javascript
POST /api/tickets/with-files
Content-Type: multipart/form-data
Authorization: Bearer {token}

title: "Hatalı fatura"
content: "Faturamda yanlış bilgiler var"
priority: "ORTA"
category: "FATURALAMA"
files: [file1.pdf, screenshot.png]
```

### 3. Ticket Listesi (Admin)

```javascript
GET /api/tickets?status=ACIK&priority=YUKSEK&page=1&limit=10
Authorization: Bearer {admin-token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "tickets": [...],
    "total": 25,
    "totalPages": 3
  }
}
```

### 4. Yanıt Oluşturma

```javascript
POST /api/tickets/responses
Content-Type: application/json
Authorization: Bearer {token}

{
  "ticketId": "ticket-uuid",
  "content": "Sorununuzu inceliyoruz, kısa sürede dönüş yapacağız."
}
```

### 5. Ticket İstatistikleri (Admin)

```javascript
GET /api/tickets/stats
Authorization: Bearer {admin-token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total": 150,
    "byStatus": {
      "ACIK": 25,
      "ISLEMDE": 45,
      "COZULDU": 60,
      "KAPATILDI": 20
    },
    "byPriority": {
      "DUSUK": 30,
      "ORTA": 80,
      "YUKSEK": 35,
      "KRITIK": 5
    },
    "byCategory": {
      "TEKNIK": 40,
      "FATURALAMA": 25,
      "URUN": 35,
      "HESAP": 20,
      "SIPARIS": 15,
      "IADE": 10,
      "DIGER": 5
    }
  }
}
```

## Filtreleme Parametreleri

| Parametre | Tip | Açıklama |
|-----------|-----|----------|
| `status` | String | Ticket durumu (ACIK, ISLEMDE, COZULDU, KAPATILDI) |
| `priority` | String | Öncelik (DUSUK, ORTA, YUKSEK, KRITIK) |
| `category` | String | Kategori |
| `userId` | UUID | Kullanıcı ID (Admin için) |
| `search` | String | Başlık ve içerikte arama |
| `isAdminResponded` | Boolean | Admin yanıt durumu |
| `dateFrom` | Date | Başlangıç tarihi |
| `dateTo` | Date | Bitiş tarihi |
| `page` | Integer | Sayfa numarası |
| `limit` | Integer | Sayfa başına kayıt (max: 100) |
| `sortBy` | String | Sıralama alanı |
| `sortOrder` | String | Sıralama yönü (asc/desc) |

## Validation Kuralları

### CreateTicketRequest
- `title`: Zorunlu, 1-100 karakter string
- `content`: Zorunlu, 1-2000 karakter string
- `status`: Opsiyonel, geçerli enum değeri
- `priority`: Opsiyonel, geçerli enum değeri
- `category`: Opsiyonel, geçerli enum değeri
- `images`: Opsiyonel array
- `documents`: Opsiyonel array

### CreateTicketResponseRequest
- `ticketId`: Zorunlu, geçerli UUID
- `content`: Zorunlu, 1-5000 karakter string
- `images`: Opsiyonel array
- `documents`: Opsiyonel array

### Dosya Yükleme Kuralları
- **Maksimum dosya boyutu**: 10MB
- **İzin verilen formatlar**: 
  - Resimler: jpeg, png, gif, webp
  - Belgeler: pdf, doc, docx, xls, xlsx, txt, csv
- **Maksimum dosya sayısı**: 10

## Güvenlik Özellikleri

1. **Kimlik Doğrulama**: Tüm endpoint'ler auth middleware kullanır
2. **Yetki Kontrolü**: Admin işlemleri için ayrı yetki kontrolü
3. **Dosya Güvenliği**: Dosya türü ve boyut kontrolü
4. **Input Validation**: Tüm girdiler doğrulanır
5. **SQL Injection Koruması**: Laravel ORM kullanımı

## Dosya Yönetimi

### Dosya Depolama
- **Konum**: `storage/app/public/tickets/` ve `storage/app/public/ticket-responses/`
- **Yapı**: 
  ```
  tickets/{ticket-id}/images/
  tickets/{ticket-id}/documents/
  ticket-responses/{response-id}/images/
  ticket-responses/{response-id}/documents/
  ```

### Dosya Silme
- Ticket silindiğinde tüm dosyalar otomatik silinir
- Response silindiğinde dosyalar otomatik silinir
- Hata durumunda log kaydı tutulur

## Hata Yönetimi

Sistem aşağıdaki HTTP durum kodlarını kullanır:
- `200`: Başarılı işlem
- `201`: Başarılı oluşturma
- `204`: Başarılı silme
- `400`: Geçersiz istek
- `401`: Kimlik doğrulama hatası
- `403`: Yetki hatası
- `404`: Kayıt bulunamadı
- `500`: Sunucu hatası

## Test Örnekleri

```bash
# Ticket oluşturma (kullanıcı token gerekli)
curl -X POST "http://localhost:8080/api/tickets" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {user-token}" \
  -d '{
    "title": "Test Ticket",
    "content": "Bu bir test ticket",
    "priority": "ORTA",
    "category": "TEKNIK"
  }'

# Kendi ticketlarını listeleme
curl -X GET "http://localhost:8080/api/tickets/my-tickets?page=1&limit=5" \
  -H "Authorization: Bearer {user-token}"

# Admin - Tüm ticketları listeleme
curl -X GET "http://localhost:8080/api/tickets?status=ACIK&priority=YUKSEK" \
  -H "Authorization: Bearer {admin-token}"

# Admin - İstatistikler
curl -X GET "http://localhost:8080/api/tickets/stats" \
  -H "Authorization: Bearer {admin-token}"

# Ticket yanıtı oluşturma
curl -X POST "http://localhost:8080/api/tickets/responses" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "ticketId": "ticket-uuid",
    "content": "Bu bir yanıt"
  }'

# Admin - Ticket kapatma
curl -X PATCH "http://localhost:8080/api/tickets/{id}/close" \
  -H "Authorization: Bearer {admin-token}"
```

## Veritabanı Yapısı

### tickets tablosu
```sql
- id: UUID primary key
- title: VARCHAR(100) - ticket başlığı
- content: VARCHAR(2000) - ticket içeriği
- user_id: UUID - ticket sahibi
- status: ENUM - ticket durumu
- priority: ENUM - öncelik seviyesi
- category: ENUM - ticket kategorisi
- images: JSON - resim dosyaları
- documents: JSON - belge dosyaları
- last_response_date: TIMESTAMP - son yanıt tarihi
- last_response_by_id: UUID - son yanıt veren
- is_admin_responded: BOOLEAN - admin yanıt durumu
- closed_at: TIMESTAMP - kapatılma tarihi
- solved_at: TIMESTAMP - çözülme tarihi
- created_at, updated_at: TIMESTAMP
```

### ticket_responses tablosu
```sql
- id: UUID primary key
- ticket_id: UUID - bağlı ticket
- user_id: UUID - yanıt veren
- content: TEXT - yanıt içeriği
- images: JSON - resim dosyaları
- documents: JSON - belge dosyaları
- is_admin_response: BOOLEAN - admin yanıtı mı?
- created_at, updated_at: TIMESTAMP
```

## Frontend Entegrasyonu

### Vue.js Örneği
```javascript
// Ticket composable
const useTickets = () => {
  const createTicket = async (data) => {
    const response = await fetch('/api/tickets', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify(data)
    });
    return response.json();
  };
  
  const getMyTickets = async (filters = {}) => {
    const params = new URLSearchParams(filters);
    const response = await fetch(`/api/tickets/my-tickets?${params}`, {
      headers: { 'Authorization': `Bearer ${token}` }
    });
    return response.json();
  };
  
  const createResponse = async (data) => {
    const response = await fetch('/api/tickets/responses', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify(data)
    });
    return response.json();
  };
  
  return { createTicket, getMyTickets, createResponse };
};
```

## Performans Optimizasyonları

- **Eager Loading**: N+1 sorgu problemi önlendi
- **Index Kullanımı**: Arama ve filtreleme için veritabanı index'leri
- **Pagination**: Büyük veri setleri için sayfalama
- **File Storage**: Laravel Storage ile optimize edilmiş dosya yönetimi
- **Caching**: Model events ile cache invalidation

## Sonraki Adımlar

1. ✅ **Email Bildirimleri**: Ticket durumu değişikliklerinde email
2. ✅ **Real-time Updates**: WebSocket ile anlık güncellemeler
3. ✅ **SLA Tracking**: Yanıt süresi takibi
4. ✅ **Template Responses**: Hazır yanıt şablonları
5. ✅ **Ticket Escalation**: Otomatik yükseltme sistemi
6. ✅ **Knowledge Base**: Sık sorulan sorular entegrasyonu

## Troubleshooting

### Yaygın Sorunlar

1. **401 Unauthorized**: Token kontrolü yapın
2. **403 Forbidden**: Admin yetkisi gerekli
3. **422 Validation Error**: Gönderilen veri formatını kontrol edin
4. **File Upload Error**: Dosya boyutu ve formatını kontrol edin

### Debug Komutları
```bash
# Rotaları kontrol et
php artisan route:list --name=tickets

# Cache temizle
php artisan cache:clear

# Storage link oluştur
php artisan storage:link

# Logları kontrol et
tail -f storage/logs/laravel.log
```

---

**Not**: Bu sistem Laravel 11 ve PHP 8.2+ ile uyumludur. Production ortamında dosya depolama için AWS S3 veya benzeri cloud storage kullanılması önerilir.
