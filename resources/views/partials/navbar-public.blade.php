<nav class="custom-navbar navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Navegación principal">
    <div class="container">
        <a class="hero-img-wrap" href="{{ route('homes') }}">
            <img src="{{ asset('img/logo-removebg-preview.png') }}" alt="Onclick" class="img-fluid" style="width: 100px;">
        </a>
        <button class="navbar-toggler text-white border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li><a class="nav-link" href="{{ route('homes') }}">Inicio</a></li>
                <li><a class="nav-link" href="{{ route('listaCentrosDeportivosWelcome') }}">Centros deportivos</a></li>
                <li><a class="nav-link" href="{{ route('nowelcome') }}">Acerca de nosotros</a></li>
                <li><a class="nav-link" href="{{ route('seservicios') }}">Servicios</a></li>
                <li class="mt-2 mt-lg-0">
                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('login') }}" title="Iniciar sesión">
                        <img src="{{ asset('images/user.svg') }}" alt="Acceso">
                        <span class="d-lg-none text-white">Iniciar Sesión</span>
                    </a>
                </li>
                <li class="mt-2 mt-lg-0 d-lg-none">
                    <a class="btn btn-on-dark btn-sm w-100" href="{{ route('listaCentrosDeportivosWelcome') }}">Agendar ahora</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
