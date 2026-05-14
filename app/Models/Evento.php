<?php

namespace App\Models;

/* ================= COMPONENTE MODELO: EVENTO ================= */

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    /* ================= ATRIBUTOS ================= */

    protected $table = 'eventos';

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha',
        'hora',
        'imagen_url',
        'mapa_url',
        'localidad_texto',
        'vistas',
        'asistencia_real',
        'estado',
        'usuario_id',
        'categoria_id',
    ];

    /* ================= CASTEO DE TIPOS ================= */

    protected $casts = [
        'fecha' => 'date',
        'vistas' => 'integer',
        'asistencia_real' => 'integer',
    ];

    /* ================= RELACIONES ================= */

    /**
     * Relación: Un evento pertenece a un usuario (autor/creador)
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Relación: Un evento pertenece a una categoría
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
