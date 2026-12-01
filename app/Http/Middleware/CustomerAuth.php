<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Memastikan pelanggan sudah login (guard "customer"), terpisah dari login admin
class CustomerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->guest(route('shop.login'))
                ->with('error', 'Silakan masuk atau daftar dulu untuk memesan.');
        }

        return $next($request);
    }
}
