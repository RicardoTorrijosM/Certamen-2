<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!$token = auth('api')->attempt($credenciales)) {
            return response()->json(['error' => 'Credenciales no autorizadas'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ]);
    }

    public function me()
    {
        return response()->json(auth('api')->user());
    }

    public function logout()
    {
        auth('api')->logout();
        return response()->json(['mensaje' => 'Sesión API cerrada correctamente']);
    }
}