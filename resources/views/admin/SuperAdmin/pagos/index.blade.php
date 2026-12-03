@extends('admin.layouts.app')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Gestión de Pagos y Caja</h4>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <span class="text-muted small">Total recaudado (Pagado):</span>
                <h3 class="mb-0 text-success font-weight-bold">$ {{ number_format($totalRecaudado, 0, ',', '.') }}</h3>
            </div>
            <form method="GET" action="{{ route('admin.pagos.index') }}" class="form-inline">
                <label for="estado_pago" class="mr-2 small">Filtrar estado:</label>
                <select name="estado_pago" id="estado_pago" class="form-control form-control-sm mr-2">
                    <option value="">Todos</option>
                    <option value="Pendiente" {{ request('estado_pago') === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="Pagado" {{ request('estado_pago') === 'Pagado' ? 'selected' : '' }}>Pagado</option>
                    <option value="Reembolsado" {{ request('estado_pago') === 'Reembolsado' ? 'selected' : '' }}>Reembolsado</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Aplicar</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Transacción / Comprobante</th>
                            <th>Cliente</th>
                            <th>Cancha</th>
                            <th>Método / Ref</th>
                            <th>Monto</th>
                            <th>Fecha Pago</th>
                            <th>Estado</th>
                            <th>Actualizar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pagos as $pago)
                            <tr>
                                <td>#{{ $pago->id }}</td>
                                <td>
                                    <strong>{{ $pago->codigo_transaccion ?? 'Sin transacción' }}</strong><br>
                                    <small class="text-muted">{{ $pago->reserva?->codigo_comprobante ?? '-' }}</small>
                                </td>
                                <td>{{ $pago->reserva?->nombre_cliente ?? $pago->user?->name ?? '-' }}</td>
                                <td>{{ $pago->reserva?->cancha?->nombre ?? '-' }}</td>
                                <td>
                                    {{ $pago->metodo_pago }}
                                    @if ($pago->referencia_pago)
                                        <br><small class="text-muted">Ref: {{ $pago->referencia_pago }}</small>
                                    @endif
                                </td>
                                <td>$ {{ number_format((float) $pago->monto, 0, ',', '.') }}</td>
                                <td>{{ $pago->fecha_pago ? $pago->fecha_pago->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $pago->estado === 'Pagado' ? 'success' : ($pago->estado === 'Reembolsado' ? 'info' : 'warning') }}">
                                        {{ $pago->estado }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.pagos.update', $pago->id) }}" class="d-flex flex-wrap align-items-center" style="gap: 0.4rem;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="estado" class="form-control form-control-sm" aria-label="Estado de pago">
                                            <option value="Pendiente" {{ $pago->estado === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="Pagado" {{ $pago->estado === 'Pagado' ? 'selected' : '' }}>Pagado</option>
                                            <option value="Reembolsado" {{ $pago->estado === 'Reembolsado' ? 'selected' : '' }}>Reembolsado</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No hay pagos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
