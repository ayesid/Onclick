@extends('admin.layouts.app')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Gestión de Reservas</h4>
    </div>

    @if (session('booking_conflict'))
        @php($conflict = session('booking_conflict'))
        <div class="alert alert-warning">
            <strong>Conflicto de horario:</strong> {{ $conflict['message'] }}
            @if (!empty($conflict['available_slots']))
                <div class="mt-2">
                    <span class="font-weight-bold">Horarios disponibles para ese día:</span>
                    @foreach ($conflict['available_slots'] as $slot)
                        <span class="badge badge-success mr-1">{{ $slot['hora_inicio'] }} - {{ $slot['hora_fin'] }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Agendar Reserva Manual</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.reservas.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="manual_cancha_id">Cancha</label>
                            <select name="cancha_id" id="manual_cancha_id" class="form-control" required>
                                <option value="">Seleccione una cancha</option>
                                @foreach ($canchas as $cancha)
                                    <option value="{{ $cancha->id }}" {{ old('cancha_id') == $cancha->id ? 'selected' : '' }}>
                                        {{ $cancha->nombre }} — {{ $cancha->centroDeportivo?->nombre }} ({{ $cancha->centroDeportivo?->municipio?->nombre }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="manual_nombre_cliente">Nombre del cliente</label>
                            <input type="text" name="nombre_cliente" id="manual_nombre_cliente" class="form-control" value="{{ old('nombre_cliente') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="manual_telefono_cliente">Teléfono</label>
                            <input type="tel" name="telefono_cliente" id="manual_telefono_cliente" class="form-control" value="{{ old('telefono_cliente') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="manual_email_cliente">Correo electrónico</label>
                            <input type="email" name="email_cliente" id="manual_email_cliente" class="form-control" value="{{ old('email_cliente') }}" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="manual_fecha">Fecha</label>
                                <input type="date" name="fecha" id="manual_fecha" class="form-control" value="{{ old('fecha', today()->toDateString()) }}" min="{{ today()->toDateString() }}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="manual_hora_inicio">Hora exacta</label>
                                <select name="hora_inicio" id="manual_hora_inicio" class="form-control" required>
                                    @for ($h = 6; $h < 22; $h++)
                                        @php($horaStr = str_pad((string) $h, 2, '0', STR_PAD_LEFT).':00')
                                        <option value="{{ $horaStr }}" {{ old('hora_inicio') === $horaStr ? 'selected' : '' }}>
                                            {{ $horaStr }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="manual_duracion">Duración (horas)</label>
                            <select name="duracion" id="manual_duracion" class="form-control" required>
                                <option value="1" {{ old('duracion') == 1 ? 'selected' : '' }}>1 hora</option>
                                <option value="2" {{ old('duracion') == 2 ? 'selected' : '' }}>2 horas</option>
                                <option value="3" {{ old('duracion') == 3 ? 'selected' : '' }}>3 horas</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="manual_metodo_pago">Método de pago</label>
                            <select name="metodo_pago" id="manual_metodo_pago" class="form-control">
                                <option value="Efectivo">Pagar en Sede (Efectivo)</option>
                                <option value="Nequi">Nequi</option>
                                <option value="Daviplata">Daviplata</option>
                                <option value="PSE">PSE</option>
                                <option value="Tarjeta">Tarjeta Crédito / Débito</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Registrar Reserva</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Listado Global de Reservas</div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.reservas.index') }}" class="row mb-3 align-items-end">
                        <div class="col-md-3">
                            <label for="fecha" class="small">Fecha</label>
                            <input type="date" name="fecha" id="fecha" class="form-control form-control-sm" value="{{ request('fecha') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="cancha_id" class="small">Cancha</label>
                            <select name="cancha_id" id="cancha_id" class="form-control form-control-sm">
                                <option value="">Todas</option>
                                @foreach ($canchas as $cancha)
                                    <option value="{{ $cancha->id }}" {{ request('cancha_id') == $cancha->id ? 'selected' : '' }}>
                                        {{ $cancha->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="estado" class="small">Estado</label>
                            <select name="estado" id="estado" class="form-control form-control-sm">
                                <option value="">Todos</option>
                                <option value="confirmada" {{ request('estado') === 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                                <option value="pendiente" {{ request('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="cancelada" {{ request('estado') === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                        <div class="col-md-2 mt-2 mt-md-0">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">Filtrar</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Cliente</th>
                                    <th>Sede / Cancha</th>
                                    <th>Fecha</th>
                                    <th>Estado / Pago</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reservas as $reserva)
                                    @php($estadoPago = $reserva->pago?->estado ?? ucfirst($reserva->factura?->estado_pago ?? 'Pendiente'))
                                    <tr>
                                        <td><strong>{{ $reserva->codigo_comprobante ?? '#'.$reserva->id }}</strong></td>
                                        <td>
                                            {{ $reserva->nombre_cliente }}<br>
                                            <small class="text-muted">{{ $reserva->email_cliente }}</small>
                                        </td>
                                        <td>{{ $reserva->cancha?->centroDeportivo?->nombre }}<br><small>{{ $reserva->cancha?->nombre }}</small></td>
                                        <td>{{ optional($reserva->fecha_reserva)->format('d/m/Y H:i') }} ({{ $reserva->duracion }}h)</td>
                                        <td>
                                            <span class="badge badge-{{ $reserva->estado === 'cancelada' ? 'danger' : 'success' }}">
                                                {{ ucfirst($reserva->estado) }}
                                            </span>
                                            <span class="badge badge-{{ strtolower($estadoPago) === 'pagado' ? 'success' : 'warning' }}">
                                                {{ $estadoPago }}
                                            </span>
                                            @if ($reserva->motivo_cancelacion)
                                                <br><small class="text-danger">{{ $reserva->motivo_cancelacion }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($reserva->estado !== 'cancelada')
                                                <form method="POST" action="{{ route('admin.reservas.cancelar', $reserva->id) }}" onsubmit="return promptCancelReason(this);">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="motivo_cancelacion" value="">
                                                    <button type="submit" class="btn btn-danger btn-xs">Cancelar</button>
                                                </form>
                                            @else
                                                <span class="text-muted small">Sin acciones</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No hay reservas con esos filtros.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function promptCancelReason(form) {
        var motivo = window.prompt('Ingresa el motivo de cancelación (mínimo 5 caracteres):');
        if (!motivo || motivo.trim().length < 5) {
            return false;
        }
        form.querySelector('input[name="motivo_cancelacion"]').value = motivo.trim();
        return true;
    }
</script>
@endpush
