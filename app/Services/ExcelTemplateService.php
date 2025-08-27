<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\SubSubcategory;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Product;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Protection;
use Illuminate\Database\Eloquent\Collection;

class ExcelTemplateService
{
    public function __construct(
        private ProductService $productService
    ) {}

    /**
     * Generate product template Excel file
     */
    public function generateProductTemplate(): string
    {
        $spreadsheet = new Spreadsheet();
        
        // Remove default worksheet
        $spreadsheet->removeSheetByIndex(0);
        
        // Create worksheets
        $this->createMainTemplateSheet($spreadsheet);
        $this->createInstructionsSheet($spreadsheet);
        $this->createReferenceDataSheet($spreadsheet);
        
        // Set active sheet to main template
        $spreadsheet->setActiveSheetIndex(0);
        
        // Save to temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'product_template_') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);
        
        return $tempFile;
    }

    /**
     * Generate price update template Excel file
     */
    public function generatePriceUpdateTemplate(
        array $filters = [],
        array $sortOptions = [],
        int $page = 1,
        int $limit = 1000
    ): string {
        $spreadsheet = new Spreadsheet();
        
        // Remove default worksheet
        $spreadsheet->removeSheetByIndex(0);
        
        // Get products with filters
        $products = $this->productService->findAll($filters, $sortOptions, $page, $limit);
        
        // Create worksheets
        $this->createPriceUpdateSheet($spreadsheet, $products['data']);
        $this->createPriceUpdateInstructionsSheet($spreadsheet);
        
        // Set active sheet to price update
        $spreadsheet->setActiveSheetIndex(0);
        
        // Save to temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'price_update_template_') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);
        
        return $tempFile;
    }

    /**
     * Create main template sheet
     */
    private function createMainTemplateSheet(Spreadsheet $spreadsheet): void
    {
        $worksheet = $spreadsheet->createSheet();
        $worksheet->setTitle('Ürün Şablonu');
        
        // Define columns
        $columns = [
            'A' => ['header' => 'Ürün Kodu *', 'width' => 15],
            'B' => ['header' => 'Barkod', 'width' => 15],
            'C' => ['header' => 'Ürün Adı *', 'width' => 30],
            'D' => ['header' => 'Kategori ID *', 'width' => 15],
            'E' => ['header' => 'Alt Kategori ID', 'width' => 15],
            'F' => ['header' => 'Alt-Alt Kategori ID', 'width' => 18],
            'G' => ['header' => 'Marka ID', 'width' => 15],
            'H' => ['header' => 'Birim ID *', 'width' => 15],
            'I' => ['header' => 'Fiyat *', 'width' => 12],
            'J' => ['header' => 'İndirim 1 (%)', 'width' => 12],
            'K' => ['header' => 'İndirim 2 (%)', 'width' => 12],
            'L' => ['header' => 'KDV Oranı (%)', 'width' => 12],
            'M' => ['header' => 'Stok Adedi *', 'width' => 12],
            'N' => ['header' => 'Ambalaj İçi Adet *', 'width' => 18],
            'O' => ['header' => 'Hacim', 'width' => 12],
            'P' => ['header' => 'Ambalaj Türü', 'width' => 15],
            'Q' => ['header' => 'Düşük Stok Eşiği', 'width' => 18],
            'R' => ['header' => 'Özellikler', 'width' => 30],
            'S' => ['header' => 'Açıklama', 'width' => 40],
            'T' => ['header' => 'Etiketler (virgülle ayırın)', 'width' => 25],
            'U' => ['header' => 'Aktif (1/0)', 'width' => 15],
            'V' => ['header' => 'Öne Çıkan (1/0)', 'width' => 18],
            'W' => ['header' => 'Renk Adı', 'width' => 15],
            'X' => ['header' => 'Renk Kodu', 'width' => 12],
            'Y' => ['header' => 'Resim URL 1', 'width' => 40],
            'Z' => ['header' => 'Resim URL 2', 'width' => 40],
            'AA' => ['header' => 'Resim URL 3', 'width' => 40],
            'AB' => ['header' => 'Resim URL 4', 'width' => 40],
            'AC' => ['header' => 'Resim URL 5', 'width' => 40],
        ];
        
        // Set headers and column widths
        foreach ($columns as $col => $config) {
            $worksheet->setCellValue($col . '1', $config['header']);
            $worksheet->getColumnDimension($col)->setWidth($config['width']);
        }
        
        // Style header row
        $this->styleHeaderRow($worksheet, 1, 'A', 'AC');
        
        // Add example row
        $this->addExampleRow($worksheet);
        
        // Add data validations
        $this->addDataValidations($worksheet);
        
        // Note: Worksheet protection disabled for better user experience
        // $this->protectWorksheet($worksheet);
    }

    /**
     * Create instructions sheet
     */
    private function createInstructionsSheet(Spreadsheet $spreadsheet): void
    {
        $worksheet = $spreadsheet->createSheet();
        $worksheet->setTitle('Kullanım Kılavuzu');
        
        $worksheet->getColumnDimension('A')->setWidth(80);
        
        $row = 1;
        
        // Title
        $worksheet->setCellValue('A' . $row, 'ÜRÜN EXCEL ŞABLONU KULLANIM KILAVUZU');
        $worksheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(16);
        $worksheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $worksheet->mergeCells('A' . $row . ':D' . $row);
        
        $row += 2;
        
        // Add instruction sections
        $this->addInstructionSection($worksheet, $row, 'GENEL BİLGİLER', [
            '• Bu şablon, ürünlerinizi toplu olarak sisteme yüklemek için hazırlanmıştır.',
            '• Kırmızı başlıklı sütunlar zorunlu alanlardır ve mutlaka doldurulmalıdır.',
            '• Örnek satır (2. satır) silinebilir, sadece referans amaçlıdır.',
            '• Maksimum 1000 ürün aynı anda yüklenebilir.',
            '• Dosyayı .xlsx formatında kaydetmeyi unutmayın.'
        ]);
    }

    /**
     * Create reference data sheet
     */
    private function createReferenceDataSheet(Spreadsheet $spreadsheet): void
    {
        $worksheet = $spreadsheet->createSheet();
        $worksheet->setTitle('Referans Veriler');
        
        // Title
        $worksheet->setCellValue('A1', 'REFERANS VERİLER');
        $worksheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $worksheet->mergeCells('A1:F1');
        
        // Get reference data
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $subcategories = Subcategory::where('is_active', true)->orderBy('name')->get();
        $subsubcategories = SubSubcategory::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        
        $currentCol = 1;
        
        // Create reference tables
        $this->createReferenceTable($worksheet, $currentCol, 'KATEGORİLER', $categories);
        $currentCol += 3;
        
        $this->createReferenceTable($worksheet, $currentCol, 'ALT KATEGORİLER', $subcategories);
        $currentCol += 3;
        
        $this->createReferenceTable($worksheet, $currentCol, 'ALT-ALT KATEGORİLER', $subsubcategories);
        $currentCol += 3;
        
        $this->createReferenceTable($worksheet, $currentCol, 'MARKALAR', $brands);
        $currentCol += 3;
        
        $this->createReferenceTable($worksheet, $currentCol, 'BİRİMLER', $units);
    }

    /**
     * Create price update sheet
     */
    private function createPriceUpdateSheet(Spreadsheet $spreadsheet, Collection $products): void
    {
        $worksheet = $spreadsheet->createSheet();
        $worksheet->setTitle('Fiyat Güncelleme');
        
        // Define columns
        $columns = [
            'A' => ['header' => 'Ürün ID *', 'width' => 25],
            'B' => ['header' => 'Ürün Kodu *', 'width' => 15],
            'C' => ['header' => 'Ürün Adı', 'width' => 30],
            'D' => ['header' => 'Marka', 'width' => 20],
            'E' => ['header' => 'Mevcut Fiyat (TL)', 'width' => 18],
            'F' => ['header' => 'Yeni Fiyat (TL)', 'width' => 18],
        ];
        
        // Set headers and column widths
        foreach ($columns as $col => $config) {
            $worksheet->setCellValue($col . '1', $config['header']);
            $worksheet->getColumnDimension($col)->setWidth($config['width']);
        }
        
        // Style header row with green theme
        $this->styleHeaderRow($worksheet, 1, 'A', 'F', '28A745');
        
        // Add product data
        $row = 2;
        foreach ($products as $product) {
            $worksheet->setCellValue('A' . $row, $product->id);
            $worksheet->setCellValue('B' . $row, $product->product_code);
            $worksheet->setCellValue('C' . $row, $product->name);
            $worksheet->setCellValue('D' . $row, $product->brand?->name ?? 'Belirtilmemiş');
            $worksheet->setCellValue('E' . $row, $product->price);
            $worksheet->setCellValue('F' . $row, ''); // Empty for user input
            
            // Style row
            $this->stylePriceUpdateRow($worksheet, $row);
            
            $row++;
        }
        
        // Add data validation for new price column
        $this->addPriceValidation($worksheet, $products->count());
        
        // Freeze header row
        $worksheet->freezePane('A2');
    }

    /**
     * Create price update instructions sheet
     */
    private function createPriceUpdateInstructionsSheet(Spreadsheet $spreadsheet): void
    {
        $worksheet = $spreadsheet->createSheet();
        $worksheet->setTitle('Kullanım Kılavuzu');
        
        $worksheet->getColumnDimension('A')->setWidth(80);
        
        $row = 2;
        
        // Title
        $worksheet->setCellValue('A' . $row, 'FİYAT GÜNCELLEME ŞABLONU KULLANIM KILAVUZU');
        $worksheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(16);
        $worksheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $row += 3;
        
        // Add instruction sections
        $this->addInstructionSection($worksheet, $row, '📋 GENEL BİLGİLER', [
            '• Bu şablon, mevcut ürünlerin fiyatlarını toplu olarak güncellemek için kullanılır.',
            '• Sadece "Yeni Fiyat" sütununu doldurmanız yeterlidir.',
            '• Boş bırakılan fiyatlar değiştirilmeyecektir.',
            '• Diğer sütunlar bilgi amaçlıdır, değiştirmeyin.'
        ]);
    }

    /**
     * Style header row
     */
    private function styleHeaderRow($worksheet, int $row, string $startCol, string $endCol, string $color = '4472C4'): void
    {
        $range = $startCol . $row . ':' . $endCol . $row;
        
        $worksheet->getStyle($range)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF' . $color]
            ],
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);
        
        $worksheet->getRowDimension($row)->setRowHeight(25);
    }

    /**
     * Add example row
     */
    private function addExampleRow($worksheet): void
    {
        $exampleData = [
            'A2' => 'URN001',                          // Ürün Kodu
            'B2' => '1234567890123',                   // Barkod
            'C2' => 'Örnek Ürün Adı',                  // Ürün Adı
            'D2' => 'kategori-uuid-buraya',            // Kategori ID
            'E2' => 'alt-kategori-uuid-buraya',        // Alt Kategori ID
            'F2' => 'alt-alt-kategori-uuid-buraya',    // Alt-Alt Kategori ID
            'G2' => 'marka-uuid-buraya',               // Marka ID
            'H2' => 'birim-uuid-buraya',               // Birim ID
            'I2' => 99.99,                             // Fiyat
            'J2' => 10,                                // İndirim 1
            'K2' => 5,                                 // İndirim 2
            'L2' => 20,                                // KDV Oranı
            'M2' => 100,                               // Stok Adedi
            'N2' => 1,                                 // Ambalaj İçi Adet
            'O2' => 0.5,                               // Hacim
            'P2' => 'Kutu',                            // Ambalaj Türü
            'Q2' => 10,                                // Düşük Stok Eşiği
            'R2' => 'Özellik 1, Özellik 2',           // Özellikler
            'S2' => 'Ürün açıklaması buraya yazılacak', // Açıklama
            'T2' => 'etiket1, etiket2, etiket3',       // Etiketler
            'U2' => 1,                                 // Aktif (1/0)
            'V2' => 0,                                 // Öne Çıkan (1/0)
            'W2' => 'Kırmızı',                         // Renk Adı
            'X2' => '#FF0000',                         // Renk Kodu
            'Y2' => 'https://example.com/product1-main.jpg', // Resim URL 1
            'Z2' => 'https://example.com/product1-side.jpg', // Resim URL 2
        ];
        
        foreach ($exampleData as $cell => $value) {
            $worksheet->setCellValue($cell, $value);
        }
        
        // Style example row
        $worksheet->getStyle('A2:AC2')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFF2F2F2']
            ],
            'font' => [
                'italic' => true,
                'color' => ['argb' => 'FF666666']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);
    }

    /**
     * Add data validations
     */
    private function addDataValidations($worksheet): void
    {
        // Numeric boolean columns validation (1/0)
        $booleanColumns = ['U', 'V']; // isActive, isFeatured
        
        foreach ($booleanColumns as $col) {
            for ($row = 2; $row <= 1000; $row++) {
                $validation = $worksheet->getCell($col . $row)->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                $validation->setAllowBlank(true);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setFormula1('"1,0"');
            }
        }
        
        // Numeric columns validation
        $numericColumns = ['I', 'J', 'K', 'L', 'M', 'N', 'O', 'Q']; // price, discount_01, discount_02, taxRate, stock, itemsPerPackage, volume, lowStockThreshold
        
        foreach ($numericColumns as $col) {
            for ($row = 2; $row <= 1000; $row++) {
                $validation = $worksheet->getCell($col . $row)->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL);
                $validation->setFormula1('0');
                $validation->setAllowBlank(true);
            }
        }
    }

    /**
     * Protect worksheet
     */
    private function protectWorksheet($worksheet): void
    {
        $protection = $worksheet->getProtection();
        $protection->setPassword('');
        $protection->setSheet(true);
        $protection->setSort(false);
        $protection->setInsertRows(false);
        $protection->setFormatCells(false);
        
        // Unlock data entry cells
        for ($row = 2; $row <= 1000; $row++) {
            for ($col = 'A'; $col <= 'AC'; $col++) {
                $worksheet->getStyle($col . $row)->getProtection()->setLocked(false);
            }
        }
    }

    /**
     * Add instruction section
     */
    private function addInstructionSection($worksheet, int &$startRow, string $title, array $items): void
    {
        // Title
        $worksheet->setCellValue('A' . $startRow, $title);
        $worksheet->getStyle('A' . $startRow)->getFont()->setBold(true)->setSize(12);
        $startRow += 2;
        
        // Items
        foreach ($items as $item) {
            $worksheet->setCellValue('A' . $startRow, $item);
            $worksheet->getStyle('A' . $startRow)->getAlignment()->setWrapText(true);
            $startRow++;
        }
        
        $startRow += 2;
    }

    /**
     * Create reference table
     */
    private function createReferenceTable($worksheet, int $startCol, string $title, Collection $data): void
    {
        $colLetter = chr(64 + $startCol);
        $colLetter2 = chr(64 + $startCol + 1);
        
        // Title
        $worksheet->setCellValue($colLetter . '3', $title);
        $worksheet->getStyle($colLetter . '3')->getFont()->setBold(true)->setSize(12);
        $worksheet->getStyle($colLetter . '3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF4472C4');
        $worksheet->getStyle($colLetter . '3')->getFont()->getColor()->setARGB('FFFFFFFF');
        $worksheet->getStyle($colLetter . '3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $worksheet->mergeCells($colLetter . '3:' . $colLetter2 . '3');
        
        // Headers
        $worksheet->setCellValue($colLetter . '4', 'ID');
        $worksheet->setCellValue($colLetter2 . '4', 'ADI');
        
        $worksheet->getStyle($colLetter . '4:' . $colLetter2 . '4')->getFont()->setBold(true);
        $worksheet->getStyle($colLetter . '4:' . $colLetter2 . '4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE7E6E6');
        
        // Data
        $row = 5;
        foreach ($data as $item) {
            $worksheet->setCellValue($colLetter . $row, $item->id);
            $worksheet->setCellValue($colLetter2 . $row, $item->name);
            $row++;
        }
        
        // Column widths
        $worksheet->getColumnDimension($colLetter)->setWidth(25);
        $worksheet->getColumnDimension($colLetter2)->setWidth(20);
        
        // Borders
        $maxRow = 4 + $data->count();
        $range = $colLetter . '3:' . $colLetter2 . $maxRow;
        $worksheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    }

    /**
     * Style price update row
     */
    private function stylePriceUpdateRow($worksheet, int $row): void
    {
        // Style entire row
        $worksheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Gray background for read-only columns (ID, Product Code)
        $worksheet->getStyle('A' . $row . ':B' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8F9FA');
        
        // Light green background for new price column
        $worksheet->getStyle('F' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE8F5E8');
    }

    /**
     * Add price validation
     */
    private function addPriceValidation($worksheet, int $productCount): void
    {
        for ($row = 2; $row <= $productCount + 1; $row++) {
            $validation = $worksheet->getCell('F' . $row)->getDataValidation();
            $validation->setType(DataValidation::TYPE_DECIMAL);
            $validation->setOperator(DataValidation::OPERATOR_GREATERTHAN);
            $validation->setFormula1('0');
            $validation->setAllowBlank(true);
            $validation->setPromptTitle('Fiyat Girişi');
            $validation->setPrompt('Lütfen pozitif bir sayı giriniz. Boş bırakırsanız fiyat değişmeyecektir.');
        }
    }
}
