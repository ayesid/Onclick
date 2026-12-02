<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\Reserva;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservaController extends Controller
{
    public function __construct(
        private readonly ReservaService $reservaService
    ) {
    }

    public function listaReservas(Request $request): View
    {
        $user = $request->user();

        $query = Reserva::with(['cancha.centroDeportivo.municipio', 'factura', 'pago'])
            ->latest('fecha_reserva');

        if (! $user->isAdministrador()) {
            $query->where(function ($subQuery) use ($user): void {
                $subQuery->where('user_id', $user->id)
                    ->orWhere('email_cliente', $user->email);
            });
        }

        $reservas = $query->get();

        return view('reservas.listaReserva', compact('reservas'));
    }

    public function disponibilidad(int $cancha_id, Request $request): View
    {
        $cancha = Cancha::with('centroDeportivo.municipio')->findOrFail($cancha_id);
        $canchas = Cancha::with('centroDeportivo.municipio')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $fecha = $request->string('fecha')->toString() ?: today()->toDateString();
        $slotsData = $this->reservaService->getDailySlots($cancha->id, $fecha);

        return view('reservas.create', [
            'cancha' => $cancha,
            'canchas' => $canchas,
            'fechaSeleccionada' => $slotsData['fecha'],
            'bloques' => $slotsData['bloques'],
        ]);
    }

    /**
     * Endpoint JSON requerido: GET /canchas/{cancha}/disponibilidad?fecha=YYYY-MM-DD
     */
    public function disponibilidadPorCancha(Cancha $cancha, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'duracion' => ['nullable', 'integer', 'min:1', 'max:6'],
        ]);

        $fecha = $validated['fecha'] ?? today()->toDateString();
        $duracion = (int) ($validated['duracion'] ?? 1);
        $data = $this->reservaService->getDailySlots($cancha->id, $fecha, $duracion);

        return response()->json([
            'cancha_id' => $data['cancha']->id,
            'cancha_nombre' => $data['cancha']->nombre,
            'sede' => $data['cancha']->centroDeportivo?->nombre,
            'precio_hora' => (int) $data['cancha']->precio,
            'fecha' => $data['fecha'],
            'es_hoy' => $data['es_hoy'],
            'hora_actual' => $data['hora_actual'],
            'bloques' => $data['bloques'],
            'available_slots' => $data['available_slots'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre_cliente' => ['required', 'string', 'max:255'],
            'telefono_cliente' => ['required', 'string', 'max:20'],
            'email_cliente' => ['required', 'email', 'max:255'],
            'cancha_id' => ['required', 'integer', 'exists:canchas,id'],
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'hora_inicio' => ['nullable', 'regex:/^([01]\d|2[0-3]):00$/'],
            'fecha_reserva' => ['required_without_all:fecha,hora_inicio', 'nullable', 'date'],
            'duracion' => ['required', 'integer', 'min:1', 'max:6'],
            'metodo_pago' => ['required', 'string', 'max:50'],
            'referencia_pago' => ['nullable', 'string', 'max:100'],
        ], [
            'hora_inicio.regex' => 'Solo se permiten horas exactas en punto (HH:00, por ejemplo 10:00).',
            'duracion.min' => 'La duración mínima de reserva es de 1 hora.',
        ]);

        if (empty($validated['fecha']) && empty($validated['fecha_reserva'])) {
            return back()->withInput()->withErrors(['fecha' => 'Debes seleccionar fecha y hora de inicio.']);
        }

        if (! empty($validated['fecha']) && empty($validated['hora_inicio'])) {
            return back()->withInput()->withErrors(['hora_inicio' => 'Debes seleccionar una hora exacta (HH:00).']);
        }

        $result = $this->reservaService->createReserva($validated, $request->user());

        if (! $result['success']) {
            return back()
                ->withInput()
                ->with('booking_conflict', [
                    'message' => $result['message'],
                    'available_slots' => $result['available_slots'] ?? [],
                ]);
        }

        return redirect()
            ->route('reservas.comprobante', $result['reserva']->id)
            ->with('success', $result['message'].' Código: '.$result['reserva']->codigo_comprobante);
    }

    public function simularPago(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'metodo_pago' => ['required', Rule::in(ReservaService::DIGITAL_PAYMENT_METHODS)],
            'referencia_pago' => ['required', 'string', 'min:4', 'max:100'],
        ], [
            'referencia_pago.required' => 'Ingresa el número celular o referencia de pago para simular la transacción.',
        ]);

        $reserva = Reserva::with('pago')->findOrFail($id);
        $user = $request->user();

        if (! $user->isAdministrador() && $reserva->user_id !== $user->id && $reserva->email_cliente !== $user->email) {
            abort(403, 'No tienes permisos para pagar esta reserva.');
        }

        if ($reserva->estado === Reserva::ESTADO_CANCELADA) {
            return back()->with('warning', 'No es posible pagar una reserva cancelada.');
        }

        if ($reserva->pago?->estado === 'Pagado') {
            return back()->with('warning', 'Esta reserva ya figura como pagada.');
        }

        $pago = $this->reservaService->simularPagoReserva(
            $reserva,
            $validated['metodo_pago'],
            $validated['referencia_pago'],
            $user
        );

        return redirect()
            ->route('Reservas.listar')
            ->with('success', "Pago simulado aprobado ({$pago->codigo_transaccion}) para la reserva {$reserva->codigo_comprobante}.");
    }

    public function comprobante(Request $request, int $id): View
    {
        $reserva = Reserva::with(['cancha.centroDeportivo.municipio', 'factura', 'pago'])->findOrFail($id);
        $user = $request->user();

        if (! $user->isAdministrador() && $reserva->user_id !== $user->id && $reserva->email_cliente !== $user->email) {
            abort(403, 'No tienes acceso a este comprobante.');
        }

        return view('reservas.comprobante', compact('reserva'));
    }

    public function cancelar(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'motivo_cancelacion' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $reserva = Reserva::findOrFail($id);
        $user = $request->user();

        if (! $user->isAdministrador() && $reserva->user_id !== $user->id && $reserva->email_cliente !== $user->email) {
            abort(403, 'No puedes cancelar una reserva que no te pertenece.');
        }

        if ($reserva->estado === Reserva::ESTADO_CANCELADA) {
            return back()->with('warning', 'Esta reserva ya se encontraba cancelada.');
        }

        $this->reservaService->cancelReserva($reserva, $validated['motivo_cancelacion']);

        return redirect()
            ->route('Reservas.listar')
            ->with('success', 'Reserva cancelada correctamente. El horario ha sido liberado.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $reserva = Reserva::findOrFail($id);
        $user = $request->user();

        if (! $user->isAdministrador() && $reserva->user_id !== $user->id && $reserva->email_cliente !== $user->email) {
            abort(403, 'No tienes permisos para cancelar esta reserva.');
        }

        $motivo = $request->string('motivo_cancelacion')->toString() ?: 'Cancelada por el usuario';
        $this->reservaService->cancelReserva($reserva, $motivo);

        return redirect()
            ->route('Reservas.listar')
            ->with('success', 'Reserva cancelada correctamente.');
    }

    public function getReservas(Request $request): JsonResponse
    {
        $query = Reserva::with('cancha')
            ->where('estado', '!=', Reserva::ESTADO_CANCELADA);

        if ($request->filled('cancha_id')) {
            $query->where('cancha_id', $request->integer('cancha_id'));
        }

        $eventos = $query->get()->map(function (Reserva $reserva): array {
            $start = Carbon::parse($reserva->fecha_reserva);

            return [
                'title' => $start->format('H:i').' Ocupado',
                'start' => $start->toIso8601String(),
                'end' => $start->copy()->addHours(max(1, (int) $reserva->duracion))->toIso8601String(),
                'color' => '#c62828',
            ];
        });

        return response()->json($eventos);
    }

    public function getDisponibilidad(Request $request): JsonResponse
    {
        $canchaId = $request->integer('cancha_id');
        if ($canchaId <= 0) {
            return $this->getReservas($request);
        }

        $fecha = $request->string('fecha')->toString() ?: today()->toDateString();
        $duracion = max(1, $request->integer('duracion', 1));
        $data = $this->reservaService->getDailySlots($canchaId, $fecha, $duracion);

        return response()->json([
            'cancha_id' => $data['cancha']->id,
            'fecha' => $data['fecha'],
            'es_hoy' => $data['es_hoy'],
            'hora_actual' => $data['hora_actual'],
            'bloques' => $data['bloques'],
            'available_slots' => $data['available_slots'],
        ]);
    }
}
