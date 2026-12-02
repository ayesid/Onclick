<nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Navegación cliente">
    <div class="container">
        <a class="hero-img-wrap" href="{{ route('home') }}">
            <img src="{{ asset('img/logo-removebg-preview.png') }}" alt="Onclick" class="img-fluid" style="width: 100px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                <li><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                <li><a class="nav-link" href="{{ route('listaCentrosDeportivosuser') }}">Centros Deportivos</a></li>
                <li><a class="nav-link" href="{{ route('Reservas.listar') }}">Mis Reservas</a></li>
                <li><a class="nav-link" href="{{ route('Nosotros') }}">Nosotros</a></li>
                <li><a class="nav-link" href="{{ route('Servicios') }}">Servicios</a></li>
            </ul>
            <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-md-4 align-items-center">
                <li>
                    <a class="nav-link" href="{{ route('profile.edit') }}" title="Mi Perfil">
                        <img src="{{ asset('images/user.svg') }}" alt="Perfil">
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="{{ route('Reservas.listar') }}" title="Mis Reservas">
                        <img src="{{ asset('images/cart.svg') }}" alt="Reservas">
                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link text-white" style="text-decoration: none;">
                            Cerrar Sesión
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
