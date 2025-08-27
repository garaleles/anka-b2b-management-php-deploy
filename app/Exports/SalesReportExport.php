<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $data;
    protected $period;

    public function __construct(array $data, string $period)
    {
        $this->data = $data;
        $this->period = $period;
    }

    public function array(): array
    {
        $rows = [];
        
        foreach ($this->data as $sale) {
            $rows[] = [
                $sale['date'] ?? '',
                $sale['order_count'] ?? 0,
                number_format($sale['total_revenue'] ?? 0, 2, ',', '.') . ' ₺',
                number_format($sale['average_order_value'] ?? 0, 2, ',', '.') . ' ₺',
                $sale['customer_count'] ?? 0,
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Tarih',
            'Sipariş Sayısı',
            'Toplam Gelir',
            'Ortalama Sipariş Değeri',
            'Müşteri Sayısı',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFE3F2FD',
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Satış Raporu - ' . ucfirst($this->period);
    }
}
