<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private function generarCaptcha(): string
    {
        $a = rand(1, 9);
        $b = rand(1, 9);
        session(['captcha_resultado' => $a + $b]);
        return "$a + $b";
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('panel.index');
        }

        $captcha = $this->generarCaptcha();
        return view('auth.login', compact('captcha'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'captcha'  => 'required|numeric',
        ]);

        if ((int) $request->captcha !== (int) session('captcha_resultado')) {
            return back()->withErrors([
                'captcha' => 'El resultado del CAPTCHA es incorrecto.',
            ])->onlyInput('username');
        }

        $credenciales = $request->only('username', 'password');

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();
            session()->forget('captcha_resultado');
            return redirect()->route('panel.index');
        }

        return back()->withErrors([
            'username' => 'Credenciales incorrectas. Verifica usuario y contraseña.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}