<?php

namespace App\Enums;

enum OrderStatus: string
{
    case BEKLIYOR = 'bekliyor';
    case HAZIRLANIYOR = 'hazırlanıyor';
    case KARGOLANDI = 'kargolandı';
    case TESLIM_EDILDI = 'teslim edildi';
    case IPTAL_EDILDI = 'iptal edildi';
    case IADE_EDILDI = 'iade edildi';
    case KISMI_IADE = 'kısmi iade';

    /**
     * Get all enum values
     */
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    /**
     * Get Turkish labels for statuses
     */
    public function label(): string
    {
        return match($this) {
            self::BEKLIYOR => 'Bekliyor',
            self::HAZIRLANIYOR => 'Hazırlanıyor',
            self::KARGOLANDI => 'Kargolandı',
            self::TESLIM_EDILDI => 'Teslim Edildi',
            self::IPTAL_EDILDI => 'İptal Edildi',
            self::IADE_EDILDI => 'İade Edildi',
            self::KISMI_IADE => 'Kısmi İade',
        };
    }

    /**
     * Get status color for UI
     */
    public function color(): string
    {
        return match($this) {
            self::BEKLIYOR => 'yellow',
            self::HAZIRLANIYOR => 'blue',
            self::KARGOLANDI => 'purple',
            self::TESLIM_EDILDI => 'green',
            self::IPTAL_EDILDI => 'red',
            self::IADE_EDILDI => 'orange',
            self::KISMI_IADE => 'orange',
        };
    }

    /**
     * Check if status is completed
     */
    public function isCompleted(): bool
    {
        return $this === self::TESLIM_EDILDI;
    }

    /**
     * Check if status is cancelled
     */
    public function isCancelled(): bool
    {
        return in_array($this, [self::IPTAL_EDILDI, self::IADE_EDILDI]);
    }

    /**
     * Check if status is in progress
     */
    public function isInProgress(): bool
    {
        return in_array($this, [self::BEKLIYOR, self::HAZIRLANIYOR, self::KARGOLANDI]);
    }
}
