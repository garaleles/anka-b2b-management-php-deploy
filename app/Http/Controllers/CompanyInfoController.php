<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCompanyInfoRequest;
use App\Http\Requests\UpdateCompanyInfoRequest;
use App\Models\User;
use App\Models\CompanyInfo;
use App\Services\CompanyInfoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class CompanyInfoController extends Controller
{
    public function __construct(
        private CompanyInfoService $companyInfoService
    ) {}

    /**
     * Display company info (PUBLIC - Used by navbar, footer, all pages)
     */
    public function show(Request $request): Response|JsonResponse
    {
        try {
            $companyInfo = $this->companyInfoService->getCompanyInfo();
            
            // Eğer company info yoksa boş bir obje döndür (sayfa çökmemesi için)
            if (!$companyInfo) {
                $companyInfo = (object) [
                    'name' => config('app.name', 'B2B Platform'),
                    'logo_url' => '/assets/images/noImage.png',
                    'email' => '',
                    'phone' => '',
                    'address' => '',
                    'facebook' => '',
                    'twitter' => '',
                    'instagram' => '',
                    'youtube' => '',
                    'linkedin' => '',
                    'whatsapp' => '',
                ];
            }

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return Inertia::render('CompanyInfo/Show', [
                'companyInfo' => $companyInfo
            ]);
        } catch (ModelNotFoundException $e) {
            // Public erişim için hata fırlat yerine boş data döndür
            $defaultData = (object) [
                'name' => config('app.name', 'B2B Platform'),
                'logo_url' => '/assets/images/noImage.png',
                'email' => '',
                'phone' => '',
                'address' => '',
                'facebook' => '',
                'twitter' => '',
                'instagram' => '',
                'youtube' => '',
                'linkedin' => '',
                'whatsapp' => '',
            ];
            
            if ($request->expectsJson()) {
                return response()->json($defaultData);
            }
            
            return Inertia::render('CompanyInfo/Show', [
                'companyInfo' => $defaultData
            ]);
        }
    }

    /**
     * Display company info for ADMIN (for editing)
     */
    public function adminShow(Request $request): JsonResponse
    {
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        try {
            $companyInfo = $this->companyInfoService->findOne();
            
            // Google Maps API key'i maskelenmiş olarak döndür
            $companyInfoArray = $companyInfo->toArray();
            if (isset($companyInfoArray['google_maps_api_key']) && $companyInfoArray['google_maps_api_key']) {
                $companyInfoArray['masked_google_maps_api_key'] = $companyInfo->masked_google_maps_api_key;
                // Şifrelenmiş hali gönderilmesin
                unset($companyInfoArray['google_maps_api_key']);
            }
            
            return response()->json($companyInfoArray);
        } catch (ModelNotFoundException $e) {
            // Admin için yeni kayıt oluştur
            $companyInfo = $this->companyInfoService->create([
                'name' => config('app.name', 'B2B Platform'),
                'email' => 'info@' . strtolower(str_replace(' ', '', config('app.name', 'platform'))) . '.com'
            ]);
            return response()->json($companyInfo);
        }
    }

    /**
     * Update company info (ADMIN ONLY)
     */
    public function adminUpdate(Request $request): JsonResponse
    {
        \Log::info('AdminUpdate method called', ['request_data' => $request->all()]);
        
        // Admin kontrolü
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            \Log::warning('Unauthorized access attempt');
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        try {
            $data = $request->only([
                'name', 'email', 'phone', 'address', 'tax_office', 'tax_number',
                'whatsapp', 'facebook', 'twitter', 'instagram', 'youtube', 'linkedin',
                'about', 'mission', 'vision', 'footer_text', 'location_lat', 'location_lng',
                'google_maps_api_key', 'bank1_name', 'bank1_account_holder', 'bank1_account_number',
                'bank1_iban', 'bank2_name', 'bank2_account_holder', 'bank2_account_number',
                'bank2_iban', 'vat_included', 'free_shipping_limit', 'shipping_cost', 'default_vat_rate'
            ]);

            \Log::info('Filtered data', ['data' => $data]);

            // Boş değerleri filtrele
            $data = array_filter($data, function($value) {
                return $value !== null && $value !== '';
            });
            
            \Log::info('Data after filtering empty values', ['data' => $data]);
            
            // Önce kayıt var mı kontrol et
            $companyInfo = CompanyInfo::first();
            \Log::info('Company info found', ['exists' => $companyInfo ? 'yes' : 'no']);
            
            if ($companyInfo) {
                // Varsa güncelle
                \Log::info('Updating existing company info');
                $companyInfo->update($data);
            } else {
                // Yoksa oluştur
                \Log::info('Creating new company info');
                $companyInfo = CompanyInfo::create($data);
            }
            
            \Log::info('Company info operation completed successfully');
            
            // Fresh instance al ve güvenli response oluştur
            $companyInfo = CompanyInfo::first();
            
            // Response için güvenli veriyi hazırla
            $responseData = $companyInfo->toArray();
            
            // Google Maps API key'i maskelenmiş olarak ekle
            if (isset($responseData['google_maps_api_key'])) {
                $responseData['masked_google_maps_api_key'] = $companyInfo->masked_google_maps_api_key;
                // Şifrelenmiş ham veriyi response'dan çıkar
                unset($responseData['google_maps_api_key']);
            }
            
            return response()->json($responseData);

        } catch (\Exception $e) {
            \Log::error('Error in adminUpdate', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating company info
     */
    public function create(): Response
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        return Inertia::render('CompanyInfo/Create');
    }

    /**
     * Store company info
     */
    public function store(CreateCompanyInfoRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin oluşturabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $companyInfo = $this->companyInfoService->create($request->validated());

            if ($request->expectsJson()) {
                return response()->json($companyInfo, 201);
            }

            return redirect()->route('company-info.show')
                ->with('success', 'Şirket bilgileri başarıyla oluşturuldu');
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show the form for editing company info
     */
    public function edit(): Response
    {
        // Sadece admin düzenleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $companyInfo = $this->companyInfoService->findOne();

            return Inertia::render('CompanyInfo/Edit', [
                'companyInfo' => $companyInfo
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update company info
     */
    public function update(UpdateCompanyInfoRequest $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $logoFile = $request->hasFile('logo') ? $request->file('logo') : null;
            $companyInfo = $this->companyInfoService->update($request->validated(), $logoFile);

            // Favicon ayrı olarak güncelle
            if ($request->hasFile('favicon')) {
                $companyInfo = $this->companyInfoService->updateFavicon($request->file('favicon'));
            }

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->route('company-info.show')
                ->with('success', 'Şirket bilgileri başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Update logo
     */
    public function updateLogo(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'logo' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120'
        ], [
            'logo.required' => 'Logo dosyası gereklidir',
            'logo.image' => 'Logo bir resim dosyası olmalıdır',
            'logo.mimes' => 'Logo jpeg, jpg, png, gif veya webp formatında olmalıdır',
            'logo.max' => 'Logo dosyası en fazla 5MB olmalıdır',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateLogo($request->file('logo'));

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Logo başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete logo
     */
    public function deleteLogo(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $companyInfo = $this->companyInfoService->deleteLogo();

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Logo başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update favicon
     */
    public function updateFavicon(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'favicon' => 'required|file|mimes:ico,png,jpg,jpeg,gif,webp|max:2048'
        ], [
            'favicon.required' => 'Favicon dosyası gereklidir',
            'favicon.file' => 'Favicon bir dosya olmalıdır',
            'favicon.mimes' => 'Favicon ico, png, jpg, jpeg, gif veya webp formatında olmalıdır',
            'favicon.max' => 'Favicon dosyası en fazla 2MB olmalıdır',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateFavicon($request->file('favicon'));

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Favicon başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete favicon
     */
    public function deleteFavicon(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin silebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $companyInfo = $this->companyInfoService->deleteFavicon();

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Favicon başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Get public company info
     */
    public function getPublicInfo(Request $request): JsonResponse
    {
        try {
            $publicInfo = $this->companyInfoService->getPublicInfo();
            return response()->json($publicInfo);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Update social media
     */
    public function updateSocialMedia(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'whatsapp' => 'nullable|string',
            'facebook' => 'nullable|string',
            'twitter' => 'nullable|string',
            'instagram' => 'nullable|string',
            'youtube' => 'nullable|string',
            'linkedin' => 'nullable|string',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateSocialMedia($request->validated());

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Sosyal medya bilgileri başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update bank info
     */
    public function updateBankInfo(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'bank1_name' => 'nullable|string',
            'bank1_account_holder' => 'nullable|string',
            'bank1_account_number' => 'nullable|string',
            'bank1_iban' => 'nullable|string',
            'bank2_name' => 'nullable|string',
            'bank2_account_holder' => 'nullable|string',
            'bank2_account_number' => 'nullable|string',
            'bank2_iban' => 'nullable|string',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateBankInfo($request->validated());

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Banka bilgileri başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update content
     */
    public function updateContent(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'footer_text' => 'nullable|string',
            'about' => 'nullable|string',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateContent($request->validated());

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'İçerik bilgileri başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update location
     */
    public function updateLocation(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'location_lat' => 'nullable|numeric',
            'location_lng' => 'nullable|numeric',
            'google_maps_api_key' => 'nullable|string',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateLocation($request->validated());

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'Lokasyon bilgileri başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update ecommerce settings
     */
    public function updateEcommerceSettings(Request $request): RedirectResponse|JsonResponse
    {
        // Sadece admin güncelleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        $request->validate([
            'vat_included' => 'nullable|boolean',
            'free_shipping_limit' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateEcommerceSettings($request->validated());

            if ($request->expectsJson()) {
                return response()->json($companyInfo);
            }

            return redirect()->back()->with('success', 'E-ticaret ayarları başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 404);
            }
            abort(404, $e->getMessage());
        }
    }

    /**
     * Upload company logo
     */
    public function uploadLogo(Request $request): JsonResponse
    {
        // Sadece admin yükleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $companyInfo = $this->companyInfoService->updateLogo($request->file('logo'));
            
            return response()->json([
                'message' => 'Logo başarıyla yüklendi',
                'logo_url' => $companyInfo->logo_url
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Logo yükleme hatası: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Upload company favicon
     */
    public function uploadFavicon(Request $request): JsonResponse
    {
        // Sadece admin yükleyebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        $request->validate([
            'favicon' => 'required|file|mimes:ico,png,jpg,jpeg|max:1024',
        ]);

        try {
            $faviconUrl = $this->companyInfoService->uploadFavicon($request->file('favicon'));
            
            return response()->json([
                'message' => 'Favicon başarıyla yüklendi',
                'favicon_url' => $faviconUrl
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Favicon yükleme hatası: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove company logo
     */
    public function removeLogo(): JsonResponse
    {
        // Sadece admin kaldırabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        try {
            // CompanyInfo yoksa önce oluştur
            $companyInfo = CompanyInfo::first();
            if (!$companyInfo) {
                return response()->json(['error' => 'Şirket bilgisi bulunamadı'], 404);
            }

            if ($companyInfo->logo_url && $companyInfo->logo_url !== '/assets/images/noImage.png') {
                $companyInfo->update(['logo_url' => '/assets/images/noImage.png']);
            }
            
            return response()->json([
                'message' => 'Logo başarıyla kaldırıldı'
            ]);
        } catch (\Exception $e) {
            \Log::error('Logo kaldırma hatası: ' . $e->getMessage());
            return response()->json(['error' => 'Logo kaldırılırken bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove company favicon
     */
    public function removeFavicon(): JsonResponse
    {
        // Sadece admin kaldırabilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        try {
            // CompanyInfo yoksa önce oluştur
            $companyInfo = CompanyInfo::first();
            if (!$companyInfo) {
                return response()->json(['error' => 'Şirket bilgisi bulunamadı'], 404);
            }

            if ($companyInfo->favicon_url) {
                $companyInfo->update(['favicon_url' => null]);
            }
            
            return response()->json([
                'message' => 'Favicon başarıyla kaldırıldı'
            ]);
        } catch (\Exception $e) {
            \Log::error('Favicon kaldırma hatası: ' . $e->getMessage());
            return response()->json(['error' => 'Favicon kaldırılırken bir hata oluştu'], 500);
        }
    }

    /**
     * Get Google Maps API Key (unmasked) for admin
     */
    public function getGoogleMapsApiKey(Request $request): JsonResponse
    {
        // Sadece admin görebilir
        if (auth()->user()->role !== User::ROLE_ADMIN) {
            return response()->json(['error' => 'Bu işlemi yapma yetkiniz bulunmamaktadır'], 403);
        }

        try {
            $companyInfo = CompanyInfo::first();
            if (!$companyInfo) {
                return response()->json(['google_maps_api_key' => '']);
            }

            return response()->json([
                'google_maps_api_key' => $companyInfo->decrypted_google_maps_api_key ?? ''
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'API key alınırken bir hata oluştu'], 500);
        }
    }
}