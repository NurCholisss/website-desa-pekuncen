<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            // Simpan URL yang dituju untuk redirect setelah login
            session()->put('url.intended', $request->url());
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu untuk mengakses layanan ini.');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}