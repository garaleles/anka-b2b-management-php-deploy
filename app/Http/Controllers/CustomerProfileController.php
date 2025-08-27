<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerProfileUpdateRequest;
use App\Http\Requests\CustomerPasswordUpdateRequest;
use App\Services\CloudinaryService;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class CustomerProfileController extends Controller
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    /**
     * Display the customer profile page.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $profilePicUrl = null;
        if ($user->profile_pic) {
            if (is_array($user->profile_pic) && isset($user->profile_pic['url'])) {
                $profilePicUrl = $user->profile_pic['url'];
            } elseif (is_string($user->profile_pic)) {
                $profilePicUrl = $user->profile_pic;
            }
        }

        // Fetch user's default address (if any)
        $default = Address::forUser($user->id)->default()->first();
        $defaultAddress = $default ? [
            'id' => $default->id,
            'address_name' => $default->address_name,
            'name' => $default->name,
            'lastname' => $default->lastname,
            'phone' => $default->phone,
            'address' => $default->address,
            'district' => $default->district,
            'city' => $default->city,
            'postal_code' => $default->postal_code,
            'is_default' => (bool) $default->is_default,
        ] : null;

        return Inertia::render('Customer/Profile', [
            'user' => array_merge($user->toArray(), [
                'profile_pic_url' => $profilePicUrl,
                'full_name' => $user->full_name ?? trim(($user->name ?? '') . ' ' . ($user->lastname ?? '')),
            ]),
            'defaultAddress' => $defaultAddress,
            'success' => session('success'),
            'error' => session('error'),
        ]);
    }

    /**
     * Update the customer's profile information.
     */
    public function updateProfile(CustomerProfileUpdateRequest $request): RedirectResponse
    {
        try {
            $user = $request->user();
            $data = $request->validated();

            if ($request->hasFile('profile_pic')) {
                if ($user->profile_pic && is_array($user->profile_pic) && isset($user->profile_pic['public_id'])) {
                    try {
                        $this->cloudinaryService->deleteFile($user->profile_pic['public_id']);
                    } catch (\Exception $e) {
                        \Log::warning('Eski profil fotoğrafı silinemedi: ' . $e->getMessage());
                    }
                }

                $file = $request->file('profile_pic');
                $uploadResult = $this->cloudinaryService->uploadUserProfilePicture(
                    $file,
                    ($user->name ?? '') . ' ' . ($user->lastname ?? '')
                );

                $data['profile_pic'] = [
                    'url' => $uploadResult['secure_url'],
                    'public_id' => $uploadResult['public_id'],
                    'width' => $uploadResult['width'] ?? null,
                    'height' => $uploadResult['height'] ?? null,
                    'format' => $uploadResult['format'] ?? null,
                    'bytes' => $uploadResult['bytes'] ?? null,
                ];
            } else {
                unset($data['profile_pic']);
            }

            $user->update($data);

            return redirect()->route('customer.profilim')->with('success', 'Profil bilgileriniz başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Customer profile update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Profil güncellenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Upload profile picture only.
     */
    public function uploadProfilePicture(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_pic' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $user = $request->user();
            if ($request->hasFile('profile_pic')) {
                $uploadResult = app(CloudinaryService::class)->uploadUserProfilePicture(
                    $request->file('profile_pic'),
                    $user->id
                );

                $user->update([
                    'profile_pic' => [
                        'public_id' => $uploadResult['public_id'],
                        'url' => $uploadResult['secure_url'],
                        'width' => $uploadResult['width'] ?? null,
                        'height' => $uploadResult['height'] ?? null,
                        'format' => $uploadResult['format'] ?? null,
                        'bytes' => $uploadResult['bytes'] ?? null,
                    ]
                ]);
            }

            return redirect()->route('customer.profilim')->with('success', 'Profil fotoğrafı başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Customer profile picture upload error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Profil fotoğrafı yüklenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Update the customer's password.
     */
    public function updatePassword(CustomerPasswordUpdateRequest $request): RedirectResponse
    {
        try {
            $user = $request->user();
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            return redirect()->route('customer.profilim')->with('success', 'Şifreniz başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Customer password update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Şifre güncellenirken bir hata oluştu. Lütfen tekrar deneyin.');
        }
    }

    /**
     * Remove the customer's profile picture.
     */
    public function removeProfilePicture(Request $request): RedirectResponse
    {
        try {
            $user = $request->user();

            if ($user->profile_pic && is_array($user->profile_pic) && isset($user->profile_pic['public_id'])) {
                $this->cloudinaryService->deleteFile($user->profile_pic['public_id']);
                $user->update(['profile_pic' => null]);
                return redirect()->route('customer.profilim')->with('success', 'Profil fotoğrafı başarıyla kaldırıldı.');
            } else {
                return redirect()->route('customer.profilim')->with('error', 'Kaldırılacak profil fotoğrafı bulunamadı.');
            }
        } catch (\Exception $e) {
            \Log::error('Customer profile picture removal error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Profil fotoğrafı kaldırılırken bir hata oluştu: ' . $e->getMessage());
        }
    }
}
