<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')
                ->with('info', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        }

        if (! $request->user()->isAdmin()) {
            return redirect()->route('shop.home')
                ->with('error', 'Akses ditolak. Halaman ini khusus untuk Administrator Ailaa Shop.');
        }

        return $next($request);
    }
}
