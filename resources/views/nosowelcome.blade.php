<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('img/logo-removebg-preview.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <title>Onclick | Nosotros</title>
</head>
<body>
    @include('partials.navbar-public')

    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center g-4">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Acerca de nosotros</h1>
                        <p class="mb-4">Plataforma diseñada para conectar jugadores con los mejores centros deportivos sintéticos del país.</p>
                        <p class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('listaCentrosDeportivosWelcome') }}" class="btn btn-on-dark">Reservar</a>
                            <a href="{{ route('homes') }}" class="btn btn-white-outline">Inicio</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('img/1-removebg-preview.png') }}" alt="Onclick" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.team-section')

    @include('partials.footer-onclick')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
