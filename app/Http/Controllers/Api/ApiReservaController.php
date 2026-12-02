<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Services\ReservaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiReservaController extends Controller
{
    public function __construct(
        private readonly ReservaService $reservaService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Reserva::with(['cancha.centroDeportivo.municipio', 'pago', 'factura'])
            ->latest('fecha_reserva');

        if (! $user->isAdministrador()) {
            $query->where(function ($subQuery) use ($user): void {
                $subQuery->where('user_id', $user->id)
                    ->orWhere('email_cliente', $user->email);
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->string('estado')->toString());
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha_reserva', $request->string('fecha')->toString());
        }
        if ($request->filled('cancha_id')) {
            $query->where('cancha_id', $request->integer('cancha_id'));
        }

        $reservas = $query->get()->map(fn (Reserva $r): array => $this->formatReserva($r));

        return response()->json(['data' => $reservas]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'cancha_id' => ['required', 'integer', 'exists:canchas,id'],
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'hora_inicio' => ['nullable', 'regex:/^([01]\d|2[0-3]):00$/'],
            'fecha_reserva' => ['required_without_all:fecha,hora_inicio', 'nullable', 'date'],
            'duracion' => ['required', 'integer', 'min:1', 'max:6'],
            'nombre_cliente' => ['nullable', 'string', 'max:255'],
            'telefono_cliente' => ['nullable', 'string', 'max:20'],
            'email_cliente' => ['nullable', 'email', 'max:255'],
            'metodo_pago' => ['nullable', 'string', 'max:50'],
            'referencia_pago' => ['nullable', 'string', 'max:100'],
        ]);

        $payload = [
            'cancha_id' => $validated['cancha_id'],
            'fecha' => $validated['fecha'] ?? null,
            'hora_inicio' => $validated['hora_inicio'] ?? null,
            'fecha_reserva' => $validated['fecha_reserva'] ?? null,
            'duracion' => $validated['duracion'],
            'nombre_cliente' => $validated['nombre_cliente'] ?? trim("{$user->name} {$user->apellido}"),
            'telefono_cliente' => $validated['telefono_cliente'] ?? $user->telefono,
            'email_cliente' => $validated['email_cliente'] ?? $user->email,
            'metodo_pago' => $validated['metodo_pago'] ?? 'Efectivo',
            'referencia_pago' => $validated['referencia_pago'] ?? null,
        ];

        $result = $this->reservaService->createReserva($payload, $user);

        if (! $result['success']) {
            return response()->json([
                'code' => $result['status'] === 409 ? 'BOOKING_SLOT_CONFLICT' : 'BOOKING_VALIDATION_ERROR',
                'message' => $result['message'],
                'available_slots' => $result['available_slots'] ?? [],
            ], $result['status']);
        }

        return response()->json([
            'message' => $result['message'],
            'data' => $this->formatReserva($result['reserva']),
        ], 201);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $reserva = Reserva::findOrFail($id);
        $user = $request->user();

        if (! $user->isAdministrador() && $reserva->user_id !== $user->id && $reserva->email_cliente !== $user->email) {
            return response()->json([
                'message' => 'No tienes permisos para cancelar esta reserva.',
            ], 403);
        }

        if ($reserva->estado === Reserva::ESTADO_CANCELADA) {
            return response()->json([
                'message' => 'La reserva ya se encuentra cancelada.',
            ], 409);
        }

        $updated = $this->reservaService->cancelReserva($reserva, $validated['motivo']);

        return response()->json([
            'message' => 'Reserva cancelada correctamente.',
            'data' => $this->formatReserva($updated),
        ]);
    }

    private function formatReserva(Reserva $reserva): array
    {
        $pago = $reserva->pago;

        return [
            'id' => $reserva->id,
            'codigo_comprobante' => $reserva->codigo_comprobante,
            'cancha_id' => $reserva->cancha_id,
            'cancha_nombre' => $reserva->cancha?->nombre,
            'sede' => $reserva->cancha?->centroDeportivo?->nombre,
            'ciudad' => $reserva->cancha?->centroDeportivo?->municipio?->nombre,
            'nombre_cliente' => $reserva->nombre_cliente,
            'telefono_cliente' => $reserva->telefono_cliente,
            'email_cliente' => $reserva->email_cliente,
            'fecha_reserva' => $reserva->fecha_reserva?->toIso8601String(),
            'duracion' => (int) $reserva->duracion,
            'total_precio' => (float) $reserva->total_precio,
            'estado' => $reserva->estado,
            'motivo_cancelacion' => $reserva->motivo_cancelacion,
            'pago' => $pago ? [
                'id' => $pago->id,
                'estado_pago' => $pago->estado,
                'metodo_pago' => $pago->metodo_pago,
                'codigo_transaccion' => $pago->codigo_transaccion,
                'fecha_pago' => $pago->fecha_pago?->toIso8601String(),
                'monto' => (float) $pago->monto,
            ] : null,
        ];
    }
}
