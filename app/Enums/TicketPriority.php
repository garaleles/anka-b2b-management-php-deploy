<?php

namespace App\Enums;

enum TicketPriority: string
{
    case DUSUK = 'düşük';
    case NORMAL = 'normal';
    case YUKSEK = 'yüksek';
    case ACIL = 'acil';

    /**
     * Get all priority values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get priority label in Turkish
     */
    public function label(): string
    {
        return match ($this) {
            self::DUSUK => 'Düşük',
            self::NORMAL => 'Normal',
            self::YUKSEK => 'Yüksek',
            self::ACIL => 'Acil',
        };
    }

    /**
     * Get priority color for UI
     */
    public function color(): string
    {
        return match ($this) {
            self::DUSUK => 'text-green-600',
            self::NORMAL => 'text-blue-600',
            self::YUKSEK => 'text-orange-600',
            self::ACIL => 'text-red-600',
        };
    }

    /**
     * Get priority order for sorting
     */
    public function order(): int
    {
        return match ($this) {
            self::DUSUK => 1,
            self::NORMAL => 2,
            self::YUKSEK => 3,
            self::ACIL => 4,
        };
    }
}
