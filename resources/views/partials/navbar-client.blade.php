<nav class="custom-navbar navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Navegación cliente">
    <div class="container">
        <a class="hero-img-wrap" href="{{ route('home') }}">
            <img src="{{ asset('img/logo-removebg-preview.png') }}" alt="Onclick" class="img-fluid" style="width: 100px;">
        </a>
        <button class="navbar-toggler text-white border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-lg-0">
                <li><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                <li><a class="nav-link" href="{{ route('listaCentrosDeportivosuser') }}">Centros Deportivos</a></li>
                <li><a class="nav-link" href="{{ route('Reservas.listar') }}">Mis Reservas</a></li>
                <li><a class="nav-link" href="{{ route('Nosotros') }}">Nosotros</a></li>
                <li><a class="nav-link" href="{{ route('Servicios') }}">Servicios</a></li>
            </ul>
            <ul class="custom-navbar-cta navbar-nav mb-2 mb-lg-0 ms-lg-4 align-items-lg-center">
                <li>
                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('profile.edit') }}" title="Mi Perfil">
                        <img src="{{ asset('images/user.svg') }}" alt="Perfil">
                        <span class="d-lg-none text-white">Mi Perfil</span>
                    </a>
                </li>
                <li>
                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('Reservas.listar') }}" title="Mis Reservas">
                        <img src="{{ asset('images/cart.svg') }}" alt="Reservas">
                        <span class="d-lg-none text-white">Mis Reservas</span>
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-brand-logout btn-sm">
                            Cerrar Sesión
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
