<footer class="footer-section bg-gradient">
    <div class="container relative">
        <div class="sofa-img">
            <img src="{{ asset('img/dosjuga-removebg-preview.png') }}" alt="Jugadores Onclick" class="img-fluid">
        </div>

        <div class="row g-5 mb-5">
            <div class="col-lg-5">
                <div class="mb-4 footer-logo-wrap">
                    <a href="{{ auth()->check() ? route('home') : route('homes') }}" class="footer-logo">
                        Onclick<span>.</span>
                        <div class="hero-img-wrap">
                            <img src="{{ asset('img/logo-removebg-preview.png') }}" alt="Logo Onclick" class="img-fluid" style="width: 100px;">
                        </div>
                    </a>
                </div>
                <p>Reserva canchas sintéticas en Cali, Popayán, Bogotá y Medellín de forma rápida, segura y sincronizada.</p>
            </div>

            <div class="col-lg-7">
                <div class="row links-wrap">
                    <div class="col-6 col-md-4">
                        <ul class="list-unstyled">
                            <li><a href="{{ auth()->check() ? route('home') : route('homes') }}">Inicio</a></li>
                            <li><a href="{{ auth()->check() ? route('listaCentrosDeportivosuser') : route('listaCentrosDeportivosWelcome') }}">Sedes</a></li>
                            <li><a href="{{ auth()->check() ? route('Nosotros') : route('nowelcome') }}">Acerca de Nosotros</a></li>
                            <li><a href="{{ auth()->check() ? route('Servicios') : route('seservicios') }}">Servicios</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4">
                        <ul class="list-unstyled">
                            @auth
                                <li><a href="{{ route('Reservas.listar') }}">Mis Reservas</a></li>
                                <li><a href="{{ route('profile.edit') }}">Mi Perfil</a></li>
                            @else
                                <li><a href="{{ route('login') }}">Iniciar Sesión</a></li>
                                <li><a href="{{ route('register') }}">Registrarse</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-top copyright">
            <div class="row pt-4">
                <div class="col-lg-12 text-center text-lg-start">
                    <p class="mb-2">&copy; {{ now()->year }} Onclick Reservas. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
