<?php

namespace App\Models;

/* ================= COMPONENTE MODELO: CATEGORIA ================= */

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    /* ================= ATRIBUTOS ================= */

    protected $table = 'categorias';

    protected $fillable = [
        'nombre_categoria',
    ];

    /* ================= RELACIONES ================= */

    /**
     * Relación: Una categoría tiene muchos eventos
     */
    public function eventos()
    {
        return $this->hasMany(Evento::class, 'categoria_id');
    }
}
