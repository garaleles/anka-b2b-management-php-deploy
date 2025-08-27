<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class EncryptionService
{
    public function encrypt(string $value): string
    {
        return Crypt::encryptString($value);
    }

    public function decrypt(string $encryptedValue): string
    {
        return Crypt::decryptString($encryptedValue);
    }

    public function safeDecrypt(string $encryptedValue): ?string
    {
        try {
            $firstDecrypt = Crypt::decryptString($encryptedValue);
            
            // Eğer ilk decrypt sonucu da encrypted ise (double encryption), tekrar decrypt et
            if ($this->isEncrypted($firstDecrypt)) {
                return Crypt::decryptString($firstDecrypt);
            }
            
            return $firstDecrypt;
        } catch (DecryptException $e) {
            // Şifre çözülemezse null döndür ve log'la
            \Log::error("Decryption failed: {$e->getMessage()}", ['encrypted_value' => substr($encryptedValue, 0, 50)]);
            return null;
        }
    }

    public function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);
            return true;
        } catch (DecryptException $e) {
            return false;
        }
    }
}