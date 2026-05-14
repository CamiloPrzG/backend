<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/* ================= CONTROLADOR: AGENTE ================= */

class AgenteController extends Controller
{
    /**
     * ================= OBTENER AGENTES (INDEX) =================
     * Devuelve la lista de todos los usuarios con rol de agente.
     */
    public function index()
    {
        return response()->json(User::where('rol', 'agente')->orderBy('nombre')->get());
    }

    /**
     * ================= CREAR AGENTE (STORE) =================
     * Crea un nuevo usuario con el rol de agente.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'correo_electronico' => ['required', 'email', 'unique:usuarios,correo_electronico'],
            'contrasena' => ['required', 'string', 'min:6'],
            'esta_activo' => ['boolean'],
        ]);

        $agente = User::create([
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'correo_electronico' => $validated['correo_electronico'],
            'contrasena' => Hash::make($validated['contrasena']),
            'rol' => 'agente',
            'esta_activo' => $validated['esta_activo'] ?? true,
        ]);

        return response()->json($agente, 201);
    }

    /**
     * ================= OBTENER UN AGENTE (SHOW) =================
     * Devuelve los datos de un agente específico.
     */
    public function show(User $agente)
    {
        if ($agente->rol !== 'agente') {
            return response()->json(['message' => 'Agente no encontrado.'], 404);
        }

        return response()->json($agente);
    }

    /**
     * ================= ACTUALIZAR AGENTE (UPDATE) =================
     * Modifica los datos o estado de un agente.
     */
    public function update(Request $request, User $agente)
    {
        if ($agente->rol !== 'agente') {
            return response()->json(['message' => 'Agente no encontrado.'], 404);
        }

        $validated = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:100'],
            'apellido' => ['sometimes', 'string', 'max:100'],
            'correo_electronico' => [
                'sometimes',
                'email',
                Rule::unique('usuarios', 'correo_electronico')->ignore($agente->id),
            ],
            'contrasena' => ['sometimes', 'string', 'min:6'],
            'esta_activo' => ['sometimes', 'boolean'],
        ]);

        if (isset($validated['contrasena'])) {
            $validated['contrasena'] = Hash::make($validated['contrasena']);
        }

        $agente->update($validated);

        return response()->json($agente);
    }

    /**
     * ================= ELIMINAR AGENTE (DESTROY) =================
     * Borra un agente de la base de datos.
     */
    public function destroy(User $agente)
    {
        if ($agente->rol !== 'agente') {
            return response()->json(['message' => 'Agente no encontrado.'], 404);
        }

        $agente->delete();

        return response()->json(['message' => 'Agente eliminado.']);
    }
}
