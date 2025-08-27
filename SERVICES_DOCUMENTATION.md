# Laravel Services Documentation

Bu dokümantasyon, NestJS'den Laravel'e dönüştürülen özel servislerin ve admin bootstrap sisteminin kullanımını açıklamaktadır.

## 1. CloudinaryService

Cloudinary ile dosya yükleme, silme ve transformasyon işlemleri için kullanılır.

### Kurulum

```php
// Service otomatik olarak dependency injection ile kullanılabilir
use App\Services\CloudinaryService;

class ProductController extends Controller
{
    public function __construct(private CloudinaryService $cloudinaryService)
    {
    }
}
```

### Kullanım Örnekleri

#### Basit Dosya Yükleme
```php
public function uploadImage(Request $request)
{
    $file = $request->file('image');
    
    $result = $this->cloudinaryService->uploadFile($file, [
        'folder' => 'products',
        'public_id' => 'product-' . time()
    ]);
    
    return response()->json($result);
}
```

#### Özel Yükleme Metodları
```php
// Ürün resmi yükleme
$result = $this->cloudinaryService->uploadProductImage($file, 'Ürün Adı', 0);

// Kullanıcı profil fotoğrafı yükleme
$result = $this->cloudinaryService->uploadUserProfilePicture($file, 'Kullanıcı Adı');

// Ticket resmi yükleme
$result = $this->cloudinaryService->uploadTicketImage($file, $ticketId, 0);

// Ticket dökümanı yükleme
$result = $this->cloudinaryService->uploadTicketDocument($file, $ticketId, 0);
```

#### Dosya Silme
```php
// Tek dosya silme
$result = $this->cloudinaryService->deleteFile('public_id');

// Çoklu dosya silme
$result = $this->cloudinaryService->deleteFiles(['public_id1', 'public_id2']);
```

#### Base64 ve URL'den Yükleme
```php
// Base64 string yükleme
$result = $this->cloudinaryService->uploadBase64($base64String, ['folder' => 'uploads']);

// URL'den yükleme
$result = $this->cloudinaryService->uploadFromUrl('https://example.com/image.jpg');
```

## 2. EncryptionService

Hassas verilerin şifrelenmesi için kullanılır.

### Kurulum

```php
use App\Services\EncryptionService;

class EmailConfigController extends Controller
{
    public function __construct(private EncryptionService $encryptionService)
    {
    }
}
```

### Kullanım Örnekleri

#### Şifreleme ve Çözme
```php
// Şifreleme
$encrypted = $this->encryptionService->encrypt('gizli_veri');

// Çözme
$decrypted = $this->encryptionService->decrypt($encrypted);

// Güvenli çözme (hata durumunda orijinal veriyi döner)
$safeDecrypted = $this->encryptionService->safeDecrypt($encrypted);
```

#### Şifrelenmiş Veri Kontrolü
```php
if ($this->encryptionService->isEncrypted($data)) {
    $decrypted = $this->encryptionService->decrypt($data);
}
```

## 3. EmailService

E-posta gönderme işlemleri için kullanılır.

### Kurulum

```php
use App\Services\EmailService;

class AuthController extends Controller
{
    public function __construct(private EmailService $emailService)
    {
    }
}
```

### Kullanım Örnekleri

#### E-posta Doğrulama Gönderme
```php
$this->emailService->sendVerificationEmail([
    'email' => $user->email,
    'firstName' => $user->name,
    'verificationToken' => $user->verification_token
]);
```

#### Şifre Sıfırlama E-postası
```php
$this->emailService->sendPasswordResetEmail([
    'email' => $user->email,
    'firstName' => $user->name,
    'resetToken' => $resetToken
]);
```

#### Sipariş Onay E-postası
```php
$this->emailService->sendOrderConfirmationEmail([
    'email' => $order->user->email,
    'customerName' => $order->user->name,
    'orderNumber' => $order->order_number,
    'orderItems' => $order->items->toArray(),
    'paymentMethod' => $order->payment_method,
    'total' => $order->total,
    // ... diğer veriler
]);
```

#### Sipariş Durum Güncelleme E-postası
```php
$this->emailService->sendOrderStatusUpdateEmail([
    'email' => $order->user->email,
    'customerName' => $order->user->name,
    'orderNumber' => $order->order_number,
    'status' => 'Kargolandı',
    'statusMessage' => 'Siparişiniz kargoya verilmiştir.',
    'trackingNumber' => '1234567890',
    'cargoCompany' => 'Aras Kargo'
]);
```

#### Anonim Mesaj Yanıtı
```php
$this->emailService->sendAnonymousMessageReply([
    'email' => $message->email,
    'name' => $message->name,
    'subject' => $message->subject,
    'originalMessage' => $message->message,
    'reply' => 'Yanıt mesajı',
    'createdAt' => $message->created_at
]);
```

## Konfigürasyon

### .env Dosyası Ayarları

```env
# Cloudinary
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret

# Encryption
ENCRYPTION_ALGORITHM=AES-256-CBC
ENCRYPTION_KEY=64_character_hex_key
ENCRYPTION_IV=32_character_hex_iv

# Frontend URL
FRONTEND_URL=http://localhost:4200
```

### Encryption Key ve IV Oluşturma

```bash
# 32 byte (64 hex karakter) key oluşturma
php -r "echo bin2hex(random_bytes(32)) . PHP_EOL;"

# 16 byte (32 hex karakter) IV oluşturma
php -r "echo bin2hex(random_bytes(16)) . PHP_EOL;"
```

## Controller Örnekleri

### Ticket Controller Örneği
```php
<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\CloudinaryService;
use App\Services\EmailService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        private CloudinaryService $cloudinaryService,
        private EmailService $emailService
    ) {}

    public function store(Request $request)
    {
        $ticket = Ticket::create($request->validated());

        // Resim yükleme
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $index => $file) {
                $result = $this->cloudinaryService->uploadTicketImage(
                    $file, 
                    $ticket->id, 
                    $index
                );
                $images[] = [
                    'public_id' => $result['public_id'],
                    'url' => $result['secure_url']
                ];
            }
            $ticket->update(['images' => $images]);
        }

        return response()->json($ticket);
    }
}
```

### Email Config Controller Örneği
```php
<?php

namespace App\Http\Controllers;

use App\Models\EmailConfig;
use App\Services\EncryptionService;
use Illuminate\Http\Request;

class EmailConfigController extends Controller
{
    public function __construct(private EncryptionService $encryptionService)
    {
    }

    public function store(Request $request)
    {
        $data = $request->validated();
        
        // Şifreyi şifrele
        if (isset($data['password'])) {
            $data['password'] = $this->encryptionService->encrypt($data['password']);
        }

        $config = EmailConfig::create($data);
        
        return response()->json($config);
    }
}
```

## Hata Yönetimi

Tüm service'ler Exception fırlatır, bu nedenle try-catch kullanın:

```php
try {
    $result = $this->cloudinaryService->uploadFile($file);
} catch (Exception $e) {
    return response()->json(['error' => $e->getMessage()], 500);
}
```

## Test Örnekleri

```php
// Feature Test
public function test_can_upload_image()
{
    $file = UploadedFile::fake()->image('test.jpg');
    
    $cloudinaryService = app(CloudinaryService::class);
    $result = $cloudinaryService->uploadFile($file);
    
    $this->assertArrayHasKey('public_id', $result);
    $this->assertArrayHasKey('secure_url', $result);
}
```

## 4. AdminSeeder ve Bootstrap Sistemi

NestJS'deki AdminSeeder sistemi Laravel'e dönüştürülmüştür. Sistem hem manuel seeder hem de otomatik bootstrap olarak çalışır.

### Konfigürasyon

```bash
# .env dosyasına eklenecek değişkenler
ADMIN_EMAIL=garaleles@gmail.com
ADMIN_PASSWORD=Kral1299
ADMIN_NAME=Admin
ADMIN_LASTNAME=Admin
```

### Manuel Admin Oluşturma

```bash
# AdminSeeder'ı çalıştır
php artisan db:seed --class=AdminSeeder

# Tüm seeder'ları çalıştır (AdminSeeder dahil)
php artisan db:seed

# Admin kullanıcılarını kontrol et
php artisan admin:check
```

### Otomatik Bootstrap

Sistem web istekleri sırasında otomatik olarak admin kontrolü yapar:

```php
// CustomServiceProvider içinde otomatik çalışır
// Sadece web istekleri için (console komutları için değil)
if (!app()->runningInConsole()) {
    $this->app->booted(function () {
        $adminService = $this->app->make(AdminBootstrapService::class);
        $adminService->initializeAdminOnBootstrap();
    });
}
```

### AdminBootstrapService Kullanımı

```php
use App\Services\AdminBootstrapService;

class SomeController extends Controller
{
    public function __construct(
        private AdminBootstrapService $adminBootstrapService
    ) {}

    public function ensureAdmin()
    {
        $this->adminBootstrapService->initializeAdmin();
    }
}
```

### Admin Kontrolü

```php
use App\Models\User;

// Admin kullanıcılarını listele
$admins = User::where('role', User::ROLE_ADMIN)->get();

// Admin var mı kontrol et
$hasAdmin = User::where('role', User::ROLE_ADMIN)->exists();
```

## Sonuç

Bu service'ler ve AdminSeeder sistemi artık Laravel uygulamanızda kullanıma hazır!
