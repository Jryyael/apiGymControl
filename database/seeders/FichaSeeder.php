<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FichaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('fichas')->insert([
            'socio_id' => 1,
            'peso' => '62 kg',
            'estatura' => '1.65 m',
            'observaciones' => 'Objetivo: tonificación y resistencia cardiovascular',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('fichas')->insert([
            'socio_id' => 2,
            'peso' => '78 kg',
            'estatura' => '1.76 m',
            'observaciones' => 'Rutina de hipertrofia 4 días por semana',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('fichas')->insert([
            'socio_id' => 3,
            'peso' => '58 kg',
            'estatura' => '1.62 m',
            'observaciones' => 'Sin lesiones previas, nivel intermedio',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
