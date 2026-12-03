<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserToken;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionToken = session('token');
        $userToken = UserToken::where('token', $sessionToken)->first();

        if (!$userToken || !$userToken->user || $userToken->user->age < 18) {[cite: 3]
            return redirect('/panel')->with('error', 'Acceso denegado: Debes ser mayor de edad');[cite: 3]
        }

        return $next($request);
    }
}