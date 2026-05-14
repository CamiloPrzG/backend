<?php

namespace Database\Seeders;

/* ================= COMPONENTE SEEDER PRINCIPAL ================= */

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * ================= EJECUCIÓN DE SEEDERS =================
     * Llama a todos los seeders necesarios para poblar la base de datos.
     */
    public function run(): void
    {
        /* ── Llamada a seeders individuales ── */
        $this->call([
            UsuarioSeeder::class,
            CategoriaSeeder::class,
            EventoSeeder::class,
        ]);
    }
}
