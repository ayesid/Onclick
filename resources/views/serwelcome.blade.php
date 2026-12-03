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
    <title>Onclick | Servicios</title>
</head>
<body>
    @include('partials.navbar-public')

    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center g-4">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Servicios</h1>
                        <p class="mb-4">Reserva canchas sintéticas por horas, organiza torneos y consulta disponibilidad en tiempo real.</p>
                        <p class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('listaCentrosDeportivosWelcome') }}" class="btn btn-on-dark">Reserva tu cancha</a>
                            <a href="{{ route('homes') }}" class="btn btn-white-outline">Explorar</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('img/8-removebg-preview.png') }}" alt="Servicios Onclick" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row my-5 justify-content-center g-4">
                <div class="col-12 col-sm-6 col-lg-4 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/truck.svg') }}" alt="Accesorios" class="img-fluid"></div>
                        <h3>Canchas equipadas</h3>
                        <p>Reserva con balón, petos e iluminación profesional.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/bag.svg') }}" alt="Torneos" class="img-fluid"></div>
                        <h3>Organización de Torneos</h3>
                        <p>Espacios ideales para campeonatos empresariales y locales.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/return.svg') }}" alt="Historial" class="img-fluid"></div>
                        <h3>Comprobantes digitales</h3>
                        <p>Consulta tu historial y código único de reserva.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
