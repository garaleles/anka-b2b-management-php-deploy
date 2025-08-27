<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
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

        // Belirtilen rollerden birine sahip olup olmadığını kontrol et
        $hasRole = false;
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                $hasRole = true;
                break;
            }
        }

        if (!$hasRole) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Bu işlem için gerekli yetkiniz bulunmuyor.',
                    'error' => 'UNAUTHORIZED',
                    'required_roles' => $roles,
                    'user_role' => $user->role
                ], 403);
            }
            
            // Kullanıcıyı uygun dashboard'a yönlendir
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            } elseif ($user->hasRole('user')) {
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
