<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnuncioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('anuncios')->insert([
            'titulo' => 'Horario de entrenamiento',
            'texto' => 'El gimnasio abre de lunes a sábado de 6:00 a 22:00 horas.',
            'fecha' => '2026-10-05',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('anuncios')->insert([
            'titulo' => 'Clase especial de funcional',
            'texto' => 'Este viernes habrá sesión grupal de entrenamiento funcional a las 18:00.',
            'fecha' => '2026-10-06',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('anuncios')->insert([
            'titulo' => 'Renovación de suplementos',
            'texto' => 'Ya está disponible el nuevo lote de suplementos y accesorios en recepción.',
            'fecha' => '2026-10-08',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
