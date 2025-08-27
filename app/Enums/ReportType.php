<?php

namespace App\Enums;

enum ReportType: string
{
    case SALES = 'sales';
    case PRODUCTS = 'products';
    case CUSTOMERS = 'customers';
    case ORDERS = 'orders';
    case REVENUE = 'revenue';

    /**
     * Get all type values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get type label for UI
     */
    public function label(): string
    {
        return match ($this) {
            self::SALES => 'Satış Raporu',
            self::PRODUCTS => 'Ürün Raporu',
            self::CUSTOMERS => 'Müşteri Raporu',
            self::ORDERS => 'Sipariş Raporu',
            self::REVENUE => 'Gelir Raporu',
        };
    }

    /**
     * Get type icon for UI
     */
    public function icon(): string
    {
        return match ($this) {
            self::SALES => 'fas fa-chart-line',
            self::PRODUCTS => 'fas fa-box',
            self::CUSTOMERS => 'fas fa-users',
            self::ORDERS => 'fas fa-shopping-cart',
            self::REVENUE => 'fas fa-dollar-sign',
        };
    }

    /**
     * Get type color for UI
     */
    public function color(): string
    {
        return match ($this) {
            self::SALES => 'text-green-600',
            self::PRODUCTS => 'text-blue-600',
            self::CUSTOMERS => 'text-purple-600',
            self::ORDERS => 'text-orange-600',
            self::REVENUE => 'text-indigo-600',
        };
    }
}
