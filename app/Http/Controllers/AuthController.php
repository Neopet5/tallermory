<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if (Auth::attempt($credentials)) {

            $user = auth()->user();

            if (in_array($user->role, ['administrador', 'cajero', 'joyero'])) {
                return redirect()->route('home');
            }

            return redirect()->route('dashboard'); // fallback
        }

        return back()->with('error','Credenciales incorrectas');
    }
}