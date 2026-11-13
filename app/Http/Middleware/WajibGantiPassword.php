<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->wajib_ganti) {
            return response()->json([
                'pesan' => 'Anda harus mengganti password terlebih dahulu.',
            ], 403);
        }

        return $next($request);
    }
}
