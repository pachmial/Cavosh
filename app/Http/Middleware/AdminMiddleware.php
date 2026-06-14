<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('is_admin')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login sebagai admin.');
        }
        return $next($request);
    }
}
