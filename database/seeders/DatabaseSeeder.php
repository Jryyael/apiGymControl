<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AnuncioSeeder::class);
        $this->call(SocioSeeder::class);
        $this->call(FichaSeeder::class);
        $this->call(ArticuloSeeder::class);
        $this->call(ApartadoSeeder::class);
        $this->call(DetalleApartadoSeeder::class);
    }
}
