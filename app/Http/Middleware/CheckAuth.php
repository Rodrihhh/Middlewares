<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('token')) {[cite: 3]
            return redirect('/login');[cite: 3]
        }

        return $next($request);
    }
}