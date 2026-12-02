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
    <title>Onclick | Nosotros</title>
</head>
<body>
    <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Navegación principal">
        <div class="container">
            <a class="hero-img-wrap" href="{{ route('homes') }}">
                <img src="{{ asset('img/logo_sinfondo.png') }}" alt="Onclick" class="img-fluid" style="width: 100px;">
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

    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Acerca de nosotros</h1>
                        <p class="mb-4">Plataforma diseñada para conectar jugadores con los mejores centros deportivos sintéticos del país.</p>
                        <p>
                            <a href="{{ route('listaCentrosDeportivosWelcome') }}" class="btn btn-secondary me-2">Reservar</a>
                            <a href="{{ route('homes') }}" class="btn btn-white-outline">Inicio</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('img/1-removebg-preview.png') }}" alt="Onclick" class="img-fluid" width="700">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="section-title">Nuestro equipo de desarrollo</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12 col-md-4 mb-4 text-center">
                    <img src="{{ asset('images/yesid.jpg') }}" alt="Yesid Arroyo" class="img-fluid mb-3 rounded">
                    <h3>Yesid Arroyo Sánchez</h3>
                    <span class="d-block position mb-2">Desarrollador de software</span>
                </div>
                <div class="col-12 col-md-4 mb-4 text-center">
                    <img src="{{ asset('images/heider.webp') }}" alt="Heider Palmett" class="img-fluid mb-3 rounded">
                    <h3>Heider Palmett</h3>
                    <span class="d-block position mb-2">Documentador</span>
                </div>
                <div class="col-12 col-md-4 mb-4 text-center">
                    <img src="{{ asset('images/yesid.jpg') }}" alt="Nelson Serrano" class="img-fluid mb-3 rounded">
                    <h3>Nelson Serrano Alba</h3>
                    <span class="d-block position mb-2">Desarrollador de software</span>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
