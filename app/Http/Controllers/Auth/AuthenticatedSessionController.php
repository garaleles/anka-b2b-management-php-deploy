<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\CorporatePage;
use App\Enums\CorporatePageType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        // Debug: observe cookie and session state on /login
        \Log::info('Login create() hit', [
            'cookies_present' => array_keys(request()->cookies->all()),
            'session_id' => session()->getId(),
            'auth_check' => Auth::check(),
            'guard' => config('auth.defaults.guard'),
            'url' => request()->fullUrl(),
            'headers' => [
                'cookie' => request()->header('cookie'),
                'x-inertia' => request()->header('X-Inertia'),
            ],
        ]);

        // If already authenticated, leave the login page immediately
        if (Auth::check()) {
            $user = Auth::user();
            $target = '/';
            if ($user->hasRole('admin')) {
                $target = '/admin/dashboard';
            } elseif ($user->hasRole('user')) {
                $target = '/customer/dashboard';
            }
            // If this is an Inertia request, signal a hard redirect
            if (request()->header('X-Inertia')) {
                return Inertia::location($target);
            }
            // Otherwise, perform a standard HTTP redirect
            return redirect()->to($target);
        }

        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
            'corporatePages' => [
                'privacy' => CorporatePage::where('type', CorporatePageType::PRIVACY_POLICY->value)->where('is_active', true)->exists(),
                'terms' => CorporatePage::where('type', CorporatePageType::TERMS_OF_SERVICE->value)->where('is_active', true)->exists(),
                'cookie' => CorporatePage::where('type', CorporatePageType::COOKIE_POLICY->value)->where('is_active', true)->exists(),
                'kvkk' => CorporatePage::where('type', CorporatePageType::KVKK->value)->where('is_active', true)->exists(),
            ],
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): SymfonyResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // Role-based redirection
        $user = Auth::user();
        
        // Always mark email as verified for B2B system
        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();
        
        // Determine target URL based on role
        $target = '/';
        if ($user->hasRole('admin')) {
            $target = '/admin/dashboard';
        } elseif ($user->hasRole('user')) {
            $target = '/customer/dashboard';
        }

        // IMPORTANT: Force a hard redirect so Inertia leaves the login page
        // This avoids staying on the same page after a successful POST
        return Inertia::location($target);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
