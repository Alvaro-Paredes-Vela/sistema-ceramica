<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Tu Hogar Cerámica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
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
            --text-strong: #F5F5F5;
            --glow-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        .brick-rectangular {
            background-image:
                linear-gradient(to right, #000 1px, transparent 1px),
                linear-gradient(to right, #000 1px, transparent 1px),
                linear-gradient(to right, transparent 39px, #000 1px, transparent 1px),
                linear-gradient(to bottom, #000 1px, transparent 1px),
                linear-gradient(to bottom, #000 1px, transparent 1px),
                linear-gradient(135deg, #CD853F 0%, #D2691E 50%, #B8860B 100%);
            background-size: 80px 100%, 80px 100%, 80px 100%, 100% 30px, 100% 30px, 100% 100%;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-light) !important;
        }

        .navbar {
            background: var(--dark-surface) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            border-bottom: 1px solid var(--secondary-color);
            padding: 1rem 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .navbar-brand img {
            width: 120px !important;
            height: 120px !important;
            border-radius: 50%;
            object-fit: cover;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
            transition: all 0.4s;
        }

        .navbar-brand:hover img {
            transform: scale(1.15);
            filter: drop-shadow(0 0 30px rgba(212, 175, 55, 0.9));
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-main {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 2.2rem;
            color: white !important;
            letter-spacing: 3px;
            margin: 0;
        }

        .logo-company {
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
            font-size: 1rem;
            color: var(--primary-color) !important;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin: 0;
        }

        .nav-link {
            color: var(--text-strong) !important;
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            text-shadow: 0 0 10px var(--primary-color);
        }

        .btn-volver {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: #000 !important;
            font-weight: 600;
            padding: 0.5rem 1.8rem;
            border-radius: 25px;
            font-size: 1rem;
            box-shadow: var(--glow-shadow);
            transition: all 0.3s;
        }

        .btn-volver:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.6);
        }

        .titulo-negro {
            color: #000 !important;
            font-weight: 900;
        }

        footer {
            background: var(--dark-surface);
            border-top: 1px solid var(--secondary-color);
        }

        /* Estilos específicos para Contacto */
        .contacto-card {
            background: var(--dark-card);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
            border: 1px solid var(--primary-color);
        }

        .form-control,
        .form-select {
            background-color: #2A2A2A;
            border: 1px solid var(--primary-color);
            color: white;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #333;
            border-color: var(--accent-color);
            box-shadow: 0 0 15px rgba(255, 107, 53, 0.4);
            color: white;
        }

        .btn-enviar {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: black;
            font-weight: bold;
            padding: 12px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            box-shadow: var(--glow-shadow);
        }

        .btn-enviar:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.6);
        }

        .info-contacto i {
            color: var(--primary-color);
            font-size: 1.8rem;
            margin-right: 15px;
        }
    </style>
</head>

<body class="brick-rectangular">

    @if (!Session::has('cliente_id'))
        <script>
            window.location.href = "{{ route('public.login') }}";
        </script>
    @endif

    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('img/logo-ceramica.jpg') }}" alt="Tu Hogar Cerámica">
                    <div class="logo-text">
                        <span class="logo-main">TU HOGAR</span>
                        <span class="logo-company">cerámica de calidad</span>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-3">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link"
                                href="{{ route('public.producto.lista') }}">Productos</a></li>
                        <li class="nav-item"><a class="nav-link text-warning fw-bold"
                                href="{{ route('public.contacto') }}">Contacto</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.blog') }}">Blog</a></li>
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link btn-volver d-flex align-items-center gap-2">
                                <i class="bi bi-arrow-left-circle"></i> Volver
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5">
        <div class="container">
            <h2
                class="text-center display-4 fw-bold titulo-negro mb-5 d-flex align-items-center justify-content-center gap-3">
                Contáctanos
            </h2>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
                    <strong>¡Éxito!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contacto-card">
                        <div class="row">
                            <!-- Formulario -->
                            <div class="col-md-7">
                                <h4 class="text-warning mb-4">Envíanos tu mensaje</h4>
                                <form action="{{ route('public.contacto.enviar') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Nombre completo</label>
                                        <input type="text" class="form-control" name="nombre" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Teléfono / WhatsApp</label>
                                        <input type="text" class="form-control" name="telefono" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Correo electrónico</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Asunto</label>
                                        <select class="form-select" name="asunto" required>
                                            <option value="">Selecciona un motivo</option>
                                            <option value="cotizacion">Cotización de productos</option>
                                            <option value="pedido">Realizar pedido</option>
                                            <option value="visita">Visita a showroom</option>
                                            <option value="otro">Otro</option>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label">Mensaje</label>
                                        <textarea class="form-control" rows="5" name="mensaje" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-enviar w-100">
                                        Enviar Mensaje
                                    </button>
                                </form>
                            </div>

                            <!-- Información de contacto -->
                            <div class="col-md-5 text-white">
                                <h4 class="text-warning mb-4">Información de contacto</h4>
                                <div class="info-contacto mb-4">
                                    <p><i class="bi bi-whatsapp"></i> <strong>WhatsApp:</strong> +591 716-63864</p>
                                    <p><i class="bi bi-telephone-fill"></i> <strong>Teléfono:</strong> (2) 248-5678</p>
                                    <p><i class="bi bi-envelope-fill"></i> <strong>Email:</strong>
                                        Ceramica@gmail.com.com</p>
                                    <p><i class="bi bi-geo-alt-fill"></i> <strong>Dirección:</strong> Av. Finor Nro.
                                        1234
                                    </p>
                                    <p><i class="bi bi-clock-fill"></i> <strong>Horario:</strong> Lun-Sáb 8:30 - 18:30
                                    </p>
                                </div>
                                <div class="text-center mt-4">
                                    <img src="{{ asset('img/ubicacion-1.png') }}" alt="Ubicación"
                                        class="img-fluid rounded" style="max-height: 200px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4">
        <p class="mb-0">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

</body>

</html>
