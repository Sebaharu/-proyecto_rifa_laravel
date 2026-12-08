<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function mostrarLogin(Request $request)
    {
        $numero1 = random_int(1, 10);
        $numero2 = random_int(1, 10);

        $request->session()->put(
            'resultado_captcha',
            $numero1 + $numero2
        );

        return view('login', compact('numero1', 'numero2'));
    }

    public function login(Request $request)
    {
        $resultado = $request->session()->pull(
            'resultado_captcha'
        );

        $datos = $request->validate([
            'usuario' => 'required|string',
            'contrasena' => 'required|string',
            'captcha' => 'required|integer',
        ]);

        if (
            $resultado === null ||
            (int) $datos['captcha'] !== $resultado
        ) {
            return redirect()->route('login')
                ->with('error', 'CAPTCHA incorrecto.');
        }

        if (Auth::attempt([
            'name' => $datos['usuario'],
            'password' => $datos['contrasena'],
        ])) {
            $request->session()->regenerate();

            return redirect()->route('panel');
        }

        return redirect()->route('login')
            ->with('error', 'Usuario o contraseña incorrectos.');
    }

    public function salir(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}