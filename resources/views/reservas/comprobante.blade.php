<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('img/logo_sinfondo.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <title>Comprobante {{ $reserva->codigo_comprobante ?? '#'.$reserva->id }}</title>
</head>
<body class="bg-light">
    @include('partials.navbar-client')

    <div class="container my-5 reservas-page-container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @php($estadoPago = $reserva->pago?->estado ?? ucfirst($reserva->factura?->estado_pago ?? 'Pendiente'))
        @php($metodoPago = $reserva->pago?->metodo_pago ?? ucfirst($reserva->factura?->metodo_pago ?? 'Efectivo'))

        <div class="card mx-auto shadow-sm" style="max-width: 640px;">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span>Comprobante de Reserva Onclick</span>
                <strong>{{ $reserva->codigo_comprobante ?? '#'.$reserva->id }}</strong>
            </div>
            <div class="card-body">
                <p><strong>Cliente:</strong> {{ $reserva->nombre_cliente }} ({{ $reserva->email_cliente }})</p>
                <p><strong>Teléfono:</strong> {{ $reserva->telefono_cliente }}</p>
                <p><strong>Sede:</strong> {{ $reserva->cancha?->centroDeportivo?->nombre }} ({{ $reserva->cancha?->centroDeportivo?->municipio?->nombre }})</p>
                <p><strong>Cancha:</strong> {{ $reserva->cancha?->nombre }}</p>
                <p><strong>Fecha y Hora:</strong> {{ optional($reserva->fecha_reserva)->format('d/m/Y H:i') }} ({{ $reserva->duracion }} hora(s))</p>
                <p><strong>Estado Reserva:</strong> {{ ucfirst($reserva->estado) }}</p>
                @if ($reserva->motivo_cancelacion)
                    <p class="text-danger"><strong>Motivo de cancelación:</strong> {{ $reserva->motivo_cancelacion }}</p>
                @endif
                <p><strong>Método de pago:</strong> {{ $metodoPago }}</p>
                <p><strong>Estado de pago:</strong> {{ $estadoPago }}</p>
                @if ($reserva->pago?->codigo_transaccion)
                    <p><strong>Código de transacción:</strong> {{ $reserva->pago->codigo_transaccion }}</p>
                @endif
                @if ($reserva->pago?->fecha_pago)
                    <p><strong>Fecha de pago:</strong> {{ $reserva->pago->fecha_pago->format('d/m/Y H:i') }}</p>
                @endif
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="h5 mb-0">Total:</span>
                    <strong class="h4 text-success mb-0">$ {{ number_format((float) $reserva->total_precio, 0, ',', '.') }}</strong>
                </div>
            </div>
            <div class="card-footer d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                <a href="{{ route('Reservas.listar') }}" class="btn btn-outline-secondary btn-sm">Volver a Mis Reservas</a>
                <button type="button" class="btn btn-primary btn-sm" onclick="window.print();">Imprimir Comprobante</button>
            </div>
        </div>
    </div>

    @include('partials.footer-onclick')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
