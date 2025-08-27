<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RevenueReportExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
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
        
        foreach ($this->data as $revenue) {
            $revenueValue = (float) ($revenue['revenue'] ?? 0);
            $averageValue = (float) ($revenue['averageOrderValue'] ?? 0);
            
            $rows[] = [
                \Carbon\Carbon::parse($revenue['date'])->format('d.m.Y'),
                number_format($revenueValue, 2, ',', '.') . ' ₺',
                $revenue['orders'] ?? 0,
                number_format($averageValue, 2, ',', '.') . ' ₺',
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Tarih',
            'Gelir',
            'Sipariş Sayısı',
            'Ortalama Sipariş Değeri',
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
                        'argb' => 'FFFCE4EC',
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Gelir Raporu - ' . ucfirst($this->period);
    }
}
