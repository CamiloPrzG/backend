<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/* ================= CONTROLADOR: AUTENTICACIÓN ================= */

class AuthController extends Controller
{
    /**
     * ================= INICIAR SESIÓN (LOGIN) =================
     * Valida credenciales y devuelve un token de acceso.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'correo_electronico' => ['required', 'email'],
            'contrasena' => ['required', 'string'],
        ]);

        $user = User::where('correo_electronico', $validated['correo_electronico'])->first();

        if (!$user || !Hash::check($validated['contrasena'], $user->contrasena)) {
            return response()->json(['message' => 'Credenciales invalidas.'], 401);
        }

        if (!$user->esta_activo) {
            return response()->json(['message' => 'Usuario desactivado.'], 403);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    /**
     * ================= CERRAR SESIÓN (LOGOUT) =================
     * Invalida el token actual del usuario.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesion cerrada.']);
    }

    /**
     * ================= OBTENER USUARIO ACTUAL (ME) =================
     * Devuelve los datos del usuario autenticado.
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
