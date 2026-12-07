<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('socios')->insert([
            'clave' => 'GYM-001',
            'nombre' => 'Ana Martínez Peña',
            'telefono' => '9711002001',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('socios')->insert([
            'clave' => 'GYM-002',
            'nombre' => 'Luis Hernández Núñez',
            'telefono' => '9711002002',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('socios')->insert([
            'clave' => 'GYM-003',
            'nombre' => 'Carla Ñáñez Ruiz',
            'telefono' => '9711002003',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
