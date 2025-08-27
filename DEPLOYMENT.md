# Anka B2B Management - Hosting Deployment Guide

## Gereksinimler
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js 18+ (sadece build için)

## 1. Dosyaları Hosting'e Yükleme

### Dosya Yapısı:
```
public_html/
├── public/ (Laravel public klasörü içeriği buraya)
├── app/
├── bootstrap/
├── config/
├── database/
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── artisan
├── composer.json
└── deploy.sh
```

### Önemli:
- `public` klasörünün içeriği doğrudan `public_html` içine kopyalanmalı
- Diğer tüm dosyalar `public_html` altında olmalı
- `.env` dosyası mutlaka yüklenmeli

## 2. .env Dosyası Yapılandırması

Zaten hazırlanmış .env dosyası:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ankamusluk.com
DB_DATABASE=ankamusl_anka-b2b-management-db
DB_USERNAME=ankamusl_irfan
DB_PASSWORD=qx491AY*
```

## 3. Veritabanı Kurulumu

### 3.1 MySQL Veritabanını İçe Aktar
```bash
# Mevcut veritabanını export et
mysqldump -u local_user -p local_database > database_backup.sql

# Hosting'de import et
mysql -u ankamusl_irfan -p ankamusl_anka-b2b-management-db < database_backup.sql
```

### 3.2 Production URL'lerini Güncelle
```sql
-- APP_URL'i güncelle
UPDATE company_info SET logo_url = REPLACE(logo_url, 'http://127.0.0.1:8000', 'https://ankamusluk.com');
UPDATE products SET main_image = REPLACE(main_image, 'http://127.0.0.1:8000', 'https://ankamusluk.com');
```

## 4. Deployment Script Çalıştır

SSH ile hosting'e bağlan ve:
```bash
cd /path/to/your/application
./deploy.sh
```

## 5. Manuel Kurulum (SSH yoksa)

cPanel File Manager üzerinden:

### 5.1 Dosya İzinleri
- `storage/` klasörü: 775
- `bootstrap/cache/` klasörü: 775
- `public/` dosyalar: 755

### 5.2 Composer (eğer SSH varsa)
```bash
composer install --no-dev --optimize-autoloader
```

### 5.3 Artisan Komutları (SSH varsa)
```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

## 6. index.php Düzenlemesi

`public_html/index.php` dosyasını düzenle:
```php
require __DIR__.'/bootstrap/app.php';
```
yerine:
```php
require __DIR__.'/bootstrap/app.php';
```

## 7. Güvenlik Kontrolleri

### 7.1 .env Dosyası Koruması
`.htaccess` dosyasına ekle:
```apache
<Files .env>
    Order allow,deny
    Deny from all
</Files>
```

### 7.2 Vendor Klasörü Koruması
```apache
<Directory "vendor">
    Order allow,deny
    Deny from all
</Directory>
```

## 8. SSL Sertifikası

Let's Encrypt ücretsiz SSL:
- cPanel > SSL/TLS > Let's Encrypt
- Domain: ankamusluk.com
- Auto-renewal: Aktif

## 9. Test Listesi

### 9.1 Temel Testler
- [ ] Ana sayfa açılıyor: https://ankamusluk.com
- [ ] Admin girişi: https://ankamusluk.com/admin/login
- [ ] Müşteri girişi: https://ankamusluk.com/login
- [ ] Ürün sayfaları çalışıyor
- [ ] Sepet işlemleri çalışıyor

### 9.2 Veritabanı Testleri
- [ ] Kullanıcılar görünüyor
- [ ] Ürünler listeleniyor
- [ ] Siparişler görünüyor
- [ ] Kategoriler çalışıyor

### 9.3 Email Testleri
- [ ] Kayıt email'i gidiyor
- [ ] Sipariş onay email'i gidiyor
- [ ] İletişim formu çalışıyor

## 10. Performans Optimizasyonu

### 10.1 OPcache (PHP.ini)
```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

### 10.2 Gzip Compression (.htaccess'de zaten var)

### 10.3 Browser Caching (.htaccess'de zaten var)

## 11. Backup Stratejisi

### 11.1 Veritabanı Backup
```bash
# Günlük backup
mysqldump -u ankamusl_irfan -p ankamusl_anka-b2b-management-db > backup_$(date +%Y%m%d).sql
```

### 11.2 Dosya Backup
- cPanel > Backup > Full Backup (Haftalık)
- storage/app/public klasörü ayrıca yedeklenmeli

## 12. Monitoring

### 12.1 Log Monitoring
```bash
tail -f storage/logs/laravel.log
```

### 12.2 Error Pages
- 500 error: `public/500.html`
- 404 error: `public/404.html`
- Maintenance: `public/maintenance.html`

## Sorun Giderme

### Uygulama Açılmıyor
1. .env dosyası doğru mu?
2. APP_KEY var mı?
3. Dosya izinleri 775/755 mi?

### Resimler Görünmüyor
1. `php artisan storage:link` çalıştırıldı mı?
2. Cloudinary ayarları doğru mu?

### Email Gitmiyor
1. Admin panelden email ayarları yapıldı mı?
2. Gmail App Password doğru mu?

### 500 Error
1. `storage/logs/laravel.log` kontrol et
2. `php artisan config:clear` çalıştır

## İletişim
Sorun durumunda: garaleles@gmail.com
