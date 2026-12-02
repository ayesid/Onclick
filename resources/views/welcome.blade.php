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
    <title>Onclick | Inicio</title>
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
                    <li>
                        <a class="nav-link" href="{{ route('login') }}" title="Iniciar sesión">
                            <img src="{{ asset('images/user.svg') }}" alt="Acceso">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="{{ asset('img/9-removebg-preview.png') }}" alt="Jugador Onclick" width="500">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <img class="img-fluid" src="{{ asset('img/logo-removebg-preview.png') }}" alt="Logo Onclick" width="100">
                                <h1 class="h1 text-success"><b>ONCLICK</b> <br>"Sintéticas a un click"</h1>
                                <h3 class="h2">Fácil y seguro</h3>
                                <p>Reserva canchas sintéticas en Cali, Popayán, Bogotá y Medellín en tiempo real.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="{{ asset('img/1-removebg-preview.png') }}" alt="Reserva rápida" style="height: 400px;">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left">
                                <h1 class="h1 text-success">Reserva tu cancha sin complicaciones</h1>
                                <h3 class="h2">Consulta disponibilidad al instante</h3>
                                <p>Elige tu sede favorita y agenda en cuestión de segundos.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="{{ asset('img/5-removebg-preview.png') }}" alt="Mejores sedes" style="height: 400px;">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left">
                                <h1 class="h1 text-success">Reserva rápido, fácil y seguro</h1>
                                <h3 class="h2">Sincronizado en Web, Escritorio y Móvil</h3>
                                <p>Sin reservas duplicadas y con confirmación inmediata.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="prev" aria-label="Anterior">
            <i class="fas fa-chevron-left"></i>
        </a>
        <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="next" aria-label="Siguiente">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="product-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                    <h2 class="mb-4 section-title">Eventos y promociones</h2>
                    <p class="mb-4">Contamos con canchas sintéticas para que disfrutes con tu grupo de amigos en alquiler por horas y torneos.</p>
                    <p><a href="{{ route('listaCentrosDeportivosWelcome') }}" class="btn btn-primary">Reservar cancha</a></p>
                </div>
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                    <a class="product-item" href="{{ route('seservicios') }}">
                        <img src="{{ asset('img/promocion1.jpg') }}" alt="Promo 1" class="img-fluid product-thumbnail">
                        <h3 class="product-title">Promo 1</h3>
                        <strong class="product-price">50% dto</strong>
                        <span class="icon-cross"><img src="{{ asset('images/cross.svg') }}" alt="" class="img-fluid"></span>
                    </a>
                </div>
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                    <a class="product-item" href="{{ route('seservicios') }}">
                        <img src="{{ asset('img/promo2.jpg') }}" alt="Promo 2" class="img-fluid product-thumbnail">
                        <h3 class="product-title">Promo 2</h3>
                        <strong class="product-price">Puntos</strong>
                        <span class="icon-cross"><img src="{{ asset('images/cross.svg') }}" alt="" class="img-fluid"></span>
                    </a>
                </div>
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                    <a class="product-item" href="{{ route('seservicios') }}">
                        <img src="{{ asset('img/promo3.jpg') }}" alt="Promo 3" class="img-fluid product-thumbnail">
                        <h3 class="product-title">Promo 3</h3>
                        <strong class="product-price">Cliente del mes</strong>
                        <span class="icon-cross"><img src="{{ asset('images/cross.svg') }}" alt="" class="img-fluid"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-6">
                    <h2 class="section-title">Por qué elegirnos</h2>
                    <p>Nuestra aplicación está diseñada para ser intuitiva y fácil de usar para jugadores y administradores.</p>
                    <div class="row my-5">
                        <div class="col-6">
                            <div class="feature">
                                <div class="icon"><img src="{{ asset('images/bag.svg') }}" alt="Pagos" class="img-fluid"></div>
                                <h3>Fácil de pagar</h3>
                                <p>Seguro, fácil y rápido.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature">
                                <div class="icon"><img src="{{ asset('images/support.svg') }}" alt="Disponibilidad" class="img-fluid"></div>
                                <h3>24/7</h3>
                                <p>Reserva a cualquier hora del día.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="img-wrap">
                        <img src="{{ asset('img/can2.jpg') }}" alt="Cancha sintética" class="img-fluid" style="width: 600px; height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
