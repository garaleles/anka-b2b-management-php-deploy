<?php

namespace App\Enums;

enum CorporatePageType: string
{
    case PRIVACY_POLICY = 'privacy_policy';
    case TERMS_OF_SERVICE = 'terms_of_service';
    case COOKIE_POLICY = 'cookie_policy';
    case KVKK = 'kvkk';

    public function getDisplayName(): string
    {
        return match($this) {
            self::PRIVACY_POLICY => 'Gizlilik Politikası',
            self::TERMS_OF_SERVICE => 'Kullanım Şartları',
            self::COOKIE_POLICY => 'Çerez Politikası',
            self::KVKK => 'KVKK Aydınlatma Metni',
        };
    }
}
