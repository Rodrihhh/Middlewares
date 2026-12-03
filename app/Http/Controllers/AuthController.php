<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserToken;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            $userToken = UserToken::firstOrCreate(
                ['user_id' => $user->id],
                ['token' => bin2hex(random_bytes(20))]
            );

            session(['token' => $userToken->token]);

            return redirect('/panel');
        }

        return back();
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('token');
        return redirect('/');
    }
}