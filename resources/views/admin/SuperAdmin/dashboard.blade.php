@extends('admin.layouts.app')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Dashboard Administrativo</h4>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="card-category">Sedes Activas</p>
                    <h4 class="card-title">{{ $metrics['sedes_activas'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="card-category">Canchas Activas</p>
                    <h4 class="card-title">{{ $metrics['canchas_activas'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="card-category">Reservas Hoy</p>
                    <h4 class="card-title">{{ $metrics['reservas_hoy'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="card-category">Ingresos del Mes</p>
                    <h4 class="card-title text-success">$ {{ number_format($metrics['ingresos_mes'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="card-category">Pagos Pendientes / Usuarios</p>
                    <h4 class="card-title">{{ $metrics['pagos_pendientes'] }} / {{ $metrics['usuarios_total'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12 d-flex flex-wrap" style="gap: 0.75rem;">
            <a href="{{ route('centroDeportivo.create') }}" class="btn btn-primary btn-sm">Nueva Sede</a>
            <a href="{{ route('canchas.create') }}" class="btn btn-primary btn-sm">Nueva Cancha</a>
            <a href="{{ route('admin.reservas.index') }}" class="btn btn-outline-primary btn-sm">Gestionar Reservas</a>
            <a href="{{ route('admin.pagos.index') }}" class="btn btn-outline-primary btn-sm">Gestionar Pagos</a>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-primary btn-sm">Usuarios y Roles</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Reservas Recientes (Web / APK / Escritorio)</div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Cliente</th>
                            <th>Sede / Cancha</th>
                            <th>Fecha y Hora</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Pago</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentReservas as $reserva)
                            <tr>
                                <td><strong>{{ $reserva->codigo_comprobante ?? '#'.$reserva->id }}</strong></td>
                                <td>{{ $reserva->nombre_cliente }}</td>
                                <td>{{ $reserva->cancha?->centroDeportivo?->nombre }} - {{ $reserva->cancha?->nombre }}</td>
                                <td>{{ optional($reserva->fecha_reserva)->format('d/m/Y H:i') }} ({{ $reserva->duracion }}h)</td>
                                <td>$ {{ number_format((float) $reserva->total_precio, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $reserva->estado === 'cancelada' ? 'danger' : 'success' }}">
                                        {{ ucfirst($reserva->estado) }}
                                    </span>
                                </td>
                                <td>
                                    @php($estadoPago = $reserva->pago?->estado ?? ucfirst($reserva->factura?->estado_pago ?? $reserva->factura?->estadodepago ?? 'Pendiente'))
                                    <span class="badge badge-{{ strtolower($estadoPago) === 'pagado' ? 'success' : (strtolower($estadoPago) === 'reembolsado' ? 'info' : 'warning') }}">
                                        {{ $estadoPago }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Aún no hay reservas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
