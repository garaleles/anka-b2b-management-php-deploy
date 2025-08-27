<?php

namespace App\Enums;

enum TicketStatus: string
{
    case ACIK = 'açık';
    case ISLEMDE = 'işlemde';
    case COZULDU = 'çözüldü';
    case KAPATILDI = 'kapatıldı';

    /**
     * Get all status values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get status label in Turkish
     */
    public function label(): string
    {
        return match ($this) {
            self::ACIK => 'Açık',
            self::ISLEMDE => 'İşlemde',
            self::COZULDU => 'Çözüldü',
            self::KAPATILDI => 'Kapatıldı',
        };
    }

    /**
     * Get status color for UI
     */
    public function color(): string
    {
        return match($this) {
            self::ACIK => 'blue',
            self::ISLEMDE => 'yellow',
            self::COZULDU => 'green',
            self::KAPATILDI => 'gray',
        };
    }

    /**
     * Check if ticket is active (can receive responses)
     */
    public function isActive(): bool
    {
        return match($this) {
            self::ACIK, self::ISLEMDE => true,
            self::COZULDU, self::KAPATILDI => false,
        };
    }
}
