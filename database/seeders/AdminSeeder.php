<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->initializeAdmin();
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

                $this->command->info("✅ Admin kullanıcısı oluşturuldu: {$adminEmail}");
            } else {
                $this->command->info("ℹ️  Admin kullanıcısı zaten mevcut: {$adminEmail}");
            }
        } catch (\Exception $error) {
            $this->command->error("❌ Admin oluşturulurken hata: {$error->getMessage()}");
        }
    }
}
