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
        $this->call([
            TipoPersonaSeeder::class,
            DepartamentoMunicipioSeeder::class,
            CentroDeportivoSeeder::class,
            UserSeeder::class,
        ]);
    }
}
