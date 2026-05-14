<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;

/* ================= CONTROLADOR: CATÁLOGO ================= */

class CatalogoController extends Controller
{
    /**
     * ================= OBTENER CATEGORÍAS =================
     * Devuelve la lista de todas las categorías disponibles para eventos.
     */
    public function categorias()
    {
        return response()->json(Categoria::orderBy('nombre_categoria')->get());
    }
}
