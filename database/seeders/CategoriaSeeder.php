<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

/* ==========================================================================
   CLASS: CategoriaSeeder
   ========================================================================== */
class CategoriaSeeder extends Seeder
{
    /**
     * ================= EJECUCIÓN DEL SEEDER =================
     * Puebla la base de datos con las categorías iniciales.
     */
    public function run(): void
    {
        /* ── Definición de categorías ── */
        $categorias = [
            'Tradiciones',
            'Artesania',
            'Musica',
            'Gastronomia',
        ];

        /* ── Inserción de categorías ── */
        foreach ($categorias as $nombre) {
            Categoria::firstOrCreate(['nombre_categoria' => $nombre]);
        }
    }
}
