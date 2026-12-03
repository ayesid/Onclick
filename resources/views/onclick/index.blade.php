<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('img/logo_sinfondo.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <title>Onclick | Portal del Jugador</title>
</head>
<body>
    @include('partials.navbar-client')

    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6">
                    <div class="intro-excerpt">
                        <h1>Hola, {{ auth()->user()->name }}</h1>
                        <p class="mb-4">Filtra por tu ciudad (Cali, Popayán, Bogotá o Medellín), consulta disponibilidad en tiempo real y reserva tu cancha en un clic.</p>
                        <p class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('listaCentrosDeportivosuser') }}" class="btn btn-on-dark">Explorar Sedes</a>
                            <a href="{{ route('Reservas.listar') }}" class="btn btn-white-outline">Mis Reservas</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <img src="{{ asset('img/9-removebg-preview.png') }}" alt="Jugador Onclick" class="img-fluid carousel-hero-img" style="max-height: 360px;">
                </div>
            </div>
        </div>
    </div>

    <section class="bg-light py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <h2 class="h3 text-success mb-0">Nuestras Sedes Oficiales</h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('listaCentrosDeportivosuser') }}" class="btn btn-outline-success btn-sm">Todas</a>
                    @foreach ($ciudades as $ciudad)
                        <a href="{{ route('listaCentrosDeportivosuser', ['ciudad' => $ciudad]) }}" class="btn btn-success btn-sm">
                            {{ $ciudad }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row">
                @foreach ($centrosDeportivos as $centroDeportivo)
                    <div class="col-12 col-sm-6 col-lg-3 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('img/' . ($centroDeportivo->imagen ?: 'estadio1.webp')) }}" class="card-img-top" alt="{{ $centroDeportivo->nombre }}" style="height: 190px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h5 text-success">{{ $centroDeportivo->nombre }}</h3>
                                <p class="small text-muted mb-2">{{ $centroDeportivo->municipio?->nombre }}</p>
                                <p class="small mb-3 flex-grow-1">{{ $centroDeportivo->descripcion }}</p>
                                <a href="{{ route('listarCancha', ['centro_deportivo_id' => $centroDeportivo->id]) }}" class="btn btn-primary btn-sm w-100">
                                    Ver Canchas
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
