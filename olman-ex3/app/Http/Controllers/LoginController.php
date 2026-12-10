<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('inicio');
        }
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'name'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($datos)) {
            $request->session()->regenerate();
            return redirect()->intended(route('inicio'));
        }

        return back()->withErrors([
            'name' => 'Nombre de usuario o contraseña incorrectos.',
        ])->onlyInput('name');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}