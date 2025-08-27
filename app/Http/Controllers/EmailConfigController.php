<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEmailConfigRequest;
use App\Http\Requests\UpdateEmailConfigRequest;
use App\Services\EmailConfigService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class EmailConfigController extends Controller
{
    public function __construct(
        private EmailConfigService $emailConfigService
    ) {}

    /**
     * Transform config to response format (hide password).
     */
    private function toResponseDto($config): array
    {
        $data = $config->toArray();
        unset($data['password']);
        $data['masked_password'] = $config->masked_password;
        return $data;
    }

    /**
     * Display a listing of email configurations
     */
    public function index(Request $request): Response|JsonResponse
    {
        $configs = $this->emailConfigService->findAll();

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $configs->map(fn($config) => $this->toResponseDto($config))
            ]);
        }

        return Inertia::render('EmailConfigs/Index', [
            'configs' => $configs->map(fn($config) => $this->toResponseDto($config))
        ]);
    }

    /**
     * Show the form for creating a new email configuration
     */
    public function create(): Response
    {
        return Inertia::render('EmailConfigs/Create');
    }

    /**
     * Store a newly created email configuration
     */
    public function store(CreateEmailConfigRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $config = $this->emailConfigService->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Email konfigürasyonu başarıyla oluşturuldu',
                'data' => $this->toResponseDto($config)
            ], 201);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);

        } catch (\Exception $e) {
            \Log::error('EmailConfig store Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Email konfigürasyonu oluşturulurken bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified email configuration
     */
    public function show(Request $request, string $id): Response|JsonResponse
    {
        try {
            $config = $this->emailConfigService->findOne($id);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $this->toResponseDto($config)
                ]);
            }

            return Inertia::render('EmailConfigs/Show', [
                'config' => $this->toResponseDto($config)
            ]);

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            abort(404, $e->getMessage());
        }
    }

    /**
     * Get active email configuration
     */
    public function active(Request $request): Response|JsonResponse
    {
        try {
            $config = $this->emailConfigService->getActiveConfig();

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $this->toResponseDto($config)
                ]);
            }

            return Inertia::render('EmailConfigs/Active', [
                'config' => $this->toResponseDto($config)
            ]);

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified email configuration
     */
    public function edit(string $id): Response
    {
        try {
            $config = $this->emailConfigService->findOne($id);

            return Inertia::render('EmailConfigs/Edit', [
                'config' => $this->toResponseDto($config)
            ]);

        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified email configuration
     */
    public function update(UpdateEmailConfigRequest $request, string $id): JsonResponse
    {
        try {
            $data = $request->validated();
            $config = $this->emailConfigService->update($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Email konfigürasyonu başarıyla güncellendi',
                'data' => $this->toResponseDto($config)
            ]);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Email konfigürasyonu güncellenirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Remove the specified email configuration
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->emailConfigService->remove($id);

            return response()->json([
                'success' => true,
                'message' => 'Email konfigürasyonu başarıyla silindi'
            ], 204);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Email konfigürasyonu silinirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Set email configuration as active
     */
    public function setActive(string $id): JsonResponse
    {
        try {
            $config = $this->emailConfigService->setActive($id);

            return response()->json([
                'success' => true,
                'message' => 'Email konfigürasyonu başarıyla aktif edildi',
                'data' => $this->toResponseDto($config)
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Email konfigürasyonu aktif edilirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Test email configuration connection
     */
    public function testConnection(string $id): JsonResponse
    {
        try {
            $result = $this->emailConfigService->testConnection($id);

            return response()->json([
                'success' => $result['success'],
                'message' => $result['message']
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bağlantı testi sırasında bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Send test email
     */
    public function sendTestEmail(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'email' => 'required|email'
        ], [
            'email.required' => 'E-posta adresi gereklidir',
            'email.email' => 'Geçerli bir e-posta adresi giriniz'
        ]);

        try {
            $result = $this->emailConfigService->sendTestEmail($id, $request->email);

            return response()->json([
                'success' => $result['success'],
                'message' => $result['message']
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test e-postası gönderilirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Get email configuration statistics
     */
    public function stats(): JsonResponse
    {
        $stats = $this->emailConfigService->getStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get decrypted password for specific email config (admin only)
     */
    public function getPassword(string $id): JsonResponse
    {
        try {
            $config = $this->emailConfigService->findOne($id);
            
            return response()->json([
                'success' => true,
                'password' => $config->decrypted_password
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Şifre alınırken bir hata oluştu'
            ], 500);
        }
    }
}
