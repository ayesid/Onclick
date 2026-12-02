<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="{{ asset('img/logo-removebg-preview.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <title>Onclick | Servicios</title>
</head>
<body>
    @include('partials.navbar-client')

    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Servicios</h1>
                        <p class="mb-4">En Onclick ofrecemos reserva en tiempo real, comprobantes digitales y disponibilidad sincronizada.</p>
                        <p>
                            <a href="{{ route('listaCentrosDeportivosuser') }}" class="btn btn-secondary me-2">Reserva tu cancha</a>
                            <a href="{{ route('home') }}" class="btn btn-white-outline">Explorar</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('img/8-removebg-preview.png') }}" alt="Servicios Onclick" class="img-fluid" width="720">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row my-5">
                <div class="col-6 col-lg-3 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/truck.svg') }}" alt="Accesorios" class="img-fluid"></div>
                        <h3>Canchas equipadas</h3>
                        <p>Reserva con balón, petos e iluminación profesional.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/bag.svg') }}" alt="Torneos" class="img-fluid"></div>
                        <h3>Organización de Torneos</h3>
                        <p>Espacios ideales para campeonatos y encuentros.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/support.svg') }}" alt="Soporte" class="img-fluid"></div>
                        <h3>Promociones y Descuentos</h3>
                        <p>Tarifas competitivas en horarios diurnos y nocturnos.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3 mb-4">
                    <div class="feature">
                        <div class="icon"><img src="{{ asset('images/return.svg') }}" alt="Historial" class="img-fluid"></div>
                        <h3>Historial de Reservas</h3>
                        <p>Consulta tus reservas activas y comprobantes digitales.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
