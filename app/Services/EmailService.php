<?php

namespace App\Services;

use App\Models\EmailConfig;
use App\Models\CompanyInfo;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Swift_Mailer;
use Swift_SmtpTransport;
use Swift_Message;

class EmailService
{
    private EncryptionService $encryptionService;

    public function __construct(EncryptionService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }

    private function getDynamicMailerConfig(): array
    {
        logger()->info('[EmailService] getDynamicMailerConfig: Dinamik e-posta yapılandırması alınıyor...');
        
        try {
            $activeConfig = EmailConfig::where('is_active', true)->first();
            
            if (!$activeConfig) {
                throw new Exception('Aktif e-posta yapılandırması veritabanında bulunamadı.');
            }
            
            logger()->info('[EmailService] getDynamicMailerConfig: Veritabanından aktif yapılandırma başarıyla alındı.');

            $decryptedPassword = $activeConfig->getDecryptedPassword();
            
            if (!$decryptedPassword) {
                logger()->error('[EmailService] getDynamicMailerConfig: E-posta şifresi çözülemedi!');
                throw new Exception('E-posta şifresi çözülemedi.');
            }
            
            logger()->info('[EmailService] getDynamicMailerConfig: E-posta şifresi başarıyla çözüldü.');

            $config = [
                'transport' => [
                    'host' => $activeConfig->host,
                    'port' => $activeConfig->port,
                    'secure' => $activeConfig->secure,
                    'auth' => [
                        'user' => $activeConfig->user,
                        'pass' => $decryptedPassword,
                    ],
                ],
                'defaults' => [
                    'from' => [
                        'address' => $activeConfig->from_address,
                        'name' => $activeConfig->from_name,
                    ],
                ],
                'frontendUrl' => $activeConfig->frontend_url,
            ];
            
            logger()->info('[EmailService] getDynamicMailerConfig: Veritabanı yapılandırması başarıyla oluşturuldu.', [
                'host' => $config['transport']['host'], 
                'user' => $config['transport']['auth']['user']
            ]);
            
            return $config;

        } catch (Exception $error) {
            logger()->warning("[EmailService] getDynamicMailerConfig: Hata oluştu, .env dosyasına fallback yapılıyor. Hata: {$error->getMessage()}");
            
            $envConfig = [
                'transport' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'secure' => config('mail.mailers.smtp.encryption') === 'tls',
                    'auth' => [
                        'user' => config('mail.mailers.smtp.username'),
                        'pass' => config('mail.mailers.smtp.password'),
                    ],
                ],
                'defaults' => [
                    'from' => [
                        'address' => config('mail.from.address'),
                        'name' => config('mail.from.name', 'Anka B2B Management'),
                    ],
                ],
                'frontendUrl' => config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:4200')),
            ];
            
            logger()->info('[EmailService] getDynamicMailerConfig: .env yapılandırması kullanılıyor.', [
                'host' => $envConfig['transport']['host'], 
                'user' => $envConfig['transport']['auth']['user']
            ]);
            
            return $envConfig;
        }
    }

    /**
     * Setup dynamic mail configuration for Laravel Mail
     */
    private function setupDynamicMailConfig(): void
    {
        try {
            $config = $this->getDynamicMailerConfig();
            
            // Set runtime mail configuration
            Config::set([
                'mail.mailers.smtp.host' => $config['transport']['host'],
                'mail.mailers.smtp.port' => $config['transport']['port'],
                'mail.mailers.smtp.encryption' => $config['transport']['secure'] ? 'tls' : null,
                'mail.mailers.smtp.username' => $config['transport']['auth']['user'],
                'mail.mailers.smtp.password' => $config['transport']['auth']['pass'],
                'mail.from.address' => $config['defaults']['from']['address'],
                'mail.from.name' => $config['defaults']['from']['name'],
            ]);
            
            // Purge the mailer instance to force recreation with new config
            Mail::purge('smtp');
            
            \Log::info('[EmailService] setupDynamicMailConfig: Mail yapılandırması başarıyla güncellendi.');
            
        } catch (Exception $e) {
            \Log::error('[EmailService] setupDynamicMailConfig: Mail yapılandırması güncellenirken hata oluştu.', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function sendVerificationEmail(array $data): void
    {
        $config = $this->getDynamicMailerConfig();
        $verificationUrl = "{$config['frontendUrl']}/auth/verify-email?token={$data['verificationToken']}";

        $this->sendEmail([
            'to' => $data['email'],
            'subject' => 'Anka B2B Management - E-posta Doğrulama',
            'html' => $this->getVerificationEmailTemplate($data['firstName'], $verificationUrl),
            'config' => $config,
        ]);

        logger()->info("Doğrulama e-postası gönderildi: {$data['email']}");
    }

    public function sendPasswordResetEmail(array $data): void
    {
        $config = $this->getDynamicMailerConfig();
        
        // Eğer resetUrl gönderilmişse onu kullan, yoksa eskisi gibi oluştur
        if (isset($data['resetUrl'])) {
            $resetUrl = $data['resetUrl'];
        } else {
            $resetUrl = "{$config['frontendUrl']}/auth/reset-password?token={$data['resetToken']}";
        }

        $this->sendEmail([
            'to' => $data['email'],
            'subject' => 'Anka B2B Management - Şifre Sıfırlama',
            'html' => $this->getPasswordResetEmailTemplate($data['firstName'], $resetUrl),
            'config' => $config,
        ]);
    }

    public function sendOrderStatusUpdateEmail(array $orderData): void
    {
        logger()->info("[EmailService] sendOrderStatusUpdateEmail: {$orderData['orderNumber']} numaralı sipariş için durum güncelleme e-postası gönderimi başlatıldı.");
        
        $config = $this->getDynamicMailerConfig();
        $htmlContent = $this->getOrderStatusUpdateTemplate($orderData);
        $subject = "Anka B2B Management - Sipariş Durumu Güncellendi: {$orderData['status']}";

        $this->sendEmail([
            'to' => $orderData['email'],
            'subject' => $subject,
            'html' => $htmlContent,
            'config' => $config,
        ]);

        logger()->info("[EmailService] sendOrderStatusUpdateEmail: E-posta başarıyla gönderildi!");
    }

    public function sendOrderConfirmationEmail(array $orderData): void
    {
        logger()->info("[EmailService] sendOrderConfirmationEmail: {$orderData['orderNumber']} numaralı sipariş için e-posta gönderimi başlatıldı.");
        
        $config = $this->getDynamicMailerConfig();
        
        $subject = $orderData['paymentMethod'] === 'BANK_TRANSFER' 
            ? 'Anka B2B Management - Siparişiniz Alındı (Banka Havalesi)'
            : 'Anka B2B Management - Siparişiniz Onaylandı';
            
        $htmlContent = $orderData['paymentMethod'] === 'BANK_TRANSFER'
            ? $this->getBankTransferOrderTemplate($orderData)
            : $this->getCreditCardOrderTemplate($orderData);

        $this->sendEmail([
            'to' => $orderData['email'],
            'subject' => $subject,
            'html' => $htmlContent,
            'config' => $config,
        ]);

        logger()->info("[EmailService] sendOrderConfirmationEmail: E-posta başarıyla gönderildi!");
    }

    public function sendAnonymousMessageReply(array $messageData): void
    {
        logger()->info("[EmailService] sendAnonymousMessageReply: {$messageData['email']} adresine yanıt e-postası gönderimi başlatıldı.");
        
        $config = $this->getDynamicMailerConfig();
        $htmlContent = $this->getAnonymousMessageReplyTemplate($messageData);
        $subject = "Re: {$messageData['subject']}";

        $this->sendEmail([
            'to' => $messageData['email'],
            'subject' => $subject,
            'html' => $htmlContent,
            'config' => $config,
        ]);

        logger()->info("[EmailService] sendAnonymousMessageReply: E-posta başarıyla gönderildi!");
    }

    public function sendNewAnonymousMessageNotification(array $messageData): void
    {
        logger()->info('[EmailService] sendNewAnonymousMessageNotification: Yeni anonim mesaj bildirimi gönderimi başlatıldı.');
        
        $config = $this->getDynamicMailerConfig();
        $emailConfig = EmailConfig::where('is_active', true)->first();

        if (!$emailConfig?->admin_notification_email) {
            logger()->warning('[EmailService] Admin bildirim e-postası konfigürasyonu bulunamadı');
            return;
        }

        $htmlContent = $this->getNewAnonymousMessageNotificationTemplate($messageData);
        $subject = "🔔 Yeni Mesaj: {$messageData['subject']}";

        $this->sendEmail([
            'to' => $emailConfig->admin_notification_email,
            'subject' => $subject,
            'html' => $htmlContent,
            'config' => $config,
        ]);

        logger()->info('[EmailService] sendNewAnonymousMessageNotification: E-posta başarıyla gönderildi!');
    }

    private function sendEmail(array $params): void
    {
        try {
            // Configure mailer dynamically
            Config::set([
                'mail.mailers.smtp.host' => $params['config']['transport']['host'],
                'mail.mailers.smtp.port' => $params['config']['transport']['port'],
                'mail.mailers.smtp.encryption' => $params['config']['transport']['secure'] ? 'tls' : null,
                'mail.mailers.smtp.username' => $params['config']['transport']['auth']['user'],
                'mail.mailers.smtp.password' => $params['config']['transport']['auth']['pass'],
                'mail.from.address' => $params['config']['defaults']['from']['address'],
                'mail.from.name' => $params['config']['defaults']['from']['name'],
            ]);

            Mail::html($params['html'], function ($message) use ($params) {
                $message->to($params['to'])
                       ->subject($params['subject']);
            });

        } catch (Exception $error) {
            logger()->error('E-posta gönderme hatası:', ['error' => $error->getMessage()]);
            throw new Exception('E-posta gönderilirken bir hata oluştu: ' . $error->getMessage());
        }
    }

    private function getVerificationEmailTemplate(string $firstName, string $verificationUrl): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>E-posta Doğrulama</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .button { display: inline-block; background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🏢 Anka B2B Management</h1>
                    <h2>Hoş Geldiniz!</h2>
                </div>
                <div class='content'>
                    <p>Merhaba <strong>{$firstName}</strong>,</p>
                    <p>Anka B2B Management'e kayıt olduğunuz için teşekkür ederiz! Hesabınızı aktifleştirmek için e-posta adresinizi doğrulamanız gerekmektedir.</p>
                    <p>Aşağıdaki butona tıklayarak e-posta doğrulama işlemini tamamlayabilirsiniz:</p>
                    <div style='text-align: center;'>
                        <a href='{$verificationUrl}' class='button'>E-postamı Doğrula</a>
                    </div>
                    <p>Eğer buton çalışmıyorsa, aşağıdaki linki tarayıcınıza kopyalayabilirsiniz:</p>
                    <p style='word-break: break-all; background: #eee; padding: 10px; border-radius: 5px;'>{$verificationUrl}</p>
                    <p><strong>Not:</strong> Bu link 24 saat geçerlidir.</p>
                    <p>İyi çalışmalar dileriz!</p>
                </div>
                <div class='footer'>
                    <p>Bu e-posta otomatik olarak gönderilmiştir. Lütfen yanıtlamayınız.</p>
                    <p>&copy; 2025 Anka B2B Management. Tüm hakları saklıdır.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getPasswordResetEmailTemplate(string $firstName, string $resetUrl): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Şifre Sıfırlama</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .button { display: inline-block; background: #f5576c; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🏢 Anka B2B Management</h1>
                    <h2>Şifre Sıfırlama</h2>
                </div>
                <div class='content'>
                    <p>Merhaba <strong>{$firstName}</strong>,</p>
                    <p>Hesabınız için şifre sıfırlama talebinde bulundunuz. Yeni şifrenizi belirlemek için aşağıdaki butona tıklayın:</p>
                    <div style='text-align: center;'>
                        <a href='{$resetUrl}' class='button'>Şifremi Sıfırla</a>
                    </div>
                    <p>Eğer buton çalışmıyorsa, aşağıdaki linki tarayıcınıza kopyalayabilirsiniz:</p>
                    <p style='word-break: break-all; background: #eee; padding: 10px; border-radius: 5px;'>{$resetUrl}</p>
                    <div class='warning'>
                        <strong>⚠️ Güvenlik Uyarısı:</strong>
                        <ul>
                            <li>Bu link sadece 10 dakika geçerlidir</li>
                            <li>Eğer bu talebi siz yapmadıysanız, bu e-postayı görmezden gelebilirsiniz</li>
                            <li>Şifreniz değiştirilmeyecektir</li>
                        </ul>
                    </div>
                </div>
                <div class='footer'>
                    <p>Bu e-posta otomatik olarak gönderilmiştir. Lütfen yanıtlamayınız.</p>
                    <p>&copy; 2025 Anka B2B Management. Tüm hakları saklıdır.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    // Diğer template metodları da benzer şekilde implement edilecek...
    private function getOrderStatusUpdateTemplate(array $orderData): string
    {
        // Basit bir template - gerçek projede daha detaylı olacak
        return "<h1>Sipariş Durumu Güncellendi</h1><p>Merhaba {$orderData['customerName']}, {$orderData['orderNumber']} numaralı siparişinizin durumu: {$orderData['status']}</p>";
    }

    private function getBankTransferOrderTemplate(array $orderData): string
    {
        return "<h1>Sipariş Onayı - Banka Havalesi</h1><p>Merhaba {$orderData['customerName']}, {$orderData['orderNumber']} numaralı siparişiniz alınmıştır.</p>";
    }

    private function getCreditCardOrderTemplate(array $orderData): string
    {
        return "<h1>Sipariş Onayı - Kredi Kartı</h1><p>Merhaba {$orderData['customerName']}, {$orderData['orderNumber']} numaralı siparişiniz onaylanmıştır.</p>";
    }

    private function getAnonymousMessageReplyTemplate(array $messageData): string
    {
        return "<h1>Mesajınıza Yanıt</h1><p>Merhaba {$messageData['name']}, mesajınıza yanıt: {$messageData['reply']}</p>";
    }

    private function getNewAnonymousMessageNotificationTemplate(array $messageData): string
    {
        return "<h1>Yeni Mesaj Bildirimi</h1><p>{$messageData['name']} adlı kullanıcıdan yeni mesaj: {$messageData['message']}</p>";
    }

    /**
     * Send welcome email to new customer
     */
    public function sendCustomerWelcomeEmail(array $customerData, string $password): bool
    {
        try {
            \Log::info('[EmailService] sendCustomerWelcomeEmail: Müşteri hoş geldin e-postası gönderiliyor...', [
                'email' => $customerData['email'],
                'name' => $customerData['name']
            ]);

            $this->setupDynamicMailConfig();
            
            // Subject için user'ın firma adını kullan (companyname varsa o, yoksa name)
            $userCompanyName = !empty($customerData['companyname']) 
                ? $customerData['companyname'] 
                : $customerData['name'];
            $subject = 'Hoş Geldiniz - ' . $userCompanyName;
            
            $htmlContent = $this->getCustomerWelcomeTemplate($customerData, $password);

            Mail::html($htmlContent, function ($message) use ($customerData, $subject) {
                $message->to($customerData['email'], $customerData['name'] . ' ' . $customerData['lastname'])
                       ->subject($subject);
            });

            \Log::info('[EmailService] sendCustomerWelcomeEmail: Hoş geldin e-postası başarıyla gönderildi.');
            return true;

        } catch (Exception $e) {
            \Log::error('[EmailService] sendCustomerWelcomeEmail: Hoş geldin e-postası gönderilirken hata oluştu.', [
                'error' => $e->getMessage(),
                'email' => $customerData['email'] ?? 'unknown'
            ]);
            return false;
        }
    }

    private function getCustomerWelcomeTemplate(array $customerData, string $password): string
    {
        // İçerik için CompanyInfo tablosundan firma adını al
        $companyInfo = CompanyInfo::first();
        $companyName = $companyInfo?->name ?? config('app.name', 'Anka B2B Management');
        
        // Subject için user'ın firma adını kullan (companyname varsa o, yoksa name)
        $userCompanyName = !empty($customerData['companyname']) 
            ? $customerData['companyname'] 
            : $customerData['name'];
        
        $appUrl = config('app.url');
        $currentDate = now()->format('d.m.Y H:i');
        
        return "
        <!DOCTYPE html>
        <html lang='tr'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Hoş Geldiniz - {$userCompanyName}</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    max-width: 600px;
                    margin: 0 auto;
                    padding: 20px;
                    background-color: #f4f4f4;
                }
                .container {
                    background: white;
                    border-radius: 10px;
                    overflow: hidden;
                    box-shadow: 0 0 20px rgba(0,0,0,0.1);
                }
                .header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 30px;
                    text-align: center;
                }
                .content {
                    padding: 30px;
                }
                .credentials-box {
                    background: #f8f9fa;
                    border: 2px solid #e3e3e3;
                    border-radius: 8px;
                    padding: 20px;
                    margin: 20px 0;
                }
                .credential-item {
                    display: flex;
                    justify-content: space-between;
                    margin: 10px 0;
                    padding: 10px;
                    background: white;
                    border-radius: 5px;
                    border-left: 4px solid #007bff;
                }
                .credential-label {
                    font-weight: bold;
                    color: #495057;
                }
                .credential-value {
                    font-family: monospace;
                    background: #e9ecef;
                    padding: 5px 10px;
                    border-radius: 3px;
                    color: #212529;
                    font-weight: bold;
                }
                .warning-box {
                    background: #fff3cd;
                    border: 1px solid #ffeaa7;
                    border-radius: 5px;
                    padding: 15px;
                    margin: 20px 0;
                    border-left: 4px solid #856404;
                }
                .button {
                    display: inline-block;
                    background: #007bff;
                    color: white;
                    padding: 12px 25px;
                    text-decoration: none;
                    border-radius: 5px;
                    margin: 20px 0;
                    font-weight: bold;
                }
                .info-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 20px 0;
                }
                .info-table td {
                    padding: 10px;
                    border-bottom: 1px solid #eee;
                }
                .info-table td:first-child {
                    font-weight: bold;
                    color: #495057;
                    width: 40%;
                }
                .footer {
                    text-align: center;
                    margin-top: 30px;
                    padding: 20px;
                    background: #f8f9fa;
                    color: #666;
                    font-size: 14px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎉 Hoş Geldiniz!</h1>
                    <p>{$companyName} ailesine katıldığınız için teşekkür ederiz.</p>
                </div>
                
                <div class='content'>
                    <p>Merhaba <strong>{$customerData['name']} {$customerData['lastname']}</strong>,</p>
                    
                    <p>Müşteri hesabınız başarıyla oluşturulmuştur. Aşağıdaki bilgileri kullanarak sistemimize giriş yapabilirsiniz:</p>
                    
                    <div class='credentials-box'>
                        <h3 style='margin-top: 0; color: #495057; text-align: center;'>🔐 Giriş Bilgileriniz</h3>
                        
                        <div class='credential-item'>
                            <span class='credential-label'>Kullanıcı Adı (E-posta):</span>
                            <span class='credential-value'>{$customerData['email']}</span>
                        </div>
                        
                        <div class='credential-item'>
                            <span class='credential-label'>Şifre:</span>
                            <span class='credential-value'>{$password}</span>
                        </div>
                    </div>
                    
                    <div class='warning-box'>
                        <h4 style='margin-top: 0; color: #856404;'>🔒 Güvenlik Önerisi</h4>
                        <p style='margin-bottom: 0; color: #856404;'>
                            Güvenliğiniz için ilk giriş yaptıktan sonra şifrenizi değiştirmenizi önemle tavsiye ederiz. 
                            Bu işlemi \"Profil > Şifre Değiştir\" menüsünden gerçekleştirebilirsiniz.
                        </p>
                    </div>
                    
                    <div style='text-align: center;'>
                        <a href='{$appUrl}/login' class='button'>
                            🚀 Sisteme Giriş Yap
                        </a>
                    </div>
                    
                    <h3>📋 Hesap Bilgileriniz:</h3>
                    <table class='info-table'>
                        <tr>
                            <td>Ad Soyad:</td>
                            <td>{$customerData['name']} {$customerData['lastname']}</td>
                        </tr>
                        <tr>
                            <td>E-posta:</td>
                            <td>{$customerData['email']}</td>
                        </tr>";
        
        if (!empty($customerData['phone'])) {
            $htmlContent .= "<tr><td>Telefon:</td><td>{$customerData['phone']}</td></tr>";
        }
        
        if ($customerData['type'] === 'corporate' && !empty($customerData['companyname'])) {
            $htmlContent .= "<tr><td>Şirket:</td><td>{$customerData['companyname']}</td></tr>";
        }
        
        $accountType = $customerData['type'] === 'corporate' ? 'Kurumsal' : 'Bireysel';
        
        $htmlContent .= "
                        <tr>
                            <td>Hesap Türü:</td>
                            <td>{$accountType}</td>
                        </tr>
                        <tr>
                            <td>Kayıt Tarihi:</td>
                            <td>{$currentDate}</td>
                        </tr>
                    </table>
                    
                    <p>Herhangi bir sorunuz olursa, bizimle iletişime geçmekten çekinmeyin.</p>
                    
                    <p>Saygılarımızla,<br>
                    <strong>{$appName}</strong></p>
                </div>
                
                <div class='footer'>
                    <p>Bu e-posta otomatik olarak gönderilmiştir. Lütfen bu e-postaya yanıt vermeyiniz.</p>
                    <p>© " . date('Y') . " {$appName}. Tüm hakları saklıdır.</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $htmlContent;
    }
}
