<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiAuthController extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate([
            'usuario' => 'required|string',
            'contrasena' => 'required|string',
        ]);

        $credenciales = [
            'name' => $datos['usuario'],
            'password' => $datos['contrasena'],
        ];

        $token = Auth::guard('api')->attempt($credenciales);

        if (!$token) {
            return response()->json([
                'mensaje' => 'Usuario o contraseña incorrectos'
            ], 401);
        }

        return response()->json([
            'mensaje' => 'Inicio de sesion exitoso',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ], 200);
    }

    public function usuario()
    {
        return response()->json([
            'mensaje' => 'Usuario autenticado correctamente',
            'usuario' => Auth::guard('api')->user(),
        ], 200);
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'mensaje' => 'Sesion cerrada correctamente'
        ], 200);
    }
}