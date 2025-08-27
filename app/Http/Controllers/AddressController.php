<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Models\User;
use App\Services\AddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class AddressController extends Controller
{
    public function __construct(
        private AddressService $addressService
    ) {}

    /**
     * Display a listing of addresses (Admin only)
     */
    public function index(): Response
    {
        $user = auth()->user();

        // Admin tüm adresleri görür, müşteri sadece kendi adreslerini görür
        if ($user->role === User::ROLE_ADMIN) {
            $addresses = $this->addressService->findAll();
        } else {
            $addresses = $this->addressService->findByUser($user->id);
        }

        return Inertia::render('Addresses/Index', [
            'addresses' => $addresses
        ]);
    }

    /**
     * Show the form for creating a new address
     */
    public function create(): Response
    {
        return Inertia::render('Addresses/Create');
    }

    /**
     * Store a newly created address
     */
    public function store(CreateAddressRequest $request)
    {
        try {
            // Kullanıcı kendi adresini oluşturabilir
            $data = $request->validated();
            $data['user_id'] = auth()->id();

            $address = $this->addressService->create($data);
            
            // AJAX isteği ise JSON döndür
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Adres başarıyla oluşturuldu',
                    'data' => $address
                ]);
            }
            
            return redirect()->route('addresses.index')
                ->with('success', 'Adres başarıyla oluşturuldu');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }
            
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified address
     */
    public function show(string $id): Response
    {
        try {
            $address = $this->addressService->findOne($id);
            $user = auth()->user();

            // Admin değilse ve adres kendisine ait değilse erişim engellenir
            if ($user->role !== User::ROLE_ADMIN && $address->user_id !== $user->id) {
                abort(403, 'Bu adrese erişim yetkiniz bulunmamaktadır');
            }

            return Inertia::render('Addresses/Show', [
                'address' => $address
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified address
     */
    public function edit(string $id): Response
    {
        try {
            $address = $this->addressService->findOne($id);
            $user = auth()->user();

            // Admin değilse ve adres kendisine ait değilse erişim engellenir
            if ($user->role !== User::ROLE_ADMIN && $address->user_id !== $user->id) {
                abort(403, 'Bu adresi düzenleme yetkiniz bulunmamaktadır');
            }

            return Inertia::render('Addresses/Edit', [
                'address' => $address
            ]);
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified address
     */
    public function update(string $id, UpdateAddressRequest $request): RedirectResponse
    {
        try {
            // Önce adresi bulalım
            $address = $this->addressService->findOne($id);
            $user = auth()->user();

            // Admin değilse ve adres kendisine ait değilse erişim engellenir
            if ($user->role !== User::ROLE_ADMIN && $address->user_id !== $user->id) {
                abort(403, 'Bu adresi güncelleme yetkiniz bulunmamaktadır');
            }

            $data = $request->validated();
            
            // Kullanıcı kendi adresini güncellerken userId değiştirilmemeli
            if ($user->role !== User::ROLE_ADMIN) {
                $data['user_id'] = $user->id;
            }

            $this->addressService->update($id, $data);
            
            return redirect()->route('addresses.index')
                ->with('success', 'Adres başarıyla güncellendi');
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (InvalidArgumentException $e) {
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified address
     */
    public function destroy(string $id): RedirectResponse
    {
        try {
            // Önce adresi bulalım
            $address = $this->addressService->findOne($id);
            $user = auth()->user();

            // Admin değilse ve adres kendisine ait değilse erişim engellenir
            if ($user->role !== User::ROLE_ADMIN && $address->user_id !== $user->id) {
                abort(403, 'Bu adresi silme yetkiniz bulunmamaktadır');
            }

            $this->addressService->remove($id);
            
            return redirect()->route('addresses.index')
                ->with('success', 'Adres başarıyla silindi');
        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Get user addresses (API endpoint)
     */
    public function getUserAddresses(string $userId): JsonResponse
    {
        $user = auth()->user();
        
        // Kullanıcı kendi adreslerini veya admin tüm kullanıcıların adreslerini görebilir
        if ($user->role !== User::ROLE_ADMIN && $user->id !== $userId) {
            return response()->json(['error' => 'Bu kullanıcının adreslerine erişim yetkiniz bulunmamaktadır'], 403);
        }

        try {
            $addresses = $this->addressService->findByUser($userId);
            return response()->json($addresses);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Display customer addresses (Customer only)
     */
    public function customerIndex(): Response
    {
        $user = auth()->user();
        $addresses = $this->addressService->findByUser($user->id);

        return Inertia::render('Customer/Addresses', [
            'addresses' => $addresses
        ]);
    }

    /**
     * Set default address
     */
    public function setDefaultAddress(string $userId, string $addressId): RedirectResponse
    {
        $user = auth()->user();
        
        // Kullanıcı kendi adreslerini varsayılan yapabilir veya admin herhangi bir kullanıcının adresini varsayılan yapabilir
        if ($user->role !== User::ROLE_ADMIN && $user->id !== $userId) {
            abort(403, 'Bu işlemi yapma yetkiniz bulunmamaktadır');
        }

        try {
            $this->addressService->setDefaultAddress($userId, $addressId);
            return redirect()->back()->with('success', 'Varsayılan adres başarıyla ayarlandı');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}