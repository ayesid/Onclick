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
    <title>Onclick | Canchas</title>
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
                    <h1 class="h2 text-success">{{ $centroDeportivo->nombre }}</h1>
                    <p class="lead">{{ $centroDeportivo->municipio?->nombre }} &middot; {{ $centroDeportivo->descripcion }}</p>
                </div>
            </div>

            <div class="row mt-4">
                @forelse ($canchas as $cancha)
                    <div class="col-12 col-md-4 mb-4">
                        <div class="card h-100">
                            <a href="{{ route('reservas.create', ['cancha_id' => $cancha->id]) }}">
                                <img src="{{ asset('img/' . ($cancha->imagen ?: 'can1.jpg')) }}" class="card-img-top" alt="{{ $cancha->nombre }}" style="height: 240px; object-fit: cover;">
                            </a>
                            <div class="card-body">
                                <a href="{{ route('reservas.create', ['cancha_id' => $cancha->id]) }}" class="h4 text-decoration-none text-success">{{ $cancha->nombre }}</a>
                                <p class="card-text mt-2">
                                    <strong>Precio/hora:</strong> $ {{ number_format((float) $cancha->precio, 0, ',', '.') }}<br>
                                    <strong>Sede:</strong> {{ $centroDeportivo->nombre }}<br>
                                    {{ $cancha->descripcion }}
                                </p>
                                <a href="{{ route('reservas.create', ['cancha_id' => $cancha->id]) }}" class="btn btn-primary btn-sm">Reservar</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted text-center">Esta sede no tiene canchas activas disponibles actualmente.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
