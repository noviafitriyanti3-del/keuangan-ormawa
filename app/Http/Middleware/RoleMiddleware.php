<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan pengguna sudah login.
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Pastikan akun masih aktif.
        if (!(bool) $request->user()->status_aktif) {
            auth()->logout();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun Anda tidak aktif. Silakan hubungi Admin.',
                ]);
        }

        // Periksa hak akses berdasarkan role.
        if (!in_array($request->user()->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
