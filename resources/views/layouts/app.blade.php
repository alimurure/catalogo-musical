<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MusicStore - Ultra Premium</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* FONDO DINÁMICO CON LUCES DE NEÓN ESCONDIDAS (AMBIENTACIÓN DE DISCOTECA) */
        body {
            background-color: #05050f;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(147, 51, 234, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(6, 182, 212, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(245, 158, 11, 0.05) 0%, transparent 50%);
            color: #f8fafc;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* EFECTO DE LUZ DE NEÓN FLOTANTE EN EL FONDO */
        body::before {
            content: "";
            position: absolute;
            top: -10%;
            left: 30%;
            width: 400px;
            height: 400px;
            background: rgba(236, 72, 153, 0.12);
            filter: blur(120px);
            border-radius: 50%;
            z-index: -1;
            pointer-events: none;
        }

        /* NAVBAR ELECTRÓNICA */
        .navbar {
            background: rgba(10, 10, 25, 0.85) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 2px solid rgba(147, 51, 234, 0.3);
            box-shadow: 0 4px 20px rgba(147, 51, 234, 0.15);
        }
        
        .navbar-brand {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            letter-spacing: 2px;
            background: linear-gradient(45deg, #06b6d4, #9333ea, #f59e0b);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientText 4s linear infinite;
        }

        @keyframes gradientText {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #06b6d4 !important;
            text-shadow: 0 0 10px rgba(6, 182, 212, 0.6);
            transform: scale(1.05);
        }

        /* ENCABEZADOS ESTILO JUMBOTRON DE CONCIERTO */
        .bg-dark.text-white.p-4 {
            background: linear-gradient(135deg, rgba(20, 10, 40, 0.8), rgba(10, 10, 25, 0.9)) !important;
            border: 1px solid rgba(147, 51, 234, 0.4) !important;
            box-shadow: 0 0 25px rgba(147, 51, 234, 0.25);
        }

        /* TARJETAS VIP DE ÁLBUMES (CYBER-GLASS) */
        .card {
            background: rgba(20, 20, 35, 0.6) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 20px !important;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: #06b6d4 !important;
            box-shadow: 0 15px 35px rgba(6, 182, 212, 0.3), 0 0 20px rgba(147, 51, 234, 0.2) !important;
        }

        /* CONTENEDORES INTERNOS */
        .bg-white { background-color: rgba(20, 20, 40, 0.5) !important; }
        .bg-light { background-color: rgba(10, 10, 20, 0.7) !important; }

        /* TEXTOS ADAPTADOS PARA PANTALLAS AMOLED */
        .text-dark { color: #ffffff !important; }
        .text-muted { color: #94a3b8 !important; }

        /* BOTONES NEÓN BRILLANTES */
        .btn-warning {
            background: linear-gradient(135deg, #06b6d4, #9333ea) !important;
            border: none !important;
            color: #ffffff !important;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.4);
            transition: all 0.3s ease;
        }
        .btn-warning:hover {
            box-shadow: 0 0 25px #06b6d4, 0 0 10px #9333ea !important;
            color: #ffffff !important;
            transform: translateY(-2px);
        }

        .btn-outline-dark {
            color: #06b6d4 !important;
            border: 1px solid rgba(6, 182, 212, 0.5) !important;
            background: rgba(6, 182, 212, 0.05);
        }
        .btn-outline-dark:hover {
            background: #06b6d4 !important;
            color: #05050f !important;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.4);
        }

        /* BADGES (ETIQUETAS) ELÉCTRICAS */
        .badge.bg-info {
            background-color: rgba(6, 182, 212, 0.15) !important;
            color: #06b6d4 !important;
            border: 1px solid rgba(6, 182, 212, 0.3);
        }
        .bg-success {
            background: linear-gradient(135deg, #10b981, #059669) !important;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
        }

        /* TABLAS CON LÍNEAS NEÓN MUESTRAS */
        .table {
            color: #f1f5f9 !important;
            border-color: rgba(255, 255, 255, 0.05) !important;
        }
        .table-dark {
            --bs-table-bg: #0b0b16 !important;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(147, 51, 234, 0.1) !important;
        }

        /* CAMPOS DE TEXTO NEÓN */
        .form-control, .form-select {
            background-color: rgba(10, 10, 20, 0.8) !important;
            border: 1px solid rgba(147, 51, 234, 0.3) !important;
            color: #ffffff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #06b6d4 !important;
            box-shadow: 0 0 12px rgba(6, 182, 212, 0.4) !important;
        }

        /* ANIMACIÓN DEL VINILO GIPSY */
        .animate-spin {
            animation: spin 4s linear infinite;
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('user.catalogo') }}">
                <i class="bi bi-vynil-fill bi-disc-fill me-2 fs-3 text-cyan animate-spin" style="color: #06b6d4;"></i> 
                <span>MUSIC<span style="color: #f8fafc;">STORE</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('admin/generos*') ? 'active' : '' }}" href="{{ route('admin.generos.index') }}">
                                    <i class="bi bi-tags-fill me-1"></i> Géneros
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('admin/albumes*') ? 'active' : '' }}" href="{{ route('admin.albumes.index') }}">
                                    <i class="bi bi-disc-fill me-1"></i> Álbumes
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('user/catalogo*') ? 'active' : '' }}" href="{{ route('user.catalogo') }}">
                                    <i class="bi bi-grid-3x3-gap-fill me-1"></i> Catálogo
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('user/carrito*') ? 'active' : '' }}" href="{{ route('user.carrito.index') }}">
                                    <i class="bi bi-cart-fill me-1"></i> Carrito
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item ms-lg-3">
                            <a class="nav-link btn btn-sm btn-outline-dark px-3 py-1 text-white border" href="{{ route('perfil.edit') }}">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-link nav-link text-danger border-0">
                                    <i class="bi bi-box-arrow-right text-danger"></i>
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        
        @if(session('success'))
            <div class="alert alert-success bg-success text-white border-0 shadow alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('errors'))
            <div class="alert alert-danger bg-danger text-white border-0 shadow alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('errors') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>