<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CustomersReportExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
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
        
        // Top customers section
        if (isset($this->data['topCustomers'])) {
            foreach ($this->data['topCustomers'] as $customer) {
                $rows[] = [
                    $customer['name'] ?? '',
                    $customer['email'] ?? '',
                    $customer['type'] === 'corporate' ? 'Kurumsal' : 'Bireysel',
                    $customer['companyname'] ?? '',
                    $customer['totalOrders'] ?? 0,
                    number_format($customer['totalSpent'] ?? 0, 2, ',', '.') . ' ₺',
                    number_format($customer['averageOrderValue'] ?? 0, 2, ',', '.') . ' ₺',
                    $customer['lastOrderDate'] ?? '',
                ];
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Müşteri Adı',
            'E-posta',
            'Tür',
            'Şirket Adı',
            'Toplam Sipariş',
            'Toplam Harcama',
            'Ortalama Sipariş Değeri',
            'Son Sipariş Tarihi',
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
                        'argb' => 'FFF3E5F5',
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Müşteri Raporu - ' . ucfirst($this->period);
    }
}
