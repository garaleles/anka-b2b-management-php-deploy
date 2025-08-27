<?php

namespace App\Http\Controllers;

use App\Services\ExcelTemplateService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelTemplateController extends Controller
{
    public function __construct(
        private ExcelTemplateService $excelTemplateService,
        private ProductService $productService
    ) {}

    /**
     * Download product template Excel file
     */
    public function downloadProductTemplate()
    {
        try {
            $tempFile = $this->excelTemplateService->generateProductTemplate();
            
            $fileName = 'urun_sablonu_' . date('Y-m-d_H-i-s') . '.xlsx';
            
            return response()->download($tempFile, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Şablon oluşturulurken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download price update template Excel file
     */
    public function downloadPriceUpdateTemplate(Request $request)
    {
        try {
            // Get filters from request
            $filters = $request->only([
                'category_id', 'brand_id', 'unit_id', 'is_active', 
                'is_featured', 'in_stock', 'low_stock', 'price_min', 
                'price_max', 'search', 'tags'
            ]);
            
            // Get sorting options
            $sortOptions = [
                'sort_by' => $request->get('sort_by', 'name'),
                'sort_order' => $request->get('sort_order', 'asc')
            ];
            
            // Get pagination
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 1000);
            
            $tempFile = $this->excelTemplateService->generatePriceUpdateTemplate(
                $filters, 
                $sortOptions, 
                $page, 
                $limit
            );
            
            $fileName = 'fiyat_guncelleme_sablonu_' . date('Y-m-d_H-i-s') . '.xlsx';
            
            return response()->download($tempFile, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fiyat güncelleme şablonu oluşturulurken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload and process product Excel file
     */
    public function uploadProductFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240' // 10MB max
        ], [
            'file.required' => 'Excel dosyası gereklidir.',
            'file.mimes' => 'Sadece Excel dosyaları (.xlsx, .xls) kabul edilir.',
            'file.max' => 'Dosya boyutu maksimum 10MB olabilir.'
        ]);

        try {
            $file = $request->file('file');
            $results = $this->processProductFile($file);
            
            return response()->json([
                'success' => true,
                'message' => 'Dosya başarıyla işlendi.',
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dosya işlenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload and process price update Excel file
     */
    public function uploadPriceUpdateFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240' // 10MB max
        ], [
            'file.required' => 'Excel dosyası gereklidir.',
            'file.mimes' => 'Sadece Excel dosyaları (.xlsx, .xls) kabul edilir.',
            'file.max' => 'Dosya boyutu maksimum 10MB olabilir.'
        ]);

        try {
            $file = $request->file('file');
            $results = $this->processPriceUpdateFile($file);
            
            return response()->json([
                'success' => true,
                'message' => 'Fiyat güncelleme dosyası başarıyla işlendi.',
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fiyat güncelleme dosyası işlenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process product Excel file
     */
    private function processProductFile($file): array
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        
        $results = [
            'success' => [],
            'errors' => [],
            'total_rows' => 0,
            'processed_rows' => 0
        ];
        
        $highestRow = $worksheet->getHighestRow();
        $results['total_rows'] = $highestRow - 1; // Exclude header row
        
        // Process each row (skip header)
        for ($row = 2; $row <= $highestRow; $row++) {
            try {
                $rowData = $this->extractProductRowData($worksheet, $row);
                
                // Skip empty rows
                if (empty($rowData['product_code']) && empty($rowData['name'])) {
                    continue;
                }
                
                // Validate required fields
                $validation = $this->validateProductData($rowData, $row);
                if (!$validation['valid']) {
                    $results['errors'][] = [
                        'row' => $row,
                        'errors' => $validation['errors']
                    ];
                    continue;
                }
                
                // Create product
                $product = $this->productService->create($rowData);
                
                $results['success'][] = [
                    'row' => $row,
                    'product_id' => $product->id,
                    'product_code' => $product->product_code,
                    'name' => $product->name
                ];
                
                $results['processed_rows']++;
                
            } catch (\Exception $e) {
                $results['errors'][] = [
                    'row' => $row,
                    'errors' => ['Genel hata: ' . $e->getMessage()]
                ];
            }
        }
        
        return $results;
    }

    /**
     * Process price update Excel file
     */
    private function processPriceUpdateFile($file): array
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        
        $priceUpdates = [];
        $highestRow = $worksheet->getHighestRow();
        
        // Extract price updates (skip header)
        for ($row = 2; $row <= $highestRow; $row++) {
            $productId = $worksheet->getCell('A' . $row)->getValue();
            $newPrice = $worksheet->getCell('F' . $row)->getValue();
            
            // Skip if no product ID or new price is empty
            if (empty($productId) || empty($newPrice)) {
                continue;
            }
            
            $priceUpdates[] = [
                'id' => $productId,
                'price' => (float) $newPrice
            ];
        }
        
        // Process bulk price updates
        $results = $this->productService->bulkUpdatePrices($priceUpdates);
        
        return [
            'total_updates' => count($priceUpdates),
            'successful_updates' => count($results['success']),
            'failed_updates' => count($results['errors']),
            'success' => $results['success'],
            'errors' => $results['errors']
        ];
    }

    /**
     * Extract product data from Excel row
     */
    private function extractProductRowData($worksheet, int $row): array
    {
        $data = [
            'product_code' => $worksheet->getCell('A' . $row)->getValue(),
            'barcode' => $worksheet->getCell('B' . $row)->getValue(),
            'name' => $worksheet->getCell('C' . $row)->getValue(),
            'category_id' => $worksheet->getCell('D' . $row)->getValue(),
            'subcategory_id' => $worksheet->getCell('E' . $row)->getValue(),
            'sub_subcategory_id' => $worksheet->getCell('F' . $row)->getValue(),
            'brand_id' => $worksheet->getCell('G' . $row)->getValue(),
            'unit_id' => $worksheet->getCell('H' . $row)->getValue(),
            'price' => (float) $worksheet->getCell('I' . $row)->getValue(),
            'discount_01' => (float) ($worksheet->getCell('J' . $row)->getValue() ?? 0),
            'discount_02' => (float) ($worksheet->getCell('K' . $row)->getValue() ?? 0),
            'tax_rate' => (float) ($worksheet->getCell('L' . $row)->getValue() ?? 20),
            'stock' => (int) $worksheet->getCell('M' . $row)->getValue(),
            'items_per_package' => (int) $worksheet->getCell('N' . $row)->getValue(),
            'volume' => (float) ($worksheet->getCell('O' . $row)->getValue() ?? 0),
            'packaging' => $worksheet->getCell('P' . $row)->getValue(),
            'low_stock_threshold' => (int) ($worksheet->getCell('Q' . $row)->getValue() ?? 10),
            'features' => $worksheet->getCell('R' . $row)->getValue(),
            'description' => $worksheet->getCell('S' . $row)->getValue(),
            'tags' => $this->parseTagsFromString($worksheet->getCell('T' . $row)->getValue()),
            'is_active' => $this->parseNumericBoolean($worksheet->getCell('U' . $row)->getValue(), true),
            'is_featured' => $this->parseNumericBoolean($worksheet->getCell('V' . $row)->getValue(), false),
        ];
        
        // Handle color data
        $colorName = $worksheet->getCell('W' . $row)->getValue();
        $colorCode = $worksheet->getCell('X' . $row)->getValue();
        
        if ($colorName || $colorCode) {
            $data['color'] = [
                'name' => $colorName,
                'code' => $colorCode
            ];
        }
        
        return array_filter($data, function($value) {
            return $value !== null && $value !== '';
        });
    }

    /**
     * Validate product data
     */
    private function validateProductData(array $data, int $row): array
    {
        $errors = [];
        
        // Required fields
        if (empty($data['product_code'])) {
            $errors[] = 'Ürün kodu gereklidir.';
        }
        
        if (empty($data['name'])) {
            $errors[] = 'Ürün adı gereklidir.';
        }
        
        if (empty($data['category_id'])) {
            $errors[] = 'Kategori ID gereklidir.';
        }
        
        if (empty($data['unit_id'])) {
            $errors[] = 'Birim ID gereklidir.';
        }
        
        if (!isset($data['price']) || $data['price'] <= 0) {
            $errors[] = 'Geçerli bir fiyat gereklidir.';
        }
        
        if (!isset($data['stock']) || $data['stock'] < 0) {
            $errors[] = 'Geçerli bir stok adedi gereklidir.';
        }
        
        if (!isset($data['items_per_package']) || $data['items_per_package'] <= 0) {
            $errors[] = 'Geçerli bir ambalaj içi adet gereklidir.';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Update prices from Excel file
     */
    public function updatePrices(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:10240' // 10MB max
        ]);

        try {
            $file = $request->file('file');
            $results = $this->processPriceUpdateFile($file);
            
            return response()->json([
                'success' => true,
                'message' => 'Fiyat güncelleme işlemi tamamlandı.',
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fiyat güncelleme hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Parse tags from comma-separated string
     */
    private function parseTagsFromString(?string $tagsString): ?array
    {
        if (empty($tagsString)) {
            return null;
        }
        
        $tags = array_map('trim', explode(',', $tagsString));
        return array_filter($tags, function($tag) {
            return !empty($tag);
        });
    }

    /**
     * Parse boolean from string
     */
    private function parseBooleanFromString(?string $value, bool $default = false): bool
    {
        if (empty($value)) {
            return $default;
        }
        
        $value = strtolower(trim($value));
        
        return in_array($value, ['true', '1', 'yes', 'evet', 'doğru']);
    }

    /**
     * Parse numeric boolean (1/0) from string
     */
    private function parseNumericBoolean($value, bool $default = false): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }
        
        if (is_numeric($value)) {
            return (bool) (int) $value;
        }
        
        $value = strtolower(trim($value));
        return in_array($value, ['true', '1', 'yes', 'evet', 'doğru']);
    }
}
