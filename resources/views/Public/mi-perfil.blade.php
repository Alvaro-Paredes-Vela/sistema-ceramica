<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Tu Hogar</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts para Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <style>
        :root {
            --primary-color: #D4AF37;
            --secondary-color: #B8860B;
            --accent-color: #FF6B35;
            --dark-bg: #0F0F0F;
            --dark-card: #1A1A1A;
            --dark-surface: #2A2A2A;
            --text-light: #FFFFFF;
            --glow-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        .brick-rectangular {
            background-image: linear-gradient(135deg, #CD853F 0%, #D2691E 50%, #B8860B 100%);
            background-size: 100% 100%;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, #CD853F 0%, #D2691E 50%, #B8860B 100%);
            color: var(--text-light);
            min-height: 100vh;
        }

        .navbar {
            background: var(--dark-surface) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            padding: 1rem 0;
            border-bottom: 1px solid var(--secondary-color);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-brand svg {
            width: 120px !important;
            height: 120px !important;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-brand:hover svg {
            transform: scale(1.15);
            filter: drop-shadow(0 0 30px rgba(212, 175, 55, 0.9));
        }

        .logo-main {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 2.2rem;
            color: var(--text-light) !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            letter-spacing: 3px;
            margin-bottom: 0.1rem;
        }

        .logo-company {
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
            font-size: 1rem;
            color: var(--text-light) !important;
            letter-spacing: 4px;
            text-transform: uppercase;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .navbar-nav .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .navbar-nav .nav-link:hover {
            color: #000 !important;
            text-shadow: 0 0 10px var(--primary-color);
        }

        .btn {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            border-radius: 30px;
            padding: 1rem 2rem;
            font-weight: 600;
            color: #000 !important;
            font-size: 1.1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--glow-shadow);
            text-shadow: none;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.6);
            color: #000 !important;
        }

        .btn:active {
            transform: translateY(-12px) scale(0.98);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
            transition: all 0.1s ease;
        }

        .navbar-nav .btn {
            padding: 0.5rem 1.5rem;
            font-size: 1rem;
            border-radius: 25px;
        }

        .navbar-nav .btn:hover {
            transform: translateY(-4px) scale(1.02);
        }

        .navbar-nav .btn:active {
            transform: translateY(-6px) scale(0.99);
        }

        .profile-section {
            padding: 3rem 0;
        }

        .profile-card {
            background: #FFFFFF;
            border: 2px solid var(--primary-color);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--glow-shadow);
            position: relative;
            overflow: hidden;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--primary-color);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
            transition: transform 0.3s ease;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        .profile-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            color: #000;
            margin-bottom: 1.5rem;
        }

        .profile-text {
            color: #000;
            font-size: 1.1rem;
            text-shadow: none;
        }

        .form-label {
            color: #000;
            font-weight: 500;
        }

        .form-control {
            background: #F5F5F5;
            border: 1px solid var(--primary-color);
            color: #000 !important;
            border-radius: 10px;
        }

        .form-control:focus {
            background: #F5F5F5;
            border-color: var(--accent-color);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
            color: #000 !important;
        }

        .alert-success {
            background: #F5F5F5;
            border: 1px solid var(--primary-color);
            color: #000 !important;
        }

        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #a71d2a);
            color: var(--text-light) !important;
        }

        .btn-danger:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 35px rgba(220, 53, 69, 0.6);
            color: var(--text-light) !important;
        }

        footer {
            background: var(--dark-surface);
            border-top: 1px solid var(--secondary-color);
        }

        footer p {
            color: var(--text-light) !important;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .navbar-brand svg {
                width: 90px !important;
                height: 90px !important;
            }

            .logo-main {
                font-size: 1.8rem;
            }

            .logo-company {
                font-size: 0.8rem;
            }

            .profile-title {
                font-size: 1.8rem;
            }

            .profile-img {
                width: 120px;
                height: 120px;
            }

            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand svg {
                width: 80px !important;
                height: 80px !important;
            }

            .logo-main {
                font-size: 1.6rem;
            }

            .logo-company {
                font-size: 0.7rem;
            }

            .profile-img {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>

<body class="brick-rectangular">
    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- LOGO + NOMBRE DE EMPRESA EXACTAMENTE IGUAL QUE EN HOME -->
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('img/logo-ceramica.jpg') }}" alt="Tu Hogar Cerámica"
                        style="width:120px;height:120px;border-radius:50%;object-fit:cover;" class="shadow-lg">

                    <div class="d-flex flex-column ms-3">
                        <span
                            style="
                        font-family:'Montserrat',sans-serif;
                        font-weight:900;
                        font-size:2.2rem;
                        color:#FFFFFF !important;
                        letter-spacing:3px;
                        text-shadow:2px 2px 4px rgba(0,0,0,0.8);
                    ">TU
                            HOGAR</span>

                        <span
                            style="
                        font-family:'Montserrat',sans-serif;
                        font-weight:400;
                        font-size:1rem;
                        color:#D4AF37 !important;
                        letter-spacing:4px;
                        text-transform:uppercase;
                        text-shadow:1px 1px 2px rgba(0,0,0,0.8);
                    ">cerámica
                            de calidad</span>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        @if (Session::has('cliente_id'))
                            <li class="nav-item">
                                <span class="nav-link text-warning fw-bold">
                                    Bienvenido, {{ Session::get('cliente_nombre') }}
                                </span>
                            </li>
                        @endif

                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link"
                                href="{{ route('public.producto.lista') }}">Productos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.contacto') }}">Contacto</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.blog') }}">Blog</a></li>

                        @if (Session::has('cliente_id'))
                            <li class="nav-item">
                                <a class="nav-link btn btn-warning text-dark fw-bold"
                                    href="{{ route('public.dashboard') }}">
                                    Mi Perfil
                                </a>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('public.logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="nav-link btn btn-outline-danger">
                                        Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link btn btn-warning text-dark"
                                    href="{{ route('public.login') }}">Iniciar Sesión</a></li>
                            <li class="nav-item"><a class="nav-link btn btn-outline-warning"
                                    href="{{ route('public.register') }}">Registrarse</a></li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <!-- Main Content -->
    <main>
        <section class="profile-section">
            <div class="container">
                <h2 class="text-center profile-title">Mi Perfil</h2>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="profile-card">
                            <div class="text-center mb-4">
                                @if ($cliente->foto)
                                    <img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto de perfil"
                                        class="profile-img">
                                @else
                                    <img src="https://via.placeholder.com/150" alt="Foto de perfil" class="profile-img">
                                @endif
                            </div>
                            <!-- Formulario de Actualización -->
                            <form action="{{ route('public.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto de Perfil</label>
                                    <input type="file" class="form-control" id="foto" name="foto"
                                        accept="image/*">
                                    @error('foto')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre" class="form-label">Nombre</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre"
                                            value="{{ old('nombre', $cliente->nombre) }}" required>
                                        @error('nombre')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="paterno" class="form-label">Apellido Paterno</label>
                                        <input type="text" class="form-control" id="paterno" name="paterno"
                                            value="{{ old('paterno', $cliente->paterno) }}" required>
                                        @error('paterno')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="materno" class="form-label">Apellido Materno</label>
                                        <input type="text" class="form-control" id="materno" name="materno"
                                            value="{{ old('materno', $cliente->materno) }}" required>
                                        @error('materno')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="correo" class="form-label">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="correo" name="correo"
                                            value="{{ old('correo', $cliente->correo) }}" required>
                                        @error('correo')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono</label>
                                        <input type="text" class="form-control" id="telefono" name="telefono"
                                            value="{{ old('telefono', $cliente->telefono) }}" required>
                                        @error('telefono')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="direccion" class="form-label">Dirección</label>
                                        <input type="text" class="form-control" id="direccion" name="direccion"
                                            value="{{ old('direccion', $cliente->direccion) }}" required>
                                        @error('direccion')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn">Actualizar Perfil</button>
                                </div>
                            </form>
                            <!-- Formulario de Eliminación -->
                            <!-- FORMULARIO DE ELIMINAR CUENTA - CORRECTO -->
                            <form action="{{ route('public.destroy') }}" method="POST"
                                onsubmit="return confirm('¿Estás 100% seguro de eliminar tu cuenta para siempre?\n\nEsta acción NO se puede deshacer.');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-lg mt-4">
                                    Eliminar Mi Cuenta
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="text-center py-4">
        <p class="mb-0">&copy; 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>
</body>

</html>
