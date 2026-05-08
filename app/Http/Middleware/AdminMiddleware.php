<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // PENGECEKAN 1: Apakah user sudah login?
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum login. Silakan login terlebih dahulu.'
            ], 401);  // 401 = Unauthorized
        }
        
        // PENGECEKAN 2: Apakah user adalah ADMIN?
        if (!auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda bukan admin! Hanya admin yang bisa mengakses halaman ini.'
            ], 403);  // 403 = Forbidden
        }
        
        // Jika lolos kedua pengecekan, lanjutkan ke controller
        return $next($request);
    }
}
