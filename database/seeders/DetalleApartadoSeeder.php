<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetalleApartadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('detalle_apartados')->insert([
            'apartado_id' => 1,
            'articulo_id' => 1,
            'fecha_entrega_real' => null,
            'observaciones' => 'Apartado en recepción',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('detalle_apartados')->insert([
            'apartado_id' => 2,
            'articulo_id' => 2,
            'fecha_entrega_real' => '2026-09-24',
            'observaciones' => 'Entregado a tiempo',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('detalle_apartados')->insert([
            'apartado_id' => 3,
            'articulo_id' => 2,
            'fecha_entrega_real' => '2026-09-15',
            'observaciones' => 'Entregado con retraso',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
