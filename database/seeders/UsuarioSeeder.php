<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/* ==========================================================
   CLASS: UsuarioSeeder
   DESCRIPTION: Clase encargada de poblar la tabla de usuarios.
   ========================================================== */
class UsuarioSeeder extends Seeder
{
    /**
     * ==========================================================
     * METHOD: run
     * DESCRIPTION: Ejecuta la inserción de usuarios iniciales.
     * ==========================================================
     */
    public function run(): void
    {
        /* ── Inserción de usuarios iniciales ── */
        User::firstOrCreate(
            ['correo_electronico' => 'admin@almanatura.com'],
            [
                'nombre' => 'Admin',
                'apellido' => 'AlmaNatura',
                'contrasena' => bcrypt('admin1234'),
                'rol' => 'administrador',
                'esta_activo' => true,
            ]
        );
    }
}
