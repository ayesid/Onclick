<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\CentroDeportivo;
use App\Models\Factura;
use App\Models\Pago;
use App\Models\TipoPersona;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ApiAdminController extends Controller
{
    public function storeCentro(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255', 'unique:centro_deportivos,direccion'],
            'telefono' => ['required', 'string', 'max:30'],
            'numero_canchas' => ['required', 'integer', 'min:1'],
            'municipio_id' => ['required', 'integer', 'exists:municipios,id'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'parqueadero' => ['required', Rule::in(['si', 'no'])],
            'activo' => ['nullable', 'boolean'],
        ]);

        $centro = CentroDeportivo::create([
            ...$validated,
            'activo' => $request->boolean('activo', true),
        ]);

        return response()->json([
            'message' => 'Centro deportivo creado correctamente.',
            'data' => $centro->load('municipio.departamento'),
        ], 201);
    }

    public function updateCentro(Request $request, int $id): JsonResponse
    {
        $centro = CentroDeportivo::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'direccion' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('centro_deportivos', 'direccion')->ignore($centro->id),
            ],
            'telefono' => ['sometimes', 'required', 'string', 'max:30'],
            'numero_canchas' => ['sometimes', 'required', 'integer', 'min:1'],
            'municipio_id' => ['sometimes', 'required', 'integer', 'exists:municipios,id'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'parqueadero' => ['sometimes', 'required', Rule::in(['si', 'no'])],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $centro->update($validated);

        return response()->json([
            'message' => 'Centro deportivo actualizado correctamente.',
            'data' => $centro->fresh('municipio.departamento'),
        ]);
    }

    public function storeCancha(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'centro_deportivo_id' => ['required', 'integer', 'exists:centro_deportivos,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'integer', 'min:1000'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $cancha = Cancha::create([
            ...$validated,
            'activo' => $request->boolean('activo', true),
        ]);

        return response()->json([
            'message' => 'Cancha creada correctamente.',
            'data' => $cancha->load('centroDeportivo.municipio'),
        ], 201);
    }

    public function updateCancha(Request $request, int $id): JsonResponse
    {
        $cancha = Cancha::findOrFail($id);

        $validated = $request->validate([
            'centro_deportivo_id' => ['sometimes', 'required', 'integer', 'exists:centro_deportivos,id'],
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'precio' => ['sometimes', 'required', 'integer', 'min:1000'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $cancha->update($validated);

        return response()->json([
            'message' => 'Cancha actualizada correctamente.',
            'data' => $cancha->fresh('centroDeportivo.municipio'),
        ]);
    }

    public function usuarios(): JsonResponse
    {
        $usuarios = User::with(['tipoPersona', 'municipio.departamento'])
            ->orderBy('name')
            ->get()
            ->map(fn (User $u): array => [
                'id' => $u->id,
                'name' => $u->name,
                'apellido' => $u->apellido,
                'email' => $u->email,
                'telefono' => $u->telefono,
                'role' => $u->getRoleName(),
                'activo' => (bool) $u->activo,
            ]);

        return response()->json(['data' => $usuarios]);
    }

    public function updateUsuarioRol(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_USUARIO, User::ROLE_ADMINISTRADOR])],
        ]);

        $targetUser = User::findOrFail($id);

        if ($targetUser->id === $request->user()->id && $validated['role'] !== User::ROLE_ADMINISTRADOR) {
            return response()->json([
                'message' => 'No puedes quitarte tu propio rol de Administrador.',
            ], 422);
        }

        $roleId = TipoPersona::firstOrCreate(['tipo_persona' => $validated['role']])->id;
        $targetUser->forceFill(['tipo_persona_id' => $roleId])->save();

        return response()->json([
            'message' => 'Rol actualizado correctamente.',
            'data' => [
                'id' => $targetUser->id,
                'email' => $targetUser->email,
                'role' => $targetUser->fresh('tipoPersona')->getRoleName(),
            ],
        ]);
    }

    public function updatePago(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'estado_pago' => ['required', Rule::in([
                'pendiente', 'pagado', 'reembolsado',
                Pago::ESTADO_PENDIENTE, Pago::ESTADO_PAGADO, Pago::ESTADO_REEMBOLSADO,
            ])],
        ]);

        $normalized = ucfirst(strtolower($validated['estado_pago']));
        $pago = Pago::findOrFail($id);

        $updateData = ['estado' => $normalized];
        if ($normalized === Pago::ESTADO_PAGADO) {
            $updateData['fecha_pago'] = $pago->fecha_pago ?? now();
            $updateData['codigo_transaccion'] = $pago->codigo_transaccion
                ?? sprintf('TXN-%s-%s', now()->format('Ymd'), strtoupper(Str::random(6)));
        }
        $pago->forceFill($updateData)->save();

        if ($pago->reserva_id) {
            Factura::where('reserva_id', $pago->reserva_id)->update([
                'estado_pago' => strtolower($normalized),
                'estadodepago' => strtolower($normalized),
            ]);
        }

        return response()->json([
            'message' => 'Estado de pago actualizado.',
            'data' => [
                'id' => $pago->id,
                'reserva_id' => $pago->reserva_id,
                'estado_pago' => $pago->estado,
                'metodo_pago' => $pago->metodo_pago,
                'codigo_transaccion' => $pago->codigo_transaccion,
                'monto' => (float) $pago->monto,
            ],
        ]);
    }
}
