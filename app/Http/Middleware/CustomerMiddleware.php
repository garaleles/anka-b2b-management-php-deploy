<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CustomerMiddleware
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

        // Customer rolü kontrolü
        if (!$user || !$user->hasRole('user')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Bu işlem için müşteri yetkisi gereklidir.',
                    'error' => 'UNAUTHORIZED'
                ], 403);
            }
            
            // Web istekleri için admin dashboard'a yönlendir
            if ($user && $user->hasRole('admin')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            }
            
            // Bilinmeyen role için login'e yönlendir
            return redirect()->route('login')
                ->with('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
        }

        return $next($request);
    }
}
