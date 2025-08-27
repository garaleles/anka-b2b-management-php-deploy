<?php
// Gmail App Password güncelleme scripti
// Kullanım: php update_gmail_password.php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\EmailConfig;

echo "Gmail App Password'unuzu girin: ";
$handle = fopen("php://stdin", "r");
$password = trim(fgets($handle));
fclose($handle);

if (empty($password)) {
    echo "Şifre boş olamaz!\n";
    exit(1);
}

$config = EmailConfig::where('is_active', true)->first();
if (!$config) {
    echo "Aktif email config bulunamadı!\n";
    exit(1);
}

// Raw password'u kaydet (model otomatik encrypt edecek)
$config->password = $password;
$config->save();

echo "✅ Gmail App Password başarıyla güncellendi!\n";
echo "Decrypted test: " . substr($config->getDecryptedPassword(), 0, 4) . "****\n";

// Laravel mail config'ini güncelle
$config->updateLaravelMailConfig();
echo "✅ Laravel mail config güncellendi!\n";
