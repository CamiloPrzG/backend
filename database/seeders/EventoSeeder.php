<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Evento;
use App\Models\User;
use Illuminate\Database\Seeder;

/* ==========================================================================
   CLASS: EventoSeeder
   ========================================================================== */

class EventoSeeder extends Seeder
{
    /**
     * ======================================================================
     * METHOD: run
     * ======================================================================
     * Puebla la base de datos con eventos culturales de ejemplo.
     */
    public function run(): void
    {
        /* ── Obtención de relaciones necesarias ── */
        $usuario = User::where('correo_electronico', 'admin@almanatura.com')->first();
        $juan = User::where('correo_electronico', 'juan.perez@almanatura.com')->first();
        $maria = User::where('correo_electronico', 'maria.gonzalez@almanatura.com')->first();

        // Obtenemos categorías por nombre para asignarlas correctamente
        $categorias = Categoria::all()->keyBy('nombre_categoria');

        if (!$usuario || $categorias->isEmpty()) {
            return;
        }

        /* ── Definición de datos de prueba (Eventos Culturales) ── */
        $eventos = [
            [
                'titulo'          => 'La Furia del Libro 2026',
                'descripcion'     => 'El festival literario y feria de editoriales independientes más importante de Chile regresa al Centro Cultural Estación Mapocho. Durante cuatro días, más de 200 sellos editoriales independientes de Chile y Latinoamérica presentan sus novedades, con charlas de autores, lecturas, debates y actividades para toda la familia. Entrada liberada.',
                'fecha'           => '2026-05-28',
                'hora'            => '10:00',
                'estado'          => 'publicado',
                'localidad_texto' => 'Estación Mapocho, Santiago Centro, Región Metropolitana',
                'imagen_url'      => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=900&auto=format&fit=crop',
                'mapa_url'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3329.559153513734!2d-70.66496202376747!3d-33.43447557340812!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c594e92a9d69%3A0x74a5a0cf29fa00ce!2sEstaci%C3%B3n+Mapocho!5e0!3m2!1ses!2scl!4v1715000000000',
                'vistas'          => 25,
                'asistencia_real' => null,
                'categoria_id'    => $categorias->get('Tradiciones')?->id ?? $categorias->first()->id,
                'usuario_id'      => $usuario->id,
            ],
            [
                'titulo'          => 'Día de los Patrimonios 2026',
                'descripcion'     => 'La celebración nacional del Día de los Patrimonios abre gratuitamente museos, monumentos, archivos, sitios arqueológicos y edificios históricos en toda la Región Metropolitana. Recorridos guiados, música en vivo, talleres artesanales y experiencias familiares en más de 80 puntos de la capital. Una oportunidad única para conocer la historia y cultura de Chile.',
                'fecha'           => '2026-05-30',
                'hora'            => '10:00',
                'estado'          => 'publicado',
                'localidad_texto' => 'Múltiples sedes, Santiago, Región Metropolitana',
                'imagen_url'      => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=900&auto=format&fit=crop',
                'mapa_url'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3329.6936397043766!2d-70.65394782376826!3d-33.44267657340893!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c59a8c1f1f1f%3A0x1f1f1f1f1f1f1f1f!2sPalacio+de+La+Moneda!5e0!3m2!1ses!2scl!4v1715000000001',
                'vistas'          => 84,
                'asistencia_real' => null,
                'categoria_id'    => $categorias->get('Tradiciones')?->id ?? $categorias->first()->id,
                'usuario_id'      => $usuario->id,
            ],
            [
                'titulo'          => 'Pedropiedra: 10 Años de "Ocho" en Matucana 100',
                'descripcion'     => 'El músico chileno Pedropiedra celebra el décimo aniversario de su aclamado álbum "Ocho" con un concierto especial en el icónico Matucana 100. Una noche de fusión entre cumbia, electrónica y pop en vivo, con invitados sorpresa. El evento incluye una muestra fotográfica retrospectiva de la carrera del artista en los pasillos del recinto cultural.',
                'fecha'           => '2026-05-16',
                'hora'            => '21:00',
                'estado'          => 'publicado',
                'localidad_texto' => 'Matucana 100, Barrio Yungay, Santiago, Región Metropolitana',
                'imagen_url'      => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=900&auto=format&fit=crop',
                'mapa_url'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3329.769378804878!2d-70.68894002376873!3d-33.44092857340873!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c4d4bfb3e3e3%3A0xe3e3e3e3e3e3e3e3!2sMatucana+100!5e0!3m2!1ses!2scl!4v1715000000002',
                'vistas'          => 44,
                'asistencia_real' => null,
                'categoria_id'    => $categorias->get('Musica')?->id ?? $categorias->first()->id,
                'usuario_id'      => $usuario->id,
            ],
            [
                'titulo'          => 'Mercado París Londres: Feria de Antigüedades y Gastronomía',
                'descripcion'     => 'El tradicional Mercado París Londres vuelve al corazón del barrio histórico de Santiago con más de 100 expositores entre anticuarios, artesanos y productores locales. Dos días de feria al aire libre con música en vivo, gastronomía típica chilena, libros de segunda mano y objetos de colección únicos. Entrada libre para toda la familia.',
                'fecha'           => '2026-05-23',
                'hora'            => '11:00',
                'estado'          => 'publicado',
                'localidad_texto' => 'Barrio París-Londres, Santiago Centro, Región Metropolitana',
                'imagen_url'      => 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=900&auto=format&fit=crop',
                'mapa_url'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3329.8214!2d-70.64912!3d-33.44885!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c59d2b8a35c6%3A0xd4d4d4d4d4d4d4d4!2sCalle+Par%C3%ADs%2C+Santiago!5e0!3m2!1ses!2scl!4v1715000000003',
                'vistas'          => 69,
                'asistencia_real' => null,
                'categoria_id'    => $categorias->get('Gastronomia')?->id ?? $categorias->first()->id,
                'usuario_id'      => $usuario->id,
            ],
            [
                'titulo'          => 'Festival de la Greda de Pomaire',
                'descripcion'     => 'Una de las ferias artesanales más tradicionales de la Región Metropolitana. Exposición de alfarería en greda, talleres de modelado en vivo para niños y adultos, muestras folclóricas folclóricas y la mejor comida típica chilena de la zona en un entorno campesino.',
                'fecha'           => '2026-07-04',
                'hora'            => '11:00',
                'estado'          => 'pendiente',
                'localidad_texto' => 'Pomaire, Melipilla, Región Metropolitana',
                'imagen_url'      => 'https://images.unsplash.com/photo-1595273670150-bd0c3c392e46?w=900&auto=format&fit=crop',
                'mapa_url'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.5137!2d-71.164962!3d-33.634475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c594e%3A0x2a9d69!2sPomaire',
                'vistas'          => 0,
                'asistencia_real' => null,
                'categoria_id'    => $categorias->get('Tradiciones')?->id ?? $categorias->first()->id,
                'usuario_id'      => $juan?->id ?? $usuario->id,
            ],
            [
                'titulo'          => 'Encuentro de Cantores a lo Poeta en Pirque',
                'descripcion'     => 'El tradicional encuentro anual de canto a lo divino y a lo humano en la comuna de Pirque. Participación de destacados poetas populares y cantores populares que rescatan esta valiosa tradición musical campesina del Chile rural.',
                'fecha'           => '2026-07-11',
                'hora'            => '18:00',
                'estado'          => 'pendiente',
                'localidad_texto' => 'Pueblo de Artesanos, Pirque, Región Metropolitana',
                'imagen_url'      => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?w=900&auto=format&fit=crop',
                'mapa_url'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3321.4312!2d-70.584962!3d-33.734475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c594e%3A0xe3e3e3!2sPirque',
                'vistas'          => 0,
                'asistencia_real' => null,
                'categoria_id'    => $categorias->get('Musica')?->id ?? $categorias->first()->id,
                'usuario_id'      => $maria?->id ?? $usuario->id,
            ],
        ];

        /* ── Inserción de datos en la base de datos ── */
        foreach ($eventos as $data) {
            $userId = $data['usuario_id'];
            unset($data['usuario_id']);
            Evento::firstOrCreate(
                ['titulo' => $data['titulo']],
                array_merge($data, [
                    'usuario_id' => $userId,
                ])
            );
        }
    }
}
