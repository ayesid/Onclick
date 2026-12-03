<?php

namespace Database\Seeders;

use App\Models\Departamento;
use App\Models\Municipio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DepartamentoMunicipioSeeder extends Seeder
{
    /**
     * Carga los 32 departamentos de Colombia (incluyendo Bogota en Cundinamarca)
     * y sus 1.104 municipios desde database/seeders/data/colombia.min.json.
     */
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/colombia.min.json');
        if (! file_exists($jsonPath)) {
            throw new RuntimeException("No se encontro el archivo de datos: {$jsonPath}");
        }

        $items = json_decode((string) file_get_contents($jsonPath), true);
        if (! is_array($items)) {
            throw new RuntimeException('El archivo colombia.min.json no tiene un formato JSON valido.');
        }

        usort($items, fn (array $a, array $b): int => strcmp($a['departamento'], $b['departamento']));

        DB::transaction(function () use ($items): void {
            foreach ($items as $depIndex => $entry) {
                $depName = trim((string) ($entry['departamento'] ?? ''));
                if ($depName === '') {
                    continue;
                }

                $depCode = str_pad((string) ($depIndex + 1), 2, '0', STR_PAD_LEFT);

                $departamento = Departamento::updateOrCreate(
                    ['nombre' => $depName],
                    ['codigo' => $depCode]
                );

                $ciudades = is_array($entry['ciudades'] ?? null) ? $entry['ciudades'] : [];
                sort($ciudades, SORT_STRING);

                foreach ($ciudades as $munIndex => $munName) {
                    $cleanMun = trim((string) $munName);
                    if ($cleanMun === '') {
                        continue;
                    }

                    $munCode = $depCode . str_pad((string) ($munIndex + 1), 3, '0', STR_PAD_LEFT);

                    Municipio::updateOrCreate(
                        [
                            'departamento_id' => $departamento->id,
                            'nombre' => $cleanMun,
                        ],
                        ['codigo' => $munCode]
                    );
                }
            }
        });
    }
}
