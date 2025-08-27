<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                \Log::info('RedirectIfAuthenticated middleware triggered', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'role' => $user->role ?? 'no_role',
                    'request_url' => $request->url(),
                    'request_method' => $request->method()
                ]);
                
                // Determine target based on role
                $target = route('public.home');
                if ($user->hasRole('admin')) {
                    $target = route('admin.dashboard');
                } elseif ($user->hasRole('user')) {
                    $target = route('customer.dashboard');
                }

                // For Inertia requests, force a hard redirect so URL değişsin
                if ($request->header('X-Inertia')) {
                    return Inertia::location($target);
                }

                return redirect()->to($target);
            }
        }

        return $next($request);
    }
}
