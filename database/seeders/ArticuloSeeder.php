<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticuloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('articulos')->insert([
            'codigo' => 'ART-001',
            'nombre' => 'Proteína Whey 1kg',
            'tipo' => 'Suplemento',
            'estado' => 'apartado',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('articulos')->insert([
            'codigo' => 'ART-002',
            'nombre' => 'Guantes de Entrenamiento',
            'tipo' => 'Accesorio',
            'estado' => 'disponible',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('articulos')->insert([
            'codigo' => 'ART-003',
            'nombre' => 'Creatina Monohidratada',
            'tipo' => 'Suplemento',
            'estado' => 'agotado',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
