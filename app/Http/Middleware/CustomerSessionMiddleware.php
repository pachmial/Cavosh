<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CustomerSessionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('is_customer')) {
            return redirect()->route('login')->with('error', 'Silakan masukkan nama dan nomor meja Anda terlebih dahulu.');
        }
        return $next($request);
    }
}
