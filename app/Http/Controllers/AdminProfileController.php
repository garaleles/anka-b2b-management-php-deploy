<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminProfileUpdateRequest;
use App\Http\Requests\AdminPasswordUpdateRequest;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class AdminProfileController extends Controller
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    /**
     * Display the admin profile page.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Profile image URL'ini düzenle
        $profilePicUrl = null;
        if ($user->profile_pic) {
            if (is_array($user->profile_pic) && isset($user->profile_pic['url'])) {
                $profilePicUrl = $user->profile_pic['url'];
            } elseif (is_string($user->profile_pic)) {
                $profilePicUrl = $user->profile_pic;
            }
        }

        return Inertia::render('Admin/Profile', [
            'user' => array_merge($user->toArray(), [
                'profile_pic_url' => $profilePicUrl,
                'full_name' => $user->full_name,
            ]),
            'success' => session('success'),
            'error' => session('error'),
        ]);
    }

    /**
     * Update the admin's profile information.
     */
    public function updateProfile(AdminProfileUpdateRequest $request): RedirectResponse
    {
        try {
            $user = $request->user();
            $data = $request->validated();

            // Profil fotoğrafı yükleme
            if ($request->hasFile('profile_pic')) {
                // Eski profil fotoğrafını sil (Cloudinary'den)
                if ($user->profile_pic && is_array($user->profile_pic) && isset($user->profile_pic['public_id'])) {
                    try {
                        $this->cloudinaryService->deleteFile($user->profile_pic['public_id']);
                    } catch (\Exception $e) {
                        \Log::warning('Eski profil fotoğrafı silinemedi: ' . $e->getMessage());
                    }
                }

                // Yeni profil fotoğrafını Cloudinary'e yükle
                $file = $request->file('profile_pic');
                $uploadResult = $this->cloudinaryService->uploadUserProfilePicture(
                    $file,
                    $user->name . ' ' . $user->lastname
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
                // Profil fotoğrafı gönderilmediyse mevcut fotoğrafı koru
                unset($data['profile_pic']);
            }

            $user->update($data);

            return redirect()->route('admin.profilim')->with('success', 'Profil bilgileriniz başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Admin profile update error: ' . $e->getMessage());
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
            $user = auth()->user();
            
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

            return redirect()->route('admin.profilim')->with('success', 'Profil fotoğrafı başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Profile picture upload error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Profil fotoğrafı yüklenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Update the admin's password.
     */
    public function updatePassword(AdminPasswordUpdateRequest $request): RedirectResponse
    {
        try {
            $user = $request->user();
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            return redirect()->route('admin.profilim')->with('success', 'Şifreniz başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Admin password update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Şifre güncellenirken bir hata oluştu. Lütfen tekrar deneyin.');
        }
    }

    /**
     * Remove the admin's profile picture.
     */
    public function removeProfilePicture(Request $request): RedirectResponse
    {
        try {
            $user = $request->user();

            if ($user->profile_pic && is_array($user->profile_pic) && isset($user->profile_pic['public_id'])) {
                // Cloudinary'den sil
                $this->cloudinaryService->deleteFile($user->profile_pic['public_id']);
                
                // Veritabanından kaldır
                $user->update(['profile_pic' => null]);

                return redirect()->route('admin.profilim')->with('success', 'Profil fotoğrafı başarıyla kaldırıldı.');
            } else {
                return redirect()->route('admin.profilim')->with('error', 'Kaldırılacak profil fotoğrafı bulunamadı.');
            }
        } catch (\Exception $e) {
            \Log::error('Admin profile picture removal error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Profil fotoğrafı kaldırılırken bir hata oluştu: ' . $e->getMessage());
        }
    }
}
