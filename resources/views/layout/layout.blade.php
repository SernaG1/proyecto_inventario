<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        /* PALETA */
        :root {
            --negro: #0B0C0C;
            --gris-oscuro: #1A1A1A;
            --gris-medio: #2E2E2E;
            --gris-claro: #D9D9D9;
            --verde: #00A878;
        }

        body {
            background: linear-gradient(135deg, var(--gris-oscuro), var(--negro));
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--gris-claro);
        }

        /* NAVBAR */
        .navbar {
            background-color: var(--negro);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        }

        .navbar-brand, 
        .nav-link {
            color: var(--gris-claro) !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover, 
        .nav-link.active {
            color: var(--verde) !important;
            background-color: rgba(0, 168, 120, 0.1);
            border-radius: 6px;
        }

        /* CONTENIDO */
        main {
            padding: 2rem;
            background-color: var(--gris-oscuro);
            margin-top: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }

        /* FOOTER */
        footer {
            text-align: center;
            color: var(--gris-claro);
            padding: 1rem;
            font-size: 0.9rem;
            opacity: 0.6;
        }

        /* BOTÓN LOGOUT */
        button.nav-link {
            color: var(--gris-claro) !important;
        }

        button.nav-link:hover {
            color: var(--verde) !important;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">

            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-boxes-stacked me-2"></i>
                Sistema de Gestion de inventarios
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarInventario">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarInventario">

                @auth
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                    <!-- Productos -->
                    <li class="nav-item"> 
                        <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" 
                           href="{{ route('products.index') }}">
                            <i class="fa-solid fa-tags me-1"></i> Productos
                        </a>
                    </li>

                    <!-- Movimientos -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('movements.index') ? 'active' : '' }}" 
                           href="{{ route('movements.index') }}">
                            <i class="fa-solid fa-right-left me-1"></i> Movimientos
                        </a>
                    </li>

                    <!-- Cerrar Sesión -->
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn nav-link text-white border-0 bg-transparent p-0">
                                <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
                            </button>
                        </form>
                    </li>

                </ul>
                @endauth

                @guest
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Iniciar sesión
                        </a>
                    </li>
                </ul>
                @endguest

            </div>
        </div>
    </nav>

    <!-- CONTENIDO -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
