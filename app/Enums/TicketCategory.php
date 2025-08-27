<?php

namespace App\Enums;

enum TicketCategory: string
{
    case TEKNIK = 'teknik';
    case SIPARIS = 'sipariş';
    case ODEME = 'ödeme';
    case IADE = 'iade';
    case DIGER = 'diğer';

    /**
     * Get all category values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get category label in Turkish
     */
    public function label(): string
    {
        return match ($this) {
            self::TEKNIK => 'Teknik',
            self::SIPARIS => 'Sipariş',
            self::ODEME => 'Ödeme',
            self::IADE => 'İade',
            self::DIGER => 'Diğer',
        };
    }

    /**
     * Get category icon for UI
     */
    public function icon(): string
    {
        return match ($this) {
            self::TEKNIK => 'fas fa-cog',
            self::SIPARIS => 'fas fa-shopping-cart',
            self::ODEME => 'fas fa-credit-card',
            self::IADE => 'fas fa-undo',
            self::DIGER => 'fas fa-question-circle',
        };
    }

    /**
     * Get category color for UI
     */
    public function color(): string
    {
        return match ($this) {
            self::TEKNIK => 'text-purple-600',
            self::SIPARIS => 'text-orange-600',
            self::ODEME => 'text-green-600',
            self::IADE => 'text-red-600',
            self::DIGER => 'text-gray-600',
        };
    }
}
