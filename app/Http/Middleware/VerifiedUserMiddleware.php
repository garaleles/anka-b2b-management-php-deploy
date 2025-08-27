<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerifiedUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Giriş yapmanız gerekiyor.',
                    'error' => 'UNAUTHENTICATED'
                ], 401);
            }
            
            return redirect()->route('login')->with('error', 'Bu sayfaya erişmek için giriş yapmanız gerekiyor.');
        }

        $user = Auth::user();

        // Email doğrulama kontrolü
        if (!$user->is_verified) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Bu işlem için email adresinizi doğrulamanız gerekiyor.',
                    'error' => 'EMAIL_NOT_VERIFIED'
                ], 403);
            }
            
            return redirect()->route('verification.notice')
                ->with('error', 'Bu sayfaya erişmek için email adresinizi doğrulamanız gerekiyor.');
        }

        return $next($request);
    }
}
