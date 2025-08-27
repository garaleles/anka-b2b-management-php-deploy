<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoş Geldiniz - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .credentials-box {
            background: white;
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
            background: #f8f9fa;
            border-radius: 5px;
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
        }
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hoş Geldiniz!</h1>
        <p>{{ config('app.name') }} ailesine katıldığınız için teşekkür ederiz.</p>
    </div>
    
    <div class="content">
        <p>Merhaba <strong>{{ $customer['name'] }} {{ $customer['lastname'] }}</strong>,</p>
        
        <p>Müşteri hesabınız başarıyla oluşturulmuştur. Aşağıdaki bilgileri kullanarak sistemimize giriş yapabilirsiniz:</p>
        
        <div class="credentials-box">
            <h3 style="margin-top: 0; color: #495057;">Giriş Bilgileriniz</h3>
            
            <div class="credential-item">
                <span class="credential-label">Kullanıcı Adı (E-posta):</span>
                <span class="credential-value">{{ $customer['email'] }}</span>
            </div>
            
            <div class="credential-item">
                <span class="credential-label">Şifre:</span>
                <span class="credential-value">{{ $password }}</span>
            </div>
        </div>
        
        <div class="warning-box">
            <h4 style="margin-top: 0; color: #856404;">🔒 Güvenlik Önerisi</h4>
            <p style="margin-bottom: 0; color: #856404;">
                Güvenliğiniz için ilk giriş yaptıktan sonra şifrenizi değiştirmenizi önemle tavsiye ederiz. 
                Bu işlemi "Profil > Şifre Değiştir" menüsünden gerçekleştirebilirsiniz.
            </p>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ config('app.url') }}/login" class="button">
                Sisteme Giriş Yap
            </a>
        </div>
        
        <h3>Hesap Bilgileriniz:</h3>
        <ul>
            <li><strong>Ad Soyad:</strong> {{ $customer['name'] }} {{ $customer['lastname'] }}</li>
            <li><strong>E-posta:</strong> {{ $customer['email'] }}</li>
            @if($customer['phone'])
                <li><strong>Telefon:</strong> {{ $customer['phone'] }}</li>
            @endif
            @if($customer['type'] === 'corporate' && $customer['companyname'])
                <li><strong>Şirket:</strong> {{ $customer['companyname'] }}</li>
            @endif
            <li><strong>Hesap Türü:</strong> {{ $customer['type'] === 'corporate' ? 'Kurumsal' : 'Bireysel' }}</li>
            <li><strong>Kayıt Tarihi:</strong> {{ now()->format('d.m.Y H:i') }}</li>
        </ul>
        
        <p>Herhangi bir sorunuz olursa, bizimle iletişime geçmekten çekinmeyin.</p>
        
        <p>Saygılarımızla,<br>
        <strong>{{ config('app.name') }}</strong></p>
    </div>
    
    <div class="footer">
        <p>Bu e-posta otomatik olarak gönderilmiştir. Lütfen bu e-postaya yanıt vermeyiniz.</p>
        <p>© {{ date('Y') }} {{ config('app.name') }}. Tüm hakları saklıdır.</p>
    </div>
</body>
</html>
