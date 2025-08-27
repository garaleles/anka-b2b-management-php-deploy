<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Services\ProductService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ExcelImportService
{
    public function __construct(
        private ProductService $productService
    ) {}

    /**
     * Import products from Excel file
     */
    public function importProductsFromExcel(UploadedFile $file, string $userId): array
    {
        $result = [
            'success' => false,
            'totalRows' => 0,
            'successCount' => 0,
            'errorCount' => 0,
            'errors' => [],
            'createdProducts' => []
        ];

        try {
            // Load Excel file
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getWorksheet(0); // First worksheet
            
            if (!$worksheet) {
                throw new Exception('Excel dosyasında çalışma sayfası bulunamadı.');
            }

            // Load reference data
            $categories = Category::where('is_active', true)->get()->keyBy('id');
            $brands = Brand::where('is_active', true)->get()->keyBy('id');
            $units = Unit::where('is_active', true)->get()->keyBy('id');

            // Get existing product codes and barcodes
            $existingProducts = Product::select(['product_code', 'barcode'])->get();
            $existingProductCodes = $existingProducts->pluck('product_code')->filter()->toArray();
            $existingBarcodes = $existingProducts->pluck('barcode')->filter()->toArray();

            // Process Excel rows
            $excelData = [];
            $highestRow = $worksheet->getHighestRow();
            
            for ($row = 2; $row <= $highestRow; $row++) {
                if ($this->isEmptyRow($worksheet, $row)) {
                    continue;
                }

                $result['totalRows']++;

                try {
                    $productData = $this->parseExcelRow($worksheet, $row);
                    
                    // Validate product data
                    $validationErrors = $this->validateProductData(
                        $productData,
                        $categories,
                        $brands,
                        $units,
                        $existingProductCodes,
                        $existingBarcodes,
                        $excelData
                    );

                    if (!empty($validationErrors)) {
                        $result['errors'] = array_merge($result['errors'], $validationErrors);
                        $result['errorCount']++;
                    } else {
                        $excelData[] = $productData;
                        // Add to existing codes to prevent duplicates within the same file
                        $existingProductCodes[] = $productData['productCode'];
                        if ($productData['barcode']) {
                            $existingBarcodes[] = $productData['barcode'];
                        }
                    }
                } catch (Exception $e) {
                    $result['errors'][] = [
                        'row' => $row,
                        'message' => 'Satır işlenirken hata: ' . $e->getMessage()
                    ];
                    $result['errorCount']++;
                }
            }

            // If there are validation errors, stop processing
            if (!empty($result['errors'])) {
                return $result;
            }

            // Save valid data to database
            foreach ($excelData as $data) {
                try {
                    $createData = $this->convertToCreateData($data, $userId);
                    $createdProduct = $this->productService->create($createData);

                    // Process product images if URLs are provided
                    $this->processProductImages($createdProduct->id, $data);

                    $result['createdProducts'][] = $createdProduct;
                    $result['successCount']++;
                } catch (Exception $e) {
                    $result['errors'][] = [
                        'row' => $data['row'],
                        'message' => 'Ürün kaydedilirken hata: ' . $e->getMessage(),
                        'data' => $data
                    ];
                    $result['errorCount']++;
                }
            }

            $result['success'] = $result['errorCount'] === 0;
            return $result;

        } catch (Exception $e) {
            throw new Exception('Excel dosyası işlenirken hata: ' . $e->getMessage());
        }
    }

    /**
     * Import price updates from Excel file
     */
    public function importPriceUpdatesFromExcel(UploadedFile $file, string $userId): array
    {
        $result = [
            'success' => false,
            'totalRows' => 0,
            'updatedCount' => 0,
            'skippedCount' => 0,
            'errorCount' => 0,
            'errors' => [],
            'updatedProducts' => []
        ];

        try {
            // Load Excel file
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getWorksheet(0); // First worksheet
            
            if (!$worksheet) {
                throw new Exception('Excel dosyasında çalışma sayfası bulunamadı.');
            }

            // Process Excel rows
            $highestRow = $worksheet->getHighestRow();
            
            for ($row = 2; $row <= $highestRow; $row++) {
                if ($this->isEmptyRow($worksheet, $row)) {
                    continue;
                }

                $result['totalRows']++;

                try {
                    $data = $this->parsePriceUpdateRow($worksheet, $row);
                    
                    // Process price update
                    $updateResult = $this->processPriceUpdate($data, $userId);

                    if ($updateResult['updated']) {
                        $result['updatedCount']++;
                        $result['updatedProducts'][] = [
                            'id' => $data['id'],
                            'productCode' => $data['productCode'],
                            'oldPrice' => $updateResult['oldPrice'],
                            'newPrice' => $updateResult['newPrice']
                        ];
                    } else {
                        $result['skippedCount']++;
                    }
                } catch (Exception $e) {
                    $result['errorCount']++;
                    $result['errors'][] = [
                        'row' => $row,
                        'field' => 'newPrice',
                        'message' => $e->getMessage()
                    ];
                }
            }

            $result['success'] = $result['errorCount'] === 0 || $result['updatedCount'] > 0;
            return $result;

        } catch (Exception $e) {
            throw new Exception('Fiyat güncelleme dosyası işlenirken hata: ' . $e->getMessage());
        }
    }

    /**
     * Check if Excel row is empty
     */
    private function isEmptyRow(Worksheet $worksheet, int $row): bool
    {
        // Check first 10 cells
        for ($col = 1; $col <= 10; $col++) {
            $value = $worksheet->getCell([$col, $row])->getValue();
            if ($value !== null && $value !== '' && trim((string)$value) !== '') {
                return false;
            }
        }
        return true;
    }

    /**
     * Parse Excel row for product data
     */
    private function parseExcelRow(Worksheet $worksheet, int $row): array
    {
        $getValue = function($col) use ($worksheet, $row) {
            return $worksheet->getCell([$col, $row])->getValue();
        };

        $getStringValue = function($col) use ($getValue) {
            $value = $getValue($col);
            if ($value === null || $value === '') return '';
            
            // Handle hyperlink objects
            if (is_object($value) && method_exists($value, 'getHyperlink')) {
                return trim((string)$value->getHyperlink());
            }
            
            return trim((string)$value);
        };

        $getNumberValue = function($col) use ($getValue) {
            $value = $getValue($col);
            if ($value === null || $value === '') return null;
            $num = (float)$value;
            return is_nan($num) ? null : $num;
        };

        $getBooleanValue = function($col) use ($getStringValue) {
            $value = strtolower($getStringValue($col));
            return in_array($value, ['true', '1', 'evet', 'yes']);
        };

        return [
            'row' => $row,
            'productCode' => $getStringValue(1),
            'barcode' => $getStringValue(2) ?: null,
            'name' => $getStringValue(3),
            'categoryId' => $getStringValue(4),
            'brandId' => $getStringValue(5) ?: null,
            'unitId' => $getStringValue(6),
            'price' => $getNumberValue(7) ?? 0,
            'taxRate' => $getNumberValue(8) ?? 20,
            'stock' => (int)($getNumberValue(9) ?? 0),
            'itemsPerPackage' => (int)($getNumberValue(10) ?? 1),
            'volume' => $getNumberValue(11),
            'packaging' => $getStringValue(12) ?: null,
            'lowStockThreshold' => (int)($getNumberValue(13) ?? 10),
            'features' => $getStringValue(14) ?: null,
            'description' => $getStringValue(15) ?: null,
            'tags' => $getStringValue(16) ?: null,
            'isActive' => $getBooleanValue(17),
            'isFeatured' => $getBooleanValue(18),
            'colorName' => $getStringValue(19) ?: null,
            'colorCode' => $getStringValue(20) ?: null,
            'imageUrl1' => $getStringValue(21) ?: null,
            'imageUrl2' => $getStringValue(22) ?: null,
            'imageUrl3' => $getStringValue(23) ?: null,
            'imageUrl4' => $getStringValue(24) ?: null,
            'imageUrl5' => $getStringValue(25) ?: null,
        ];
    }

    /**
     * Parse Excel row for price update data
     */
    private function parsePriceUpdateRow(Worksheet $worksheet, int $row): array
    {
        $getValue = function($col) use ($worksheet, $row) {
            return $worksheet->getCell([$col, $row])->getValue();
        };

        $getStringValue = function($col) use ($getValue) {
            $value = $getValue($col);
            return $value ? trim((string)$value) : '';
        };

        $getNumberValue = function($col) use ($getValue) {
            $value = $getValue($col);
            if ($value === null || $value === '') return null;
            return (float)$value;
        };

        return [
            'row' => $row,
            'id' => $getStringValue(1),
            'productCode' => $getStringValue(2),
            'name' => $getStringValue(3),
            'brandName' => $getStringValue(4),
            'currentPrice' => $getNumberValue(5) ?? 0,
            'newPrice' => $getNumberValue(6)
        ];
    }

    /**
     * Validate product data
     */
    private function validateProductData(
        array $data,
        $categories,
        $brands,
        $units,
        array $existingProductCodes,
        array $existingBarcodes,
        array $currentData
    ): array {
        $errors = [];

        // Required fields validation
        if (empty($data['productCode'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'productCode',
                'message' => 'Ürün kodu zorunludur'
            ];
        } else {
            // Check uniqueness
            if (in_array($data['productCode'], $existingProductCodes)) {
                $errors[] = [
                    'row' => $data['row'],
                    'field' => 'productCode',
                    'message' => "Ürün kodu '{$data['productCode']}' zaten mevcut"
                ];
            }

            // Check length
            if (strlen($data['productCode']) > 100) {
                $errors[] = [
                    'row' => $data['row'],
                    'field' => 'productCode',
                    'message' => 'Ürün kodu en fazla 100 karakter olabilir'
                ];
            }
        }

        if (empty($data['name'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'name',
                'message' => 'Ürün adı zorunludur'
            ];
        } elseif (strlen($data['name']) > 200) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'name',
                'message' => 'Ürün adı en fazla 200 karakter olabilir'
            ];
        }

        if (empty($data['categoryId'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'categoryId',
                'message' => 'Kategori ID zorunludur'
            ];
        } elseif (!$categories->has($data['categoryId'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'categoryId',
                'message' => "Geçersiz kategori ID: {$data['categoryId']}"
            ];
        }

        if (empty($data['unitId'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'unitId',
                'message' => 'Birim ID zorunludur'
            ];
        } elseif (!$units->has($data['unitId'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'unitId',
                'message' => "Geçersiz birim ID: {$data['unitId']}"
            ];
        }

        // Brand ID validation (optional but must be valid if provided)
        if ($data['brandId'] && !$brands->has($data['brandId'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'brandId',
                'message' => "Geçersiz marka ID: {$data['brandId']}"
            ];
        }

        // Barcode validation
        if ($data['barcode']) {
            if (!preg_match('/^\d+$/', $data['barcode'])) {
                $errors[] = [
                    'row' => $data['row'],
                    'field' => 'barcode',
                    'message' => 'Barkod sadece rakamlardan oluşmalıdır'
                ];
            } elseif (in_array($data['barcode'], $existingBarcodes)) {
                $errors[] = [
                    'row' => $data['row'],
                    'field' => 'barcode',
                    'message' => "Barkod '{$data['barcode']}' zaten mevcut"
                ];
            }
        }

        // Numeric field validations
        if ($data['price'] < 0) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'price',
                'message' => 'Fiyat negatif olamaz'
            ];
        }

        if ($data['taxRate'] < 0 || $data['taxRate'] > 100) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'taxRate',
                'message' => 'KDV oranı 0-100 arasında olmalıdır'
            ];
        }

        if ($data['stock'] < 0) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'stock',
                'message' => 'Stok adedi negatif olamaz'
            ];
        }

        if ($data['itemsPerPackage'] < 1) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'itemsPerPackage',
                'message' => 'Ambalaj içi adet en az 1 olmalıdır'
            ];
        }

        // Color code validation
        if ($data['colorCode'] && !preg_match('/^#[0-9A-Fa-f]{6}$/', $data['colorCode'])) {
            $errors[] = [
                'row' => $data['row'],
                'field' => 'colorCode',
                'message' => 'Renk kodu geçerli hex formatında olmalıdır (örnek: #FF0000)'
            ];
        }

        // Image URL validations
        $imageUrls = [
            $data['imageUrl1'], $data['imageUrl2'], $data['imageUrl3'], 
            $data['imageUrl4'], $data['imageUrl5']
        ];
        
        foreach ($imageUrls as $index => $url) {
            if ($url && !$this->isValidImageUrl($url)) {
                $errors[] = [
                    'row' => $data['row'],
                    'field' => "imageUrl" . ($index + 1),
                    'message' => "Geçersiz resim URL'si: {$url}"
                ];
            }
        }

        return $errors;
    }

    /**
     * Convert Excel data to create data format
     */
    private function convertToCreateData(array $data, string $userId): array
    {
        $createData = [
            'product_code' => $data['productCode'],
            'name' => $data['name'],
            'category_id' => $data['categoryId'],
            'unit_id' => $data['unitId'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'items_per_package' => $data['itemsPerPackage'],
            'tax_rate' => $data['taxRate'],
            'low_stock_threshold' => $data['lowStockThreshold'],
            'is_active' => $data['isActive'] ?? true,
            'is_featured' => $data['isFeatured'] ?? false,
            'created_by_id' => $userId
        ];

        // Optional fields
        if ($data['barcode']) $createData['barcode'] = $data['barcode'];
        if ($data['brandId']) $createData['brand_id'] = $data['brandId'];
        if ($data['volume'] !== null) $createData['volume'] = $data['volume'];
        if ($data['packaging']) $createData['packaging'] = $data['packaging'];
        if ($data['description']) $createData['description'] = $data['description'];
        if ($data['features']) $createData['features'] = $data['features'];

        // Tags
        if ($data['tags']) {
            $createData['tags'] = array_map('trim', explode(',', $data['tags']));
            $createData['tags'] = array_filter($createData['tags']);
        }

        // Color
        if ($data['colorName'] || $data['colorCode']) {
            $createData['color'] = [
                'name' => $data['colorName'],
                'code' => $data['colorCode'] ?? '#000000'
            ];
        }

        return $createData;
    }

    /**
     * Process price update
     */
    private function processPriceUpdate(array $data, string $userId): array
    {
        // Skip if no new price
        if ($data['newPrice'] === null || $data['newPrice'] === '') {
            return ['updated' => false];
        }

        // Validate new price
        if ($data['newPrice'] <= 0) {
            throw new Exception('Yeni fiyat 0\'dan büyük olmalıdır');
        }

        // Find product
        $product = Product::with('brand')->find($data['id']);
        
        if (!$product) {
            throw new Exception("Ürün bulunamadı: {$data['productCode']}");
        }

        // Verify product code matches
        if ($product->product_code !== $data['productCode']) {
            throw new Exception("Ürün kodu eşleşmiyor. Beklenen: {$product->product_code}, Gelen: {$data['productCode']}");
        }

        $oldPrice = $product->price;

        // Skip if price is the same
        if ($oldPrice == $data['newPrice']) {
            return ['updated' => false];
        }

        // Update price
        $product->update([
            'price' => $data['newPrice'],
            'updated_by_id' => $userId
        ]);

        return [
            'updated' => true,
            'oldPrice' => $oldPrice,
            'newPrice' => $data['newPrice']
        ];
    }

    /**
     * Validate image URL
     */
    private function isValidImageUrl(string $url): bool
    {
        try {
            // Skip empty or null URLs
            if (!$url || trim($url) === '' || strtolower(trim($url)) === 'null') {
                return false;
            }

            $parsedUrl = parse_url(trim($url));

            // Check protocol
            if (!isset($parsedUrl['scheme']) || !in_array($parsedUrl['scheme'], ['http', 'https'])) {
                return false;
            }

            // Check for image extensions or known image hosts
            $imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp', '.svg'];
            $pathname = strtolower($parsedUrl['path'] ?? '');

            $hasImageExtension = false;
            foreach ($imageExtensions as $ext) {
                if (strpos($pathname, $ext) !== false) {
                    $hasImageExtension = true;
                    break;
                }
            }

            $imageHosts = ['imgur.com', 'cloudinary.com', 'amazonaws.com', 'googleusercontent.com'];
            $isImageHost = false;
            foreach ($imageHosts as $host) {
                if (strpos($parsedUrl['host'] ?? '', $host) !== false) {
                    $isImageHost = true;
                    break;
                }
            }

            return $hasImageExtension || $isImageHost;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Process product images from URLs
     */
    private function processProductImages(string $productId, array $data): void
    {
        // Filter valid image URLs
        $imageUrls = array_filter([
            $data['imageUrl1'], $data['imageUrl2'], $data['imageUrl3'], 
            $data['imageUrl4'], $data['imageUrl5']
        ], function($url) {
            return $url && trim($url) !== '' && strtolower(trim($url)) !== 'null';
        });

        if (empty($imageUrls)) {
            Log::info("No image URLs found for product {$productId}, skipping image processing.");
            return;
        }

        Log::info("Processing {count} image URLs for product {$productId}", ['count' => count($imageUrls)]);

        foreach ($imageUrls as $index => $url) {
            try {
                // Download image from URL
                $imageData = $this->downloadImageFromUrl(trim($url));
                
                if ($imageData) {
                    // Create product image record
                    ProductImage::create([
                        'product_id' => $productId,
                        'url' => trim($url),
                        'order' => $index,
                        'is_main' => $index === 0, // First image is main
                        'public_id' => null // Will be set if uploaded to cloud storage
                    ]);

                    Log::info("Image processed successfully: {$url}");
                }
            } catch (Exception $e) {
                Log::warning("Image processing warning ({$url}): {$e->getMessage()}");
                // Image processing errors don't prevent product creation
            }
        }
    }

    /**
     * Download image from URL
     */
    private function downloadImageFromUrl(string $url): ?array
    {
        try {
            $response = Http::timeout(30)
                          ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                          ->get($url);

            if (!$response->successful()) {
                throw new Exception("HTTP error: {$response->status()}");
            }

            $contentType = $response->header('Content-Type');
            if (!$contentType || !str_starts_with($contentType, 'image/')) {
                throw new Exception('URL is not a valid image file');
            }

            $contentLength = $response->header('Content-Length');
            if ($contentLength && $contentLength > 5 * 1024 * 1024) { // 5MB limit
                throw new Exception('Image file is too large (max 5MB)');
            }

            return [
                'data' => $response->body(),
                'content_type' => $contentType,
                'size' => strlen($response->body())
            ];

        } catch (Exception $e) {
            throw new Exception("Image download failed: {$e->getMessage()}");
        }
    }
}
