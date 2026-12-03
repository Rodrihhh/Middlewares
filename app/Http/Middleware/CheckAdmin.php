<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserToken;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionToken = session('token');
        $userToken = UserToken::where('token', $sessionToken)->first();

        if (!$userToken || !$userToken->user || !$userToken->user->is_admin) {[cite: 1, 3]
            abort(403);[cite: 1, 3]
        }

        return $next($request);
    }
}