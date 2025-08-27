<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // İlk olarak kullanıcının giriş yapmış olması gerekiyor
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

        // Admin rolü kontrolü
        if (!$user || !$user->hasRole('admin')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Bu işlem için admin yetkisi gereklidir.',
                    'error' => 'UNAUTHORIZED'
                ], 403);
            }
            
            // Web istekleri için müşteri dashboard'a yönlendir
            if ($user && $user->hasRole('user')) {
                return redirect()->route('customer.dashboard')
                    ->with('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            }
            
            // Bilinmeyen role için login'e yönlendir
            return redirect()->route('login')
                ->with('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
        }

        return $next($request);
    }
}
