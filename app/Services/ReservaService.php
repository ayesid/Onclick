<?php

namespace App\Services;

use App\Models\Cancha;
use App\Models\Factura;
use App\Models\Pago;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservaService
{
    public const OPENING_HOUR = 6;
    public const CLOSING_HOUR = 22;

    public const DIGITAL_PAYMENT_METHODS = ['Nequi', 'Daviplata', 'PSE', 'Tarjeta'];

    /**
     * Consulta la disponibilidad horaria diaria en bloques exactos de 1 hora (06:00 a 22:00).
     *
     * @return array{
     *   cancha: Cancha,
     *   fecha: string,
     *   es_hoy: bool,
     *   hora_actual: string,
     *   bloques: array<int, array{hora_inicio: string, hora_fin: string, estado: string, motivo_bloqueo: ?string}>,
     *   available_slots: array<int, array{hora_inicio: string, hora_fin: string}>
     * }
     */
    public function getDailySlots(int $canchaId, string $fecha, int $duracion = 1): array
    {
        $cancha = Cancha::with('centroDeportivo.municipio')->findOrFail($canchaId);
        $targetDate = Carbon::parse($fecha)->startOfDay();
        $isFieldAvailable = (bool) $cancha->activo && (bool) ($cancha->centroDeportivo?->activo ?? true);

        $existing = Reserva::where('cancha_id', $cancha->id)
            ->where('estado', '!=', Reserva::ESTADO_CANCELADA)
            ->whereDate('fecha_reserva', $targetDate->toDateString())
            ->get(['fecha_reserva', 'duracion']);

        $bloques = [];
        $availableSlots = [];

        for ($hour = self::OPENING_HOUR; $hour < self::CLOSING_HOUR; $hour++) {
            $slotStart = $targetDate->copy()->setHour($hour)->setMinute(0)->setSecond(0);
            $slotEnd = $slotStart->copy()->addHours(max(1, $duracion));
            $displayEnd = $slotStart->copy()->addHour();

            $horaInicio = $slotStart->format('H:i');
            $horaFin = $displayEnd->format('H:i');

            $status = $this->resolveSlotStatus($slotStart, $slotEnd, $isFieldAvailable, $existing);

            $bloques[] = [
                'hora_inicio' => $horaInicio,
                'hora_fin' => $horaFin,
                'estado' => $status['estado'],
                'motivo_bloqueo' => $status['motivo'],
            ];

            if ($status['estado'] === 'disponible') {
                $availableSlots[] = [
                    'hora_inicio' => $horaInicio,
                    'hora_fin' => $horaFin,
                ];
            }
        }

        return [
            'cancha' => $cancha,
            'fecha' => $targetDate->toDateString(),
            'es_hoy' => $targetDate->isToday(),
            'hora_actual' => now()->format('H:i'),
            'bloques' => $bloques,
            'available_slots' => $availableSlots,
        ];
    }

    /**
     * Crea una reserva validando horas exactas en punto (HH:00), duración >= 1 hora,
     * bloqueo pesimista contra colisiones y registro automático en pagos/facturas.
     *
     * @return array{
     *   success: bool,
     *   status: int,
     *   message: string,
     *   reserva?: Reserva,
     *   available_slots?: array<int, array{hora_inicio: string, hora_fin: string}>
     * }
     */
    public function createReserva(array $data, ?User $user = null): array
    {
        $canchaId = (int) $data['cancha_id'];
        $duracion = (int) ($data['duracion'] ?? 1);

        if ($duracion < 1) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'La duración mínima de reserva es de 1 hora entera.',
                'available_slots' => [],
            ];
        }

        $rawFechaReserva = ! empty($data['fecha']) && ! empty($data['hora_inicio'])
            ? "{$data['fecha']} {$data['hora_inicio']}:00"
            : (string) ($data['fecha_reserva'] ?? '');

        $startAt = Carbon::parse($rawFechaReserva);

        if ($startAt->minute !== 0 || $startAt->second !== 0) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'Solo se permiten reservas en horas exactas en punto (formato HH:00, por ejemplo 10:00).',
                'available_slots' => $this->getDailySlots($canchaId, $startAt->toDateString())['available_slots'],
            ];
        }

        $endAt = $startAt->copy()->addHours($duracion);

        if ($startAt->lessThanOrEqualTo(now())) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'No puedes agendar una reserva en una fecha u hora que ya pasó.',
                'available_slots' => $this->getDailySlots($canchaId, $startAt->toDateString())['available_slots'],
            ];
        }

        if ($startAt->hour < self::OPENING_HOUR || $endAt->hour > self::CLOSING_HOUR || ($endAt->hour === self::CLOSING_HOUR && $endAt->minute > 0) || $endAt->toDateString() !== $startAt->toDateString()) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'El rango horario solicitado excede el horario de atención (06:00 a 22:00).',
                'available_slots' => $this->getDailySlots($canchaId, $startAt->toDateString())['available_slots'],
            ];
        }

        return DB::transaction(function () use ($data, $user, $canchaId, $duracion, $startAt, $endAt): array {
            $cancha = Cancha::with('centroDeportivo')->lockForUpdate()->findOrFail($canchaId);

            if (! $cancha->activo || ! ($cancha->centroDeportivo?->activo ?? true)) {
                return [
                    'success' => false,
                    'status' => 409,
                    'message' => 'La cancha o su sede se encuentra desactivada o en mantenimiento.',
                    'available_slots' => [],
                ];
            }

            $sameDayBookings = Reserva::where('cancha_id', $cancha->id)
                ->where('estado', '!=', Reserva::ESTADO_CANCELADA)
                ->whereDate('fecha_reserva', $startAt->toDateString())
                ->lockForUpdate()
                ->get(['id', 'fecha_reserva', 'duracion']);

            if ($this->hasOverlap($startAt, $endAt, $sameDayBookings)) {
                $slots = $this->getDailySlots($cancha->id, $startAt->toDateString())['available_slots'];

                return [
                    'success' => false,
                    'status' => 409,
                    'message' => sprintf(
                        'El bloque %s - %s ya está ocupado para %s.',
                        $startAt->format('H:i'),
                        $endAt->format('H:i'),
                        $cancha->nombre
                    ),
                    'available_slots' => $slots,
                ];
            }

            $totalPrecio = (float) $cancha->precio * $duracion;
            $codigo = $this->generateUniqueReceiptCode($startAt);
            $metodoPago = $this->normalizePaymentMethod((string) ($data['metodo_pago'] ?? 'Efectivo'));
            $isDigitalPayment = in_array($metodoPago, self::DIGITAL_PAYMENT_METHODS, true);

            $estadoPago = $isDigitalPayment ? Pago::ESTADO_PAGADO : Pago::ESTADO_PENDIENTE;
            $codigoTransaccion = $isDigitalPayment ? $this->generateTransactionCode($startAt) : null;
            $fechaPago = $isDigitalPayment ? now() : null;
            $referenciaPago = isset($data['referencia_pago']) && trim((string) $data['referencia_pago']) !== ''
                ? trim((string) $data['referencia_pago'])
                : null;

            $reserva = Reserva::create([
                'cancha_id' => $cancha->id,
                'user_id' => $user?->id,
                'nombre_cliente' => $data['nombre_cliente'],
                'telefono_cliente' => $data['telefono_cliente'],
                'email_cliente' => $data['email_cliente'],
                'fecha_reserva' => $startAt,
                'duracion' => $duracion,
                'total_precio' => $totalPrecio,
                'estado' => Reserva::ESTADO_CONFIRMADA,
                'codigo_comprobante' => $codigo,
            ]);

            Pago::create([
                'reserva_id' => $reserva->id,
                'user_id' => $user?->id,
                'monto' => $totalPrecio,
                'metodo_pago' => $metodoPago,
                'estado' => $estadoPago,
                'referencia_pago' => $referenciaPago,
                'codigo_transaccion' => $codigoTransaccion,
                'fecha_pago' => $fechaPago,
            ]);

            $legacyStatus = strtolower($estadoPago);
            Factura::create([
                'reserva_id' => $reserva->id,
                'precio' => (string) $totalPrecio,
                'estadodepago' => $legacyStatus,
                'metodo de pago' => strtolower($metodoPago),
                'estado_pago' => $legacyStatus,
                'metodo_pago' => strtolower($metodoPago),
            ]);

            $reserva->load(['cancha.centroDeportivo.municipio', 'factura', 'pago']);

            return [
                'success' => true,
                'status' => 201,
                'message' => $isDigitalPayment
                    ? "Pago simulado aprobado ({$codigoTransaccion}) y reserva confirmada."
                    : 'Reserva confirmada con pago pendiente en sede.',
                'reserva' => $reserva,
            ];
        });
    }

    /**
     * Simula el pago digital posterior de una reserva pendiente desde "Mis Reservas".
     */
    public function simularPagoReserva(Reserva $reserva, string $metodoPago, ?string $referencia = null, ?User $user = null): Pago
    {
        $normalizedMethod = $this->normalizePaymentMethod($metodoPago);
        if (! in_array($normalizedMethod, self::DIGITAL_PAYMENT_METHODS, true)) {
            $normalizedMethod = 'Nequi';
        }

        return DB::transaction(function () use ($reserva, $normalizedMethod, $referencia, $user): Pago {
            $codigoTransaccion = $this->generateTransactionCode(now());

            $pago = Pago::updateOrCreate(
                ['reserva_id' => $reserva->id],
                [
                    'user_id' => $reserva->user_id ?? $user?->id,
                    'monto' => (float) $reserva->total_precio,
                    'metodo_pago' => $normalizedMethod,
                    'estado' => Pago::ESTADO_PAGADO,
                    'referencia_pago' => $referencia ? trim($referencia) : null,
                    'codigo_transaccion' => $codigoTransaccion,
                    'fecha_pago' => now(),
                ]
            );

            Factura::updateOrCreate(
                ['reserva_id' => $reserva->id],
                [
                    'precio' => (string) $reserva->total_precio,
                    'estadodepago' => Factura::ESTADO_PAGADO,
                    'estado_pago' => Factura::ESTADO_PAGADO,
                    'metodo de pago' => strtolower($normalizedMethod),
                    'metodo_pago' => strtolower($normalizedMethod),
                ]
            );

            return $pago;
        });
    }

    public function cancelReserva(Reserva $reserva, string $motivo): Reserva
    {
        $reserva->forceFill([
            'estado' => Reserva::ESTADO_CANCELADA,
            'motivo_cancelacion' => trim($motivo),
        ])->save();

        return $reserva->fresh(['cancha.centroDeportivo', 'factura', 'pago']);
    }

    public function normalizePaymentMethod(string $method): string
    {
        $clean = strtolower(trim($method));

        return match (true) {
            str_contains($clean, 'nequi') => 'Nequi',
            str_contains($clean, 'daviplata') => 'Daviplata',
            str_contains($clean, 'pse') => 'PSE',
            str_contains($clean, 'tarjeta') => 'Tarjeta',
            default => 'Efectivo',
        };
    }

    /**
     * @param iterable<int, Reserva> $existing
     * @return array{estado: string, motivo: ?string}
     */
    private function resolveSlotStatus(Carbon $slotStart, Carbon $slotEnd, bool $isFieldAvailable, iterable $existing): array
    {
        if (! $isFieldAvailable) {
            return ['estado' => 'mantenimiento', 'motivo' => 'Mantenimiento'];
        }

        if ($slotStart->lessThanOrEqualTo(now())) {
            return ['estado' => 'pasado', 'motivo' => 'Pasado'];
        }

        if ($this->hasOverlap($slotStart, $slotEnd, $existing)) {
            return ['estado' => 'reservado', 'motivo' => 'Ocupado'];
        }

        return ['estado' => 'disponible', 'motivo' => null];
    }

    /**
     * @param iterable<int, Reserva> $existing
     */
    private function hasOverlap(Carbon $candidateStart, Carbon $candidateEnd, iterable $existing): bool
    {
        foreach ($existing as $booking) {
            $existingStart = Carbon::parse($booking->fecha_reserva);
            $existingEnd = $existingStart->copy()->addHours(max(1, (int) $booking->duracion));

            if ($candidateStart->lt($existingEnd) && $candidateEnd->gt($existingStart)) {
                return true;
            }
        }

        return false;
    }

    private function generateUniqueReceiptCode(Carbon $date): string
    {
        return sprintf('ONC-%s-%s', $date->format('Ymd'), strtoupper(Str::random(5)));
    }

    private function generateTransactionCode(Carbon $date): string
    {
        return sprintf('TXN-%s-%s', $date->format('Ymd'), strtoupper(Str::random(6)));
    }
}
