<?php

namespace App\Http\Controllers;

use App\Models\CompanyInfo;
use App\Models\CorporatePage;
use App\Models\HomeCarouselItem;
use App\Models\AnonymousMessage;
use App\Enums\CorporatePageType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicController extends Controller
{
    /**
     * Display the public homepage.
     */
    public function home()
    {
        $carouselItems = HomeCarouselItem::getActiveItems();

        return Inertia::render('Public/Home', array_merge($this->getSharedData(), [
            'carouselItems' => $carouselItems,
        ]));
    }

    /**
     * Display the spot products page.
     */
    public function spotProducts(Request $request)
    {
        // Get query builder for spot products
        $query = \App\Models\Product::spotProducts()
            ->with(['brand', 'category', 'subcategory', 'subSubcategory', 'unit']);
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('product_code', 'like', "%{$search}%");
            });
        }
        
        // Apply category filters
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }
        
        if ($request->filled('subcategory_id')) {
            $query->where('subcategory_id', $request->get('subcategory_id'));
        }
        
        if ($request->filled('sub_subcategory_id')) {
            $query->where('sub_subcategory_id', $request->get('sub_subcategory_id'));
        }
        
        // Apply brand filter
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->get('brand_id'));
        }
        
        // Apply sorting
        $sortBy = $request->get('sortBy', 'created_at');
        
        switch ($sortBy) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'spot_price_asc':
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'spot_price_desc':
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'stock':
                $query->orderBy('stock', 'desc');
                break;
            case 'created_at':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        // Paginate results
        $products = $query->paginate($request->get('limit', 20));
        
        // Get filter data
        $allCategories = \App\Models\Category::active()->get(['id', 'name']);
        $allSubcategories = \App\Models\Subcategory::active()->get(['id', 'name', 'category_id']);
        $allSubSubcategories = \App\Models\SubSubcategory::active()->get(['id', 'name', 'subcategory_id']);
        $allBrands = \App\Models\Brand::active()->get(['id', 'name']);
        
        $pagination = [
            'page' => $products->currentPage(),
            'pages' => $products->lastPage(),
            'total' => $products->total(),
            'limit' => $products->perPage()
        ];

        $filters = $request->only([
            'search', 'category_id', 'subcategory_id', 'sub_subcategory_id', 
            'brand_id', 'sortBy', 'limit'
        ]);

        return Inertia::render('Public/SpotProducts', array_merge($this->getSharedData(), [
            'products' => $products->items(),
            'allCategories' => $allCategories,
            'allSubcategories' => $allSubcategories,
            'allSubSubcategories' => $allSubSubcategories,
            'allBrands' => $allBrands,
            'pagination' => $pagination,
            'appliedFilters' => $filters
        ]));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        return Inertia::render('Public/About', $this->getSharedData());
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        return Inertia::render('Public/Contact', $this->getSharedData());
    }

    /**
     * Display the work with us page.
     */
    public function workWithUs()
    {
        return Inertia::render('Public/WorkWithUs', $this->getSharedData());
    }

    /**
     * Store work with us form submission.
     */
    public function storeWorkWithUs(Request $request)
    {
        \Log::info('storeWorkWithUs method called', ['request_data' => $request->all()]);
        
        try {
            $validated = $request->validate([
                'company_name' => 'nullable|string|max:255',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'tax_office' => 'nullable|string|max:255',
                'tax_number' => 'nullable|string|max:50',
                'address' => 'nullable|string|max:1000',
                'district' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'postal_code' => 'nullable|string|max:10',
                'message' => 'nullable|string|max:2000',
                'kvkk_consent' => 'required|accepted',
            ]);

            \Log::info('Validation passed', ['validated_data' => $validated]);

            // Create anonymous message
            $messageContent = $this->formatWorkWithUsMessage($validated);

            \Log::info('Message content formatted', ['message_content' => $messageContent]);

            $anonymousMessage = AnonymousMessage::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'subject' => 'Bizimle Çalışın Başvurusu',
                'message' => $messageContent,
                'status' => 'unread',
            ]);

            \Log::info('Anonymous message created', ['message_id' => $anonymousMessage->id]);

            return redirect()->route('public.work-with-us')->with('success', 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.');
            
        } catch (\Exception $e) {
            \Log::error('Error in storeWorkWithUs', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('public.work-with-us')->withErrors(['error' => 'Mesaj gönderilirken bir hata oluştu: ' . $e->getMessage()]);
        }
    }

    /**
     * Display corporate page.
     */
    public function corporatePage($type)
    {
        $page = CorporatePage::where('type', $type)->where('is_active', true)->first();

        if (!$page) {
            abort(404);
        }

        return Inertia::render('Public/CorporatePage', array_merge($this->getSharedData(), [
            'page' => $page,
        ]));
    }

    /**
     * Format work with us message for storage.
     */
    private function formatWorkWithUsMessage(array $data): string
    {
        $message = "=== BİZİMLE ÇALIŞIN BAŞVURUSU ===\n\n";
        
        if (!empty($data['company_name'])) {
            $message .= "Firma Adı: {$data['company_name']}\n";
        }
        
        $message .= "Ad Soyad: {$data['first_name']} {$data['last_name']}\n";
        $message .= "E-posta: {$data['email']}\n";
        $message .= "Telefon: {$data['phone']}\n";
        
        if (!empty($data['tax_office'])) {
            $message .= "Vergi Dairesi: {$data['tax_office']}\n";
        }
        
        if (!empty($data['tax_number'])) {
            $message .= "Vergi Numarası: {$data['tax_number']}\n";
        }
        
        if (!empty($data['address'])) {
            $message .= "Adres: {$data['address']}\n";
        }
        
        if (!empty($data['district'])) {
            $message .= "İlçe: {$data['district']}\n";
        }
        
        if (!empty($data['city'])) {
            $message .= "Şehir: {$data['city']}\n";
        }
        
        if (!empty($data['postal_code'])) {
            $message .= "Posta Kodu: {$data['postal_code']}\n";
        }
        
        if (!empty($data['message'])) {
            $message .= "\nMesaj:\n{$data['message']}\n";
        }
        
        $message .= "\nKVKK Onayı: Verildi\n";
        $message .= "Başvuru Tarihi: " . now()->format('d.m.Y H:i') . "\n";
        
        return $message;
    }

    /**
     * Get shared data for all public pages.
     */
    public function getSharedData()
    {
        $companyInfo = CompanyInfo::getInstance();
        $corporatePages = [
            'privacy' => CorporatePage::where('type', CorporatePageType::PRIVACY_POLICY->value)->where('is_active', true)->exists(),
            'terms' => CorporatePage::where('type', CorporatePageType::TERMS_OF_SERVICE->value)->where('is_active', true)->exists(),
            'cookie' => CorporatePage::where('type', CorporatePageType::COOKIE_POLICY->value)->where('is_active', true)->exists(),
            'kvkv' => CorporatePage::where('type', CorporatePageType::KVKK->value)->where('is_active', true)->exists(),
        ];

        // CompanyInfo verilerini array'e çevir ve Google Maps API key'i decrypt et
        $companyInfoArray = $companyInfo->toArray();
        $companyInfoArray['google_maps_api_key'] = $companyInfo->decrypted_google_maps_api_key;

        return [
            'companyInfo' => $companyInfoArray,
            'corporatePages' => $corporatePages,
        ];
    }

    // ============================================================================
    // API METHODS FOR MOBILE APPLICATION
    // ============================================================================

    /**
     * Get home page data for API.
     */
    public function getHomeData()
    {
        $companyInfo = CompanyInfo::getInstance();
        $carouselItems = HomeCarouselItem::getActiveItems();
        $corporatePages = [
            'privacy' => CorporatePage::where('type', CorporatePageType::PRIVACY_POLICY->value)->where('is_active', true)->exists(),
            'terms' => CorporatePage::where('type', CorporatePageType::TERMS_OF_SERVICE->value)->where('is_active', true)->exists(),
            'cookie' => CorporatePage::where('type', CorporatePageType::COOKIE_POLICY->value)->where('is_active', true)->exists(),
            'kvkk' => CorporatePage::where('type', CorporatePageType::KVKK->value)->where('is_active', true)->exists(),
        ];

        // CompanyInfo verilerini array'e çevir ve Google Maps API key'i decrypt et
        $companyInfoArray = $companyInfo->toArray();
        $companyInfoArray['google_maps_api_key'] = $companyInfo->decrypted_google_maps_api_key;

        return response()->json([
            'success' => true,
            'data' => [
                'companyInfo' => $companyInfoArray,
                'carouselItems' => $carouselItems,
                'corporatePages' => $corporatePages,
            ]
        ]);
    }

    /**
     * Get company info for API.
     */
    public function getCompanyInfo()
    {
        $companyInfo = CompanyInfo::getInstance();

        // CompanyInfo verilerini array'e çevir ve Google Maps API key'i decrypt et
        $companyInfoArray = $companyInfo->toArray();
        $companyInfoArray['google_maps_api_key'] = $companyInfo->decrypted_google_maps_api_key;

        return response()->json([
            'success' => true,
            'data' => $companyInfoArray
        ]);
    }

    /**
     * Get corporate pages list for API.
     */
    public function getCorporatePages()
    {
        $pages = CorporatePage::where('is_active', true)->get(['id', 'type', 'title', 'meta_title', 'meta_description']);

        return response()->json([
            'success' => true,
            'data' => $pages
        ]);
    }

    /**
     * Get specific corporate page for API.
     */
    public function getCorporatePage($type)
    {
        $page = CorporatePage::where('type', $type)->where('is_active', true)->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Sayfa bulunamadı.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $page
        ]);
    }

    /**
     * Submit work with us form via API.
     */
    public function submitWorkWithUs(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'tax_office' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'district' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'message' => 'nullable|string|max:2000',
            'kvkk_consent' => 'required|accepted',
        ]);

        try {
            // Create anonymous message
            $messageContent = $this->formatWorkWithUsMessage($validated);

            AnonymousMessage::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'subject' => 'Bizimle Çalışın Başvurusu',
                'message' => $messageContent,
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Başvurunuz başarıyla gönderildi. En kısa sürede size dönüş yapacağız.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Başvuru gönderilirken bir hata oluştu. Lütfen tekrar deneyin.'
            ], 500);
        }
    }

    /**
     * Submit contact message via API.
     */
    public function submitContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        try {
            AnonymousMessage::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'status' => 'unread',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mesaj gönderilirken bir hata oluştu. Lütfen tekrar deneyin.'
            ], 500);
        }
    }
}
