<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateIyzipayInfoRequest;
use App\Http\Requests\UpdateIyzipayInfoRequest;
use App\Http\Requests\ThreedsInitializeRequest;
use App\Http\Requests\ThreedsCompleteRequest;
use App\Http\Requests\PaymentRequest;
use App\Http\Requests\InstallmentInfoRequest;
use App\Http\Requests\FinalizePaymentRequest;
use App\Models\IyzipayInfo;
use App\Services\IyzipayInfoService;
use App\Services\OrdersService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class IyzipayInfoController extends Controller
{
    private $iyzipayInfoService;
    private $ordersService;

    public function __construct(IyzipayInfoService $iyzipayInfoService, OrdersService $ordersService)
    {
        $this->iyzipayInfoService = $iyzipayInfoService;
        $this->ordersService = $ordersService;
    }

    /**
     * Transform config to response format (hide sensitive fields).
     */
    private function toResponseDto($config): array
    {
        $data = $config->toArray();
        unset($data['api_key'], $data['secret_key']);
        $data['masked_api_key'] = $config->masked_api_key;
        $data['masked_secret_key'] = $config->masked_secret_key;
        return $data;
    }

    // --- Configuration Endpoints (Admin access might be required) ---

    /**
     * Tüm Iyzico konfigürasyonlarını listele
     */
    public function index(): JsonResponse
    {
        try {
            $configs = $this->iyzipayInfoService->findAll();
            return response()->json($configs->map(fn($config) => $this->toResponseDto($config)));
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Aktif Iyzico konfigürasyonunu al
     */
    public function getActiveConfig(): JsonResponse
    {
        try {
            $config = $this->iyzipayInfoService->getActiveConfig();
            return response()->json($this->toResponseDto($config));
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * ID ile bir Iyzico konfigürasyonu al
     */
    public function show(string $id): JsonResponse
    {
        try {
            $config = $this->iyzipayInfoService->findOne($id);
            return response()->json($this->toResponseDto($config));
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Yeni bir Iyzico konfigürasyonu oluştur
     */
    public function store(CreateIyzipayInfoRequest $request): JsonResponse
    {
        try {
            $config = $this->iyzipayInfoService->create($request->validated());
            return response()->json($this->toResponseDto($config), 201);
        } catch (Exception $e) {
            // HTTP status code'ları için valid aralığa zorla
            $statusCode = is_int($e->getCode()) && $e->getCode() >= 100 && $e->getCode() < 600 
                ? $e->getCode() 
                : 500;
                
            return response()->json([
                'error' => $e->getMessage()
            ], $statusCode);
        }
    }

    /**
     * Bir Iyzico konfigürasyonunu güncelle
     */
    public function update(UpdateIyzipayInfoRequest $request, string $id): JsonResponse
    {
        try {
            $config = $this->iyzipayInfoService->update($id, $request->validated());
            return response()->json($this->toResponseDto($config));
        } catch (Exception $e) {
            // HTTP status code'ları için valid aralığa zorla
            $statusCode = is_int($e->getCode()) && $e->getCode() >= 100 && $e->getCode() < 600 
                ? $e->getCode() 
                : 500;
                
            return response()->json([
                'error' => $e->getMessage()
            ], $statusCode);
        }
    }

    /**
     * Bir Iyzico konfigürasyonunu aktif yap
     */
    public function setActive(string $id): JsonResponse
    {
        try {
            $config = $this->iyzipayInfoService->setActive($id);
            return response()->json($this->toResponseDto($config));
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Bir Iyzico konfigürasyonunu sil
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->iyzipayInfoService->remove($id);
            return response()->json(null, 204);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Sadece şifre/API key'i görüntüle (masked)
     */
    public function showApiKey(string $id): JsonResponse
    {
        try {
            $config = IyzipayInfo::findOrFail($id);
            return response()->json([
                'masked_api_key' => $config->masked_api_key,
                'can_decrypt' => !empty($config->api_key)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Şifre/API key'i decrypt et ve geri döndür (güvenlik amaçlı)
     */
    public function decryptApiKey(string $id): JsonResponse
    {
        try {
            $config = IyzipayInfo::findOrFail($id);
            return response()->json([
                'api_key' => $config->getDecryptedApiKey(),
                'masked_api_key' => $config->masked_api_key
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Secret key'i decrypt et ve geri döndür (güvenlik amaçlı)
     */
    public function decryptSecretKey(string $id): JsonResponse
    {
        try {
            $config = IyzipayInfo::findOrFail($id);
            return response()->json([
                'secret_key' => $config->getDecryptedSecretKey(),
                'masked_secret_key' => $config->masked_secret_key ?? '••••••••'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Düzenleme formu için decrypt edilmiş tüm değerleri al
     */
    public function getForEdit(string $id): JsonResponse
    {
        try {
            $config = IyzipayInfo::findOrFail($id);
            $data = $this->toResponseDto($config);
            
            // Düzenleme formu için decrypt edilmiş değerleri ekle
            $data['api_key'] = $config->getDecryptedApiKey();
            $data['secret_key'] = $config->getDecryptedSecretKey();
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified configuration
     */
    public function edit(string $id)
    {
        try {
            $config = IyzipayInfo::findOrFail($id);
            $data = $this->toResponseDto($config);
            
            // Düzenleme formu için decrypt edilmiş değerleri ekle
            $data['api_key'] = $config->getDecryptedApiKey();
            $data['secret_key'] = $config->getDecryptedSecretKey();
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 404);
        }
    }

    // --- Payment Endpoints ---

    /**
     * 3D Secure ile ödeme başlat
     */
    public function initializeThreedsPayment(ThreedsInitializeRequest $request): JsonResponse
    {
        try {
            $result = $this->iyzipayInfoService->initializeThreedsPayment($request->validated());
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * 3D Secure ödemesini tamamla
     */
    public function completeThreedsPayment(ThreedsCompleteRequest $request): JsonResponse
    {
        try {
            $result = $this->iyzipayInfoService->completeThreedsPayment($request->validated());
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * 3D Secure callback endpoint for Iyzico
     */
    public function handlePaymentCallback(Request $request)
    {
        // OPTIONS request'i için
        if ($request->method() === 'OPTIONS') {
            return response('', 200)
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        }

        try {
            Log::info('=== IYZICO CALLBACK FULL DEBUG ===');
            Log::info('[Callback] Timestamp: ' . now()->toISOString());
            Log::info('[Callback] Request method: ' . $request->method());
            Log::info('[Callback] Request URL: ' . $request->fullUrl());
            Log::info('[Callback] Request headers: ' . json_encode($request->headers->all()));
            Log::info('[Callback] Request body: ' . json_encode($request->all()));
            Log::info('[Callback] Request query: ' . json_encode($request->query()));
            Log::info('[Callback] Content-Type: ' . $request->header('Content-Type'));

            // Tüm gelen veriyi birleştir
            $allData = [
                'body' => $request->all(),
                'query' => $request->query(),
                'method' => $request->method(),
                'headers' => $request->headers->all()
            ];

            Log::info('[Callback] Combined data: ' . json_encode($allData));
            Log::info('=== END FULL DEBUG ===');

            // Callback verisini belirle (query veya body'den hangisi dolu ise)
            $redirectData = [];
            if (count($request->query()) > 0) {
                $redirectData = $request->query();
                Log::info('[Callback] Using query data for redirect');
            } elseif (count($request->all()) > 0) {
                $redirectData = $request->all();
                Log::info('[Callback] Using body data for redirect');
            }

            $queryParams = http_build_query($redirectData);
            $redirectUrl = route('customer.payment.callback') . "?{$queryParams}";

            Log::info('[Callback] Redirect URL: ' . $redirectUrl);

            // Redirect yap
            return redirect($redirectUrl);

        } catch (Exception $e) {
            Log::error('[Callback] Kritik hata: ' . $e->getMessage());
            Log::error('[Callback] Error stack: ' . $e->getTraceAsString());
            return response()->json([
                'statusCode' => 500,
                'message' => 'Internal server error',
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString(),
                'timestamp' => now()->toISOString()
            ], 500);
        }
    }

    /**
     * Standart (Non-3D) ödeme oluştur
     */
    public function createPayment(PaymentRequest $request): JsonResponse
    {
        try {
            $result = $this->iyzipayInfoService->createPayment($request->validated());
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Taksit bilgilerini al
     */
    public function getInstallmentInfo(InstallmentInfoRequest $request): JsonResponse
    {
        try {
            $result = $this->iyzipayInfoService->getInstallmentInfo($request->validated());
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Production ortamında Iyzico durumunu kontrol et
     */
    public function checkProductionStatus(): JsonResponse
    {
        try {
            Log::info('=== PRODUCTION DEBUG ===');
            Log::info('APP_ENV: ' . config('app.env'));
            Log::info('APP_KEY exists: ' . (config('app.key') ? 'YES' : 'NO'));
            Log::info('FRONTEND_URL: ' . config('app.frontend_url'));

            // Aktif config kontrol et
            $activeConfig = $this->iyzipayInfoService->getActiveConfig();
            Log::info('Active config exists: ' . ($activeConfig ? 'YES' : 'NO'));

            if ($activeConfig) {
                Log::info('Config ID: ' . $activeConfig->id);
                Log::info('Config name: ' . $activeConfig->name);
                Log::info('Config baseUrl: ' . $activeConfig->base_url);
                Log::info('Config isActive: ' . ($activeConfig->is_active ? 'YES' : 'NO'));
                Log::info('ApiKey encrypted length: ' . strlen($activeConfig->api_key ?: ''));
                Log::info('SecretKey encrypted length: ' . strlen($activeConfig->secret_key ?: ''));
            }

            return response()->json([
                'success' => true,
                'environment' => config('app.env'),
                'encryptionConfigured' => (bool) config('app.key'),
                'frontendUrl' => config('app.frontend_url'),
                'activeConfigExists' => (bool) $activeConfig,
                'activeConfig' => $activeConfig ? [
                    'id' => $activeConfig->id,
                    'name' => $activeConfig->name,
                    'baseUrl' => $activeConfig->base_url,
                    'isActive' => $activeConfig->is_active
                ] : null
            ]);
        } catch (Exception $e) {
            Log::error('Debug error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * 3D Secure ödemesini tamamla ve siparişi oluştur
     */
    public function finalizePaymentAndCreateOrder(FinalizePaymentRequest $request): JsonResponse
    {
        try {
            $result = $this->iyzipayInfoService->finalizePaymentAndCreateOrder($request->validated());
            return response()->json($result, 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }
}
