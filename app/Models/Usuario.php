<?php

namespace App\Models;

/* ================= COMPONENTE MODELO: USUARIO (AGENTE) ================= */

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    /* ================= ATRIBUTOS ================= */

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo_electronico',
        'contrasena',
        'rol',
        'esta_activo',
    ];

    protected $hidden = [
        'contrasena',
    ];

    /* ================= CASTEO DE TIPOS ================= */

    protected $casts = [
        'esta_activo' => 'boolean',
    ];

    /* ================= RELACIONES ================= */

    /**
     * Relación: Un usuario tiene muchos eventos creados
     */
    public function eventos()
    {
        return $this->hasMany(Evento::class, 'usuario_id');
    }
}
