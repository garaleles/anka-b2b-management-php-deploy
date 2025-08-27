<?php

namespace App\Enums;

enum ReportPeriod: string
{
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
    case MONTHLY = 'monthly';
    case YEARLY = 'yearly';
    case CUSTOM = 'custom';

    /**
     * Get all period values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get period label for UI
     */
    public function label(): string
    {
        return match ($this) {
            self::DAILY => 'Günlük',
            self::WEEKLY => 'Haftalık',
            self::MONTHLY => 'Aylık',
            self::YEARLY => 'Yıllık',
            self::CUSTOM => 'Özel Tarih',
        };
    }

    /**
     * Get date range for period
     */
    public function getDateRange(): array
    {
        $now = now();
        
        return match ($this) {
            self::DAILY => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay()
            ],
            self::WEEKLY => [
                'start' => $now->copy()->subDays(7)->startOfDay(),
                'end' => $now->copy()->endOfDay()
            ],
            self::MONTHLY => [
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfMonth()
            ],
            self::YEARLY => [
                'start' => $now->copy()->startOfYear(),
                'end' => $now->copy()->endOfYear()
            ],
            self::CUSTOM => [
                'start' => null,
                'end' => null
            ]
        };
    }
}
