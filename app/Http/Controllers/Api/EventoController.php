<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/* ================= CONTROLADOR: EVENTO ================= */

class EventoController extends Controller
{
    /**
     * ================= OBTENER EVENTOS (INDEX) =================
     * Devuelve una lista de eventos según el rol del usuario autenticado.
     */
    public function index()
    {
        $user = request()->user();

        if (!$user) {
            return response()->json(
                Evento::query()->where('estado', 'publicado')->latest()->get()
            );
        }

        if ($user->rol === 'administrador') {
            return response()->json(Evento::query()->latest()->get());
        }

        return response()->json(
            Evento::query()->where('usuario_id', $user->id)->latest()->get()
        );
    }

    /**
     * ================= CREAR EVENTO (STORE) =================
     * Permite a un agente o administrador crear un nuevo evento.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autorizado.'], 401);
        }

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'imagen_url' => ['required', 'string', 'max:255'],
            'mapa_url' => ['required', 'string', 'max:255'],
            'localidad_texto' => ['required', 'string', 'max:255'],
            'vistas' => ['nullable', 'integer', 'min:0'],
            'asistencia_real' => ['nullable', 'integer', 'min:0'],
            'estado' => ['nullable', 'in:pendiente,publicado,rechazado'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        $validated['usuario_id'] = $user->id;

        if ($user->rol !== 'administrador') {
            $validated['estado'] = 'pendiente';
        }

        $evento = Evento::create($validated);

        return response()->json($evento, 201);
    }

    /**
     * ================= OBTENER UN EVENTO (SHOW) =================
     * Devuelve los detalles de un evento específico si el usuario tiene permisos.
     */
    public function show(string $id)
    {
        $evento = Evento::findOrFail($id);
        $user = request()->user();

        if (!$user && $evento->estado !== 'publicado') {
            return response()->json(['message' => 'No encontrado.'], 404);
        }

        if ($user && $user->rol !== 'administrador' && $evento->usuario_id !== $user->id && $evento->estado !== 'publicado') {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        return response()->json($evento);
    }

    /**
     * ================= ACTUALIZAR EVENTO (UPDATE) =================
     * Modifica los datos de un evento existente.
     */
    public function update(Request $request, string $id)
    {
        $evento = Evento::findOrFail($id);
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autorizado.'], 401);
        }

        if ($user->rol !== 'administrador' && $evento->usuario_id !== $user->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'titulo' => ['sometimes', 'string', 'max:255'],
            'descripcion' => ['sometimes', 'string'],
            'fecha' => ['sometimes', 'date'],
            'hora' => ['sometimes', 'date_format:H:i'],
            'imagen_url' => ['sometimes', 'string', 'max:255'],
            'mapa_url' => ['sometimes', 'string', 'max:255'],
            'localidad_texto' => ['sometimes', 'string', 'max:255'],
            'vistas' => ['sometimes', 'integer', 'min:0'],
            'asistencia_real' => ['nullable', 'integer', 'min:0'],
            'estado' => ['sometimes', Rule::in(['pendiente', 'publicado', 'rechazado'])],
            'categoria_id' => ['sometimes', 'exists:categorias,id'],
        ]);

        if ($user->rol !== 'administrador') {
            unset($validated['estado']);
        }

        $evento->fill($validated);
        $evento->save();

        return response()->json($evento);
    }

    /**
     * ================= ELIMINAR EVENTO (DESTROY) =================
     * Borra un evento de la base de datos si el usuario tiene permisos.
     */
    public function destroy(string $id)
    {
        $evento = Evento::findOrFail($id);
        $user = request()->user();

        if (!$user) {
            return response()->json(['message' => 'No autorizado.'], 401);
        }

        if ($user->rol !== 'administrador' && $evento->usuario_id !== $user->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }
        $evento->delete();

        return response()->json(['message' => 'Evento eliminado.']);
    }
}
