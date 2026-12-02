<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Silakan login terlebih dahulu untuk mengakses halaman ini.',
            ]);
        }

        $userRole = Auth::user()->role;

        // Normalisasi 'courier' dan 'courrier' agar keduanya kompatibel
        $normalizedUserRole = $userRole === 'courier' ? 'courrier' : $userRole;
        $normalizedAllowed = array_map(
            fn ($r) => $r === 'courier' ? 'courrier' : $r,
            $roles
        );

        if (!in_array($normalizedUserRole, $normalizedAllowed, true)) {
            abort(403, 'Akses ditolak: halaman ini tidak sesuai dengan role akun Anda.');
        }

        return $next($request);
    }
}
