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
    <title>Onclick | Inicio</title>
</head>
<body>
    @include('partials.navbar-public')

    <div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="container">
                    <div class="row p-3 p-md-5 align-items-center">
                        <div class="mx-auto col-12 col-md-8 col-lg-6 order-lg-last text-center mb-3 mb-lg-0">
                            <img class="img-fluid carousel-hero-img" src="{{ asset('img/9-removebg-preview.png') }}" alt="Jugador Onclick" style="max-height: 420px;">
                        </div>
                        <div class="col-12 col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center w-100">
                                <img class="img-fluid mb-2" src="{{ asset('img/logo-removebg-preview.png') }}" alt="Logo Onclick" style="width: 90px;">
                                <h1 class="h2 h1-lg text-success"><b>ONCLICK</b> <br>"Sintéticas a un click"</h1>
                                <h3 class="h4 h3-md">Fácil y seguro</h3>
                                <p>Reserva canchas sintéticas en Cali, Popayán, Bogotá y Medellín en tiempo real.</p>
                                <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
                                    <a href="{{ route('listaCentrosDeportivosWelcome') }}" class="btn btn-primary">Agendar ahora</a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Iniciar Sesión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-3 p-md-5 align-items-center">
                        <div class="mx-auto col-12 col-md-8 col-lg-6 order-lg-last text-center mb-3 mb-lg-0">
                            <img class="img-fluid carousel-hero-img" src="{{ asset('img/1-removebg-preview.png') }}" alt="Reserva rápida" style="max-height: 400px;">
                        </div>
                        <div class="col-12 col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left w-100">
                                <h1 class="h2 text-success">Reserva tu cancha sin complicaciones</h1>
                                <h3 class="h4">Consulta disponibilidad al instante</h3>
                                <p>Elige tu sede favorita y agenda en cuestión de segundos.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-3 p-md-5 align-items-center">
                        <div class="mx-auto col-12 col-md-8 col-lg-6 order-lg-last text-center mb-3 mb-lg-0">
                            <img class="img-fluid carousel-hero-img" src="{{ asset('img/5-removebg-preview.png') }}" alt="Mejores sedes" style="max-height: 400px;">
                        </div>
                        <div class="col-12 col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left w-100">
                                <h1 class="h2 text-success">Reserva rápido, fácil y seguro</h1>
                                <h3 class="h4">Sincronizado en Web, Escritorio y Móvil</h3>
                                <p>Sin reservas duplicadas y con confirmación inmediata.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev text-decoration-none w-auto ps-2 ps-md-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="prev" aria-label="Anterior">
            <i class="fas fa-chevron-left"></i>
        </a>
        <a class="carousel-control-next text-decoration-none w-auto pe-2 pe-md-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="next" aria-label="Siguiente">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between align-items-center g-4">
                <div class="col-12 col-lg-6">
                    <h2 class="section-title">Por qué elegirnos</h2>
                    <p>Nuestra aplicación está diseñada para ser intuitiva y fácil de usar para jugadores y administradores.</p>
                    <div class="row my-4">
                        <div class="col-12 col-sm-6">
                            <div class="feature">
                                <div class="icon"><img src="{{ asset('images/bag.svg') }}" alt="Pagos" class="img-fluid"></div>
                                <h3>Fácil de pagar</h3>
                                <p>Seguro, fácil y rápido.</p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="feature">
                                <div class="icon"><img src="{{ asset('images/support.svg') }}" alt="Disponibilidad" class="img-fluid"></div>
                                <h3>24/7</h3>
                                <p>Reserva a cualquier hora del día.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="img-wrap">
                        <img src="{{ asset('img/can2.jpg') }}" alt="Cancha sintética" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
