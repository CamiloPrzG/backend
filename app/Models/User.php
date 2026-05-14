<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

/* ================= COMPONENTE MODELO: USER ================= */

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /* ================= ATRIBUTOS ================= */

    protected $table = 'usuarios';

    /**
     * Atributos asignables en masa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellido',
        'correo_electronico',
        'contrasena',
        'rol',
        'esta_activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
    ];

    /**
     * Casteo de tipos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'esta_activo' => 'boolean',
        ];
    }

    /* ================= RELACIONES Y MÉTODOS DE AUTENTICACIÓN ================= */

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    /**
     * Relación: Un usuario tiene muchos eventos creados
     */
    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class, 'usuario_id');
    }
}
