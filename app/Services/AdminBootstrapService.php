<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminBootstrapService
{
    private static bool $seedExecuted = false;

    /**
     * Application bootstrap sırasında admin kontrolü yapar
     */
    public function initializeAdminOnBootstrap(): void
    {
        // Seed işlemi sadece bir kez çalışacak
        if (!self::$seedExecuted) {
            self::$seedExecuted = true;
            $this->initializeAdmin();
        }
    }

    /**
     * Admin kullanıcısını veritabanında oluşturur
     */
    public function initializeAdmin(): void
    {
        try {
            // Süper admin için gerekli bilgileri al
            $adminEmail = config('app.admin_email', 'garaleles@gmail.com');
            $plainPassword = config('app.admin_password', 'Kral1299');
            $adminName = config('app.admin_name', 'Admin');
            $adminLastName = config('app.admin_lastname', 'Admin');

            // Veritabanında admin kullanıcısı var mı kontrol et
            $existingUser = User::where('email', $adminEmail)->first();

            if (!$existingUser) {
                // Varsayılan admin kullanıcısı oluştur
                $admin = User::create([
                    'companyname' => 'Anka B2B Admin',
                    'name' => $adminName,
                    'lastname' => $adminLastName,
                    'taxoffice' => 'Admin Vergi Dairesi',
                    'taxnumber' => '1234567890',
                    'type' => User::TYPE_CORPORATE,
                    'email' => $adminEmail,
                    'password' => Hash::make($plainPassword),
                    'role' => User::ROLE_ADMIN,
                    'is_verified' => true,
                    'verified_at' => now(),
                ]);

                // Admin oluşturuldu
            } else {
                // Admin zaten mevcut
            }
        } catch (\Exception $error) {
            // Hata durumunda sessizce geç
        }
    }
}
