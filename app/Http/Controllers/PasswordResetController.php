<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    public function __construct(
        private EmailService $emailService
    ) {}

    /**
     * Şifremi unuttum sayfasını göster
     */
    public function showForgotForm(): Response
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    /**
     * Şifre sıfırlama maili gönder
     */
    public function sendResetLink(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'E-posta adresi gereklidir.',
            'email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'email.exists' => 'Bu e-posta adresi ile kayıtlı bir kullanıcı bulunamadı.'
        ]);

        $user = User::where('email', $request->email)->first();

        // Token oluştur
        $token = Str::random(64);

        // Eski token'ları sil
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Yeni token'ı kaydet
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);

        try {
            // Reset URL'i oluştur
            $resetUrl = url('/reset-password?token=' . $token . '&email=' . urlencode($request->email));
            
            // E-posta gönder - EmailService'e URL'i de geçelim
            $this->emailService->sendPasswordResetEmail([
                'email' => $user->email,
                'firstName' => $user->name,
                'resetToken' => $token,
                'resetUrl' => $resetUrl
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.'
            ]);
        } catch (\Exception $e) {
            // Token'ı sil hata durumunda
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return response()->json([
                'success' => false,
                'message' => 'E-posta gönderimi sırasında bir hata oluştu. Lütfen tekrar deneyin.'
            ], 500);
        }
    }

    /**
     * Şifre sıfırlama sayfasını göster
     */
    public function showResetForm(Request $request): Response
    {
        $token = $request->query('token');
        
        if (!$token) {
            abort(404, 'Token gereklidir.');
        }
        
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => $request->query('email', '')
        ]);
    }

    /**
     * Şifreyi sıfırla
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed'
        ], [
            'token.required' => 'Sıfırlama token\'ı gereklidir.',
            'email.required' => 'E-posta adresi gereklidir.',
            'email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'email.exists' => 'Bu e-posta adresi ile kayıtlı bir kullanıcı bulunamadı.',
            'password.required' => 'Yeni şifre gereklidir.',
            'password.min' => 'Şifre en az 8 karakter olmalıdır.',
            'password.confirmed' => 'Şifre onayı eşleşmiyor.'
        ]);

        // Token kontrolü
        $resetToken = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetToken) {
            throw ValidationException::withMessages([
                'email' => 'Geçersiz sıfırlama bağlantısı.'
            ]);
        }

        // Token doğrulama
        if (!Hash::check($request->token, $resetToken->token)) {
            throw ValidationException::withMessages([
                'email' => 'Geçersiz sıfırlama bağlantısı.'
            ]);
        }

        // Token süresi kontrolü (1 saat)
        if (Carbon::parse($resetToken->created_at)->addHour()->isPast()) {
            // Süresi geçmiş token'ı sil
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            
            throw ValidationException::withMessages([
                'email' => 'Sıfırlama bağlantısının süresi dolmuş. Lütfen yeni bir bağlantı isteyin.'
            ]);
        }

        // Kullanıcının şifresini güncelle
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Token'ı sil
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Şifreniz başarıyla sıfırlandı. Giriş yapabilirsiniz.'
        ]);
    }
}
