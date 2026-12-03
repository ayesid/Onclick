<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Onclick | Panel Administrador</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link rel="icon" href="{{ asset('img/logo_sinfondo.png') }}" type="image/x-icon" />

    <script src="{{ asset('atlantis/assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: { families: ["Lato:300,400,700,900"] },
            custom: {
                families: ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["{{ asset('atlantis/assets/css/fonts.min.css') }}"]
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <link rel="stylesheet" href="{{ asset('atlantis/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('atlantis/assets/css/atlantis.min.css') }}">

    <style>
        :root {
            --btn-brand-bg: #3b5d50;
            --btn-brand-hover: #314d43;
            --btn-brand-active: #284037;
            --btn-brand-border: #3b5d50;
            --btn-brand-text: #ffffff;
            --btn-brand-soft-bg: rgba(59, 93, 80, 0.12);
            --btn-brand-focus: rgba(59, 93, 80, 0.28);
        }
        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }
        .btn {
            border-radius: 9999px !important;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-primary,
        .btn-success {
            background-color: var(--btn-brand-bg) !important;
            border-color: var(--btn-brand-border) !important;
            color: var(--btn-brand-text) !important;
        }
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-success:hover,
        .btn-success:focus {
            background-color: var(--btn-brand-hover) !important;
            border-color: var(--btn-brand-hover) !important;
            color: var(--btn-brand-text) !important;
            box-shadow: 0 0 0 0.2rem var(--btn-brand-focus) !important;
        }
        .btn-secondary,
        .btn-outline-primary,
        .btn-outline-secondary,
        .btn-outline-success {
            background-color: #ffffff !important;
            border: 1.5px solid var(--btn-brand-border) !important;
            color: var(--btn-brand-bg) !important;
        }
        .btn-secondary:hover,
        .btn-secondary:focus,
        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-secondary:hover,
        .btn-outline-secondary:focus,
        .btn-outline-success:hover,
        .btn-outline-success:focus {
            background-color: var(--btn-brand-soft-bg) !important;
            border-color: var(--btn-brand-hover) !important;
            color: var(--btn-brand-hover) !important;
            box-shadow: 0 0 0 0.2rem var(--btn-brand-focus) !important;
        }
        .btn-brand-logout {
            background-color: var(--btn-brand-bg) !important;
            color: #ffffff !important;
            border: 1.5px solid #ffffff !important;
            border-radius: 9999px !important;
        }
        .btn-brand-logout:hover,
        .btn-brand-logout:focus,
        .btn-brand-logout:active {
            background-color: rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
            border-color: #ffffff !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.22) !important;
        }
        .form-group label,
        .form-check label {
            white-space: normal;
        }
        .main-header .logo-header .navbar-toggler,
        .main-header .logo-header .navbar-toggler:hover,
        .main-header .logo-header .navbar-toggler:focus,
        .main-header .logo-header .navbar-toggler:active,
        .main-header .logo-header .sidenav-toggler,
        .main-header .logo-header .sidenav-toggler:hover,
        .main-header .logo-header .sidenav-toggler:focus,
        .main-header .logo-header .sidenav-toggler:active,
        .main-header .logo-header .topbar-toggler,
        .main-header .logo-header .topbar-toggler:hover,
        .main-header .logo-header .topbar-toggler:focus,
        .main-header .logo-header .topbar-toggler:active,
        .main-header .logo-header .more,
        .main-header .logo-header .more:hover,
        .main-header .logo-header .more:focus,
        .main-header .logo-header .more:active,
        .main-header .logo-header .btn-toggle,
        .main-header .logo-header .btn-toggle:hover,
        .main-header .logo-header .btn-toggle:focus,
        .main-header .logo-header .btn-toggle:active,
        .main-header .logo-header .navbar-toggler-icon,
        .main-header .logo-header .navbar-toggler i,
        .main-header .logo-header .sidenav-toggler i,
        .main-header .logo-header .topbar-toggler i,
        .main-header .logo-header .more i,
        .main-header .logo-header .btn-toggle i,
        .main-header .logo-header .icon-menu,
        .main-header .logo-header .icon-menu::before,
        .main-header .logo-header .icon-options-vertical,
        .main-header .logo-header .icon-options-vertical::before,
        .main-header .logo-header .fa-bars,
        .main-header .logo-header .fa-bars::before,
        .main-header .logo-header .fa-ellipsis-v,
        .main-header .logo-header .fa-ellipsis-v::before,
        .main-header .logo-header .gg-menu-left,
        .main-header .logo-header .gg-more-vertical-alt {
            color: #ffffff !important;
            opacity: 1 !important;
            fill: #ffffff !important;
            stroke: #ffffff !important;
        }
        .main-header .logo-header .navbar-toggler-icon {
            background-image: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .main-header .logo-header .navbar-toggler,
        .main-header .logo-header .sidenav-toggler,
        .main-header .logo-header .topbar-toggler {
            border-color: rgba(255, 255, 255, 0.75) !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-header">
            <div class="logo-header" style="background: #3b5d50!important;">
                <a href="{{ route('admin.dashboard') }}" class="logo">
                    <img src="{{ asset('img/logo_sinfondo.png') }}" alt="Onclick Logo" class="navbar-brand" style="width: 28%">
                </a>
                <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Alternar navegación">
                    <span class="navbar-toggler-icon"><i class="icon-menu"></i></span>
                </button>
                <button class="topbar-toggler more" type="button" aria-label="Más opciones"><i class="icon-options-vertical"></i></button>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar" type="button" aria-label="Alternar barra lateral">
                        <i class="icon-menu"></i>
                    </button>
                </div>
            </div>

            <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
                <div class="container-fluid">
                    <span class="text-white font-weight-bold d-none d-md-inline">
                        Panel Administrativo Onclick
                    </span>
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item mr-2">
                            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-brand-logout">
                                <i class="fas fa-user mr-1"></i> Mi Perfil
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-brand-logout">
                                    Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="sidebar sidebar-style-2">
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <div class="user">
                        <div class="info">
                            <a href="{{ route('profile.edit') }}">
                                <span>
                                    {{ auth()->user()->name }} {{ auth()->user()->apellido }}
                                    <span class="user-level">{{ auth()->user()->getRoleName() }}</span>
                                </span>
                            </a>
                            <div class="clearfix"></div>
                        </div>
                    </div>

                    <ul class="nav nav-primary">
                        <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-section">
                            <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                            <h4 class="text-section">Gestión</h4>
                        </li>

                        <li class="nav-item {{ request()->routeIs('centroDeportivo.*') ? 'active' : '' }}">
                            <a data-toggle="collapse" href="#centroDeportivo">
                                <i class="fas fa-building"></i>
                                <p>Centros Deportivos</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('centroDeportivo.*') ? 'show' : '' }}" id="centroDeportivo">
                                <ul class="nav nav-collapse">
                                    <li class="{{ request()->routeIs(['centroDeportivo.create', 'centroDeportivo.store']) ? 'active' : '' }}">
                                        <a href="{{ route('centroDeportivo.create') }}">
                                            <span class="sub-item">Crear Centro Deportivo</span>
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs(['centroDeportivo.listar', 'centroDeportivo.edit']) ? 'active' : '' }}">
                                        <a href="{{ route('centroDeportivo.listar') }}">
                                            <span class="sub-item">Gestionar Sedes</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item {{ request()->routeIs('canchas.*') ? 'active' : '' }}">
                            <a data-toggle="collapse" href="#canchas">
                                <i class="fas fa-futbol"></i>
                                <p>Canchas</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('canchas.*') ? 'show' : '' }}" id="canchas">
                                <ul class="nav nav-collapse">
                                    <li class="{{ request()->routeIs(['canchas.create', 'canchas.store']) ? 'active' : '' }}">
                                        <a href="{{ route('canchas.create') }}">
                                            <span class="sub-item">Crear Cancha</span>
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs(['canchas.listar', 'canchas.edit']) ? 'active' : '' }}">
                                        <a href="{{ route('canchas.listar') }}">
                                            <span class="sub-item">Gestionar Canchas</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.reservas.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.reservas.index') }}">
                                <i class="fas fa-calendar-check"></i>
                                <p>Reservas</p>
                            </a>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.pagos.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.pagos.index') }}">
                                <i class="fas fa-money-bill-wave"></i>
                                <p>Pagos</p>
                            </a>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.usuarios.index') }}">
                                <i class="fas fa-users-cog"></i>
                                <p>Usuarios / Roles</p>
                            </a>
                        </li>

                        <li class="nav-item d-lg-none">
                            <a href="{{ route('profile.edit') }}">
                                <i class="fas fa-user"></i>
                                <p>Mi Perfil</p>
                            </a>
                        </li>
                        <li class="nav-item d-lg-none px-3 pt-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm btn-block">
                                    Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="main-panel">
            <div class="content">
                <div class="container-fluid pt-3">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning">{{ session('warning') }}</div>
                    @endif
                    @if (isset($errors) && $errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                @yield('content')
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="copyright ml-auto">
                        {{ now()->year }}, &copy; ONCLICK Reservas
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('atlantis/assets/js/core/jquery.3.2.1.min.js') }}"></script>
    <script src="{{ asset('atlantis/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('atlantis/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('atlantis/assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('atlantis/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('atlantis/assets/js/atlantis.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
