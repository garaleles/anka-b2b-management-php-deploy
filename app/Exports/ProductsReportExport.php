<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsReportExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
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
        
        foreach ($this->data as $product) {
            $rows[] = [
                $product['name'] ?? '',
                $product['category'] ?? $product['categoryName'] ?? '',
                $product['brand'] ?? $product['brandName'] ?? '',
                $product['totalSold'] ?? 0,
                number_format($product['revenue'] ?? 0, 2, ',', '.') . ' ₺',
                $product['stock'] ?? 0,
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Ürün Adı',
            'Kategori',
            'Marka',
            'Satılan Miktar',
            'Toplam Gelir',
            'Stok Durumu',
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
                        'argb' => 'FFE8F5E8',
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Ürün Raporu - ' . ucfirst($this->period);
    }
}
