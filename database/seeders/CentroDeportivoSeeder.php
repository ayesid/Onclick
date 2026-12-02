<?php

namespace Database\Seeders;

use App\Models\Cancha;
use App\Models\CentroDeportivo;
use App\Models\Departamento;
use App\Models\Municipio;
use Illuminate\Database\Seeder;

class CentroDeportivoSeeder extends Seeder
{
    /**
     * Inserta las 4 sedes oficiales con sus municipios y canchas iniciales.
     */
    public function run(): void
    {
        $sedes = [
            [
                'nombre' => 'Estadio Olímpico Pascual Guerrero',
                'ciudad' => 'Cali',
                'departamento' => 'Valle del Cauca',
                'direccion' => 'Calle 5 # 34-00, Barrio San Fernando, Cali',
                'telefono' => '6025550101',
                'numero_canchas' => 4,
                'imagen' => 'estadio1.webp',
                'descripcion' => 'Sede oficial en Cali con canchas sintéticas profesionales e iluminación LED.',
                'parqueadero' => 'si',
                'canchas' => [
                    ['nombre' => 'Cancha San Fernando F5', 'precio' => 85000, 'imagen' => 'can1.jpg', 'descripcion' => 'Cancha sintética Fútbol 5 con grama FIFA Quality.'],
                    ['nombre' => 'Cancha Olímpica F7', 'precio' => 130000, 'imagen' => 'can2.jpg', 'descripcion' => 'Cancha sintética Fútbol 7 con gradería cubierta.'],
                ],
            ],
            [
                'nombre' => 'Estadio Ciro López',
                'ciudad' => 'Popayán',
                'departamento' => 'Cauca',
                'direccion' => 'Carrera 9 # 18N-45, Popayán',
                'telefono' => '6028200202',
                'numero_canchas' => 3,
                'imagen' => 'CuboCd.png',
                'descripcion' => 'Complejo deportivo en Popayán ideal para torneos locales y partidos entre amigos.',
                'parqueadero' => 'si',
                'canchas' => [
                    ['nombre' => 'Cancha Ciudad Blanca F5', 'precio' => 70000, 'imagen' => 'cubo1.webp', 'descripcion' => 'Fútbol 5 con malla perimetral e iluminación nocturna.'],
                    ['nombre' => 'Cancha Cauca Central F7', 'precio' => 110000, 'imagen' => 'cubo3.jpg', 'descripcion' => 'Fútbol 7 de alto rendimiento en Popayán.'],
                ],
            ],
            [
                'nombre' => 'Estadio Nemesio Camacho El Campín',
                'ciudad' => 'Bogotá',
                'departamento' => 'Cundinamarca',
                'direccion' => 'Carrera 30 # 57-60, Teusaquillo, Bogotá',
                'telefono' => '6016000303',
                'numero_canchas' => 5,
                'imagen' => 'monumenatlCD.jpg',
                'descripcion' => 'Sede capitalina en Bogotá con múltiples campos sintéticos y zonas de hidratación.',
                'parqueadero' => 'si',
                'canchas' => [
                    ['nombre' => 'Cancha El Campín Norte F5', 'precio' => 95000, 'imagen' => 'monumenta 1.jpg', 'descripcion' => 'Cancha sintética Fútbol 5 con camerinos privados.'],
                    ['nombre' => 'Cancha Capital F11', 'precio' => 210000, 'imagen' => 'monumental2.jpg', 'descripcion' => 'Campo sintético reglamentario Fútbol 11.'],
                ],
            ],
            [
                'nombre' => 'Estadio Atanasio Girardot',
                'ciudad' => 'Medellín',
                'departamento' => 'Antioquia',
                'direccion' => 'Carrera 74 # 48-01, Laureles, Medellín',
                'telefono' => '6044440404',
                'numero_canchas' => 4,
                'imagen' => 'macabiCD.jpg',
                'descripcion' => 'Sede en Medellín equipada con grama sintética de última generación.',
                'parqueadero' => 'si',
                'canchas' => [
                    ['nombre' => 'Cancha Atanasio Sur F5', 'precio' => 90000, 'imagen' => 'macabi1.png', 'descripcion' => 'Cancha sintética Fútbol 5 con excelente drenaje.'],
                    ['nombre' => 'Cancha Laureles F7', 'precio' => 140000, 'imagen' => 'macabi2.png', 'descripcion' => 'Cancha Fútbol 7 con cronómetro electrónico.'],
                ],
            ],
        ];

        foreach ($sedes as $sedeData) {
            $departamento = Departamento::firstOrCreate(
                ['nombre' => $sedeData['departamento']],
                ['codigo' => '99']
            );

            $municipio = Municipio::firstOrCreate(
                [
                    'nombre' => $sedeData['ciudad'],
                    'departamento_id' => $departamento->id,
                ],
                ['codigo' => '99001']
            );

            $centro = CentroDeportivo::firstOrCreate(
                ['direccion' => $sedeData['direccion']],
                [
                    'nombre' => $sedeData['nombre'],
                    'telefono' => $sedeData['telefono'],
                    'numero_canchas' => $sedeData['numero_canchas'],
                    'imagen' => $sedeData['imagen'],
                    'descripcion' => $sedeData['descripcion'],
                    'parqueadero' => $sedeData['parqueadero'],
                    'municipio_id' => $municipio->id,
                    'activo' => true,
                ]
            );

            foreach ($sedeData['canchas'] as $canchaData) {
                Cancha::firstOrCreate(
                    [
                        'centro_deportivo_id' => $centro->id,
                        'nombre' => $canchaData['nombre'],
                    ],
                    [
                        'precio' => $canchaData['precio'],
                        'imagen' => $canchaData['imagen'],
                        'descripcion' => $canchaData['descripcion'],
                        'activo' => true,
                    ]
                );
            }
        }
    }
}
