<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/* ================= CONTROLADOR: CONTACTO ================= */

class ContactoController extends Controller
{
    /**
     * ================= ENVIAR MENSAJE (STORE) =================
     * Valida y registra un mensaje de contacto enviado desde el frontend.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email'],
            'mensaje' => ['required', 'string', 'max:1000'],
        ]);

        Log::info('Contacto recibido', $validated);

        return response()->json([
            'message' => 'Mensaje enviado. Te responderemos pronto.',
        ]);
    }
}
