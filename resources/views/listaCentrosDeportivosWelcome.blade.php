<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="{{ asset('img/logo_sinfondo.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <title>Onclick | Centros Deportivos</title>
</head>
<body>
    <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Navegación principal">
        <div class="container">
            <a class="hero-img-wrap" href="{{ route('homes') }}">
                <img src="{{ asset('img/logo-removebg-preview.png') }}" alt="Onclick" class="img-fluid" style="width: 100px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Alternar navegación">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarsFurni">
                <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                    <li><a class="nav-link" href="{{ route('homes') }}">Inicio</a></li>
                    <li><a class="nav-link" href="{{ route('listaCentrosDeportivosWelcome') }}">Centros deportivos</a></li>
                    <li><a class="nav-link" href="{{ route('nowelcome') }}">Acerca de nosotros</a></li>
                    <li><a class="nav-link" href="{{ route('seservicios') }}">Servicios</a></li>
                    <li><a class="nav-link" href="{{ route('login') }}"><img src="{{ asset('images/user.svg') }}" alt="Acceso"></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="bg-light">
        <div class="container py-5">
            <div class="row text-center py-3">
                <div class="col-lg-7 m-auto">
                    <h1 class="h2 text-success">"Sintéticas a un Click"</h1>
                    <p>Explora nuestras sedes en Cali, Popayán, Bogotá y Medellín y elige tu cancha favorita.</p>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <h2 class="h4 mb-0">Centros Deportivos</h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('listaCentrosDeportivosWelcome') }}" class="btn btn-sm {{ empty($ciudadSeleccionada) ? 'btn-success' : 'btn-outline-success' }}">Todas</a>
                    @foreach ($ciudades as $ciudad)
                        <a href="{{ route('listaCentrosDeportivosWelcome', ['ciudad' => $ciudad]) }}" class="btn btn-sm {{ $ciudadSeleccionada === $ciudad ? 'btn-success' : 'btn-outline-success' }}">
                            {{ $ciudad }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row">
                @forelse ($centrosDeportivos as $centroDeportivo)
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('img/' . ($centroDeportivo->imagen ?: 'estadio1.webp')) }}" class="card-img-top" alt="{{ $centroDeportivo->nombre }}" style="height: 240px; object-fit: cover;">
                            <div class="card-body">
                                <a href="{{ route('CanchaUser', ['centro_deportivo_id' => $centroDeportivo->id]) }}" class="h4 text-decoration-none text-success">
                                    {{ $centroDeportivo->nombre }}
                                </a>
                                <p class="card-text mt-2">
                                    <strong>Ciudad:</strong> {{ $centroDeportivo->municipio?->nombre ?? 'Sin ubicación' }}<br>
                                    <strong>Dirección:</strong> {{ $centroDeportivo->direccion }}<br>
                                    <strong>Teléfono:</strong> {{ $centroDeportivo->telefono }}<br>
                                    <strong>Canchas:</strong> {{ $centroDeportivo->numero_canchas }}<br>
                                    <strong>Parqueadero:</strong> {{ ucfirst($centroDeportivo->parqueadero ?? 'no') }}<br>
                                    {{ $centroDeportivo->descripcion }}
                                </p>
                            </div>
                            <div class="card-footer bg-white border-top-0">
                                <a href="{{ route('CanchaUser', ['centro_deportivo_id' => $centroDeportivo->id]) }}" class="btn btn-primary btn-sm w-100">
                                    Ver Canchas
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">No hay sedes disponibles en este momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
