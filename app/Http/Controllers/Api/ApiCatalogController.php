<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\CentroDeportivo;
use App\Services\ReservaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiCatalogController extends Controller
{
    public function __construct(
        private readonly ReservaService $reservaService
    ) {
    }

    public function centrosDeportivos(Request $request): JsonResponse
    {
        $query = CentroDeportivo::with('municipio.departamento')->orderBy('nombre');

        if (! ($request->user()?->isAdministrador() && $request->boolean('include_inactive'))) {
            $query->where('activo', true);
        }

        if ($request->filled('ciudad')) {
            $ciudad = $request->string('ciudad')->toString();
            $query->whereHas('municipio', fn ($q) => $q->where('nombre', $ciudad));
        }

        if ($request->filled('municipio_id')) {
            $query->where('municipio_id', $request->integer('municipio_id'));
        }

        $centros = $query->get()->map(fn (CentroDeportivo $centro): array => [
            'id' => $centro->id,
            'nombre' => $centro->nombre,
            'direccion' => $centro->direccion,
            'telefono' => $centro->telefono,
            'numero_canchas' => $centro->numero_canchas,
            'descripcion' => $centro->descripcion,
            'parqueadero' => $centro->parqueadero,
            'municipio_id' => $centro->municipio_id,
            'ciudad' => $centro->municipio?->nombre,
            'departamento' => $centro->municipio?->departamento?->nombre,
            'imagen_url' => $centro->imagen ? asset('img/'.$centro->imagen) : null,
            'activo' => (bool) $centro->activo,
        ]);

        return response()->json(['data' => $centros]);
    }

    public function canchas(Request $request): JsonResponse
    {
        $query = Cancha::with('centroDeportivo.municipio')->orderBy('nombre');

        if (! ($request->user()?->isAdministrador() && $request->boolean('include_inactive'))) {
            $query->where('activo', true)
                ->whereHas('centroDeportivo', fn ($q) => $q->where('activo', true));
        }

        if ($request->filled('centro_deportivo_id')) {
            $query->where('centro_deportivo_id', $request->integer('centro_deportivo_id'));
        }

        if ($request->filled('ciudad')) {
            $ciudad = $request->string('ciudad')->toString();
            $query->whereHas('centroDeportivo.municipio', fn ($q) => $q->where('nombre', $ciudad));
        }

        $canchas = $query->get()->map(fn (Cancha $cancha): array => [
            'id' => $cancha->id,
            'centro_deportivo_id' => $cancha->centro_deportivo_id,
            'sede' => $cancha->centroDeportivo?->nombre,
            'ciudad' => $cancha->centroDeportivo?->municipio?->nombre,
            'nombre' => $cancha->nombre,
            'precio' => (int) $cancha->precio,
            'descripcion' => $cancha->descripcion,
            'imagen_url' => $cancha->imagen ? asset('img/'.$cancha->imagen) : null,
            'activo' => (bool) $cancha->activo,
        ]);

        return response()->json(['data' => $canchas]);
    }

    public function disponibilidad(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'fecha' => ['nullable', 'date'],
            'duracion' => ['nullable', 'integer', 'min:1', 'max:6'],
        ]);

        $fecha = $validated['fecha'] ?? today()->toDateString();
        $duracion = (int) ($validated['duracion'] ?? 1);
        $data = $this->reservaService->getDailySlots($id, $fecha, $duracion);

        return response()->json([
            'cancha_id' => $data['cancha']->id,
            'cancha_nombre' => $data['cancha']->nombre,
            'sede' => $data['cancha']->centroDeportivo?->nombre,
            'precio_hora' => (int) $data['cancha']->precio,
            'fecha' => $data['fecha'],
            'bloques' => $data['bloques'],
            'available_slots' => $data['available_slots'],
        ]);
    }
}
