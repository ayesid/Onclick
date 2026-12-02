<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoPersonaSeeder extends Seeder
{
    /**
     * Pobla los roles oficiales del sistema: Usuario (1) y Administrador (2).
     */
    public function run(): void
    {
        $now = now();
        $tipos = [
            ['id' => 1, 'tipo_persona' => 'Usuario'],
            ['id' => 2, 'tipo_persona' => 'Administrador'],
        ];

        foreach ($tipos as $tipo) {
            DB::table('tipo_personas')->updateOrInsert(
                ['id' => $tipo['id']],
                [
                    'tipo_persona' => $tipo['tipo_persona'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
