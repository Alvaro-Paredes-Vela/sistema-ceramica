<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Tu Hogar Cerámica</title>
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

        .producto-img {
            width: 100%;
            height: 280px;
            object-fit: contain;
            object-position: center;

            border-radius: 20px 20px 0 0;
            transition: none !important;
        }

        .producto-card {
            background: transparent;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }

        .producto-card .p-4 {
            background: rgba(26, 26, 26, 0.95);
            /* gris oscuro con leve transparencia */
            backdrop-filter: blur(5px);
            border-radius: 0 0 20px 20px;
        }

        .producto-card:hover {
            transform: translateY(-20px) scale(1.03);
            box-shadow: 0 30px 60px rgba(212, 175, 55, 0.4);
        }

        .producto-card:hover .producto-img {
            transform: none !important;
        }

        .btn-ver-detalle {
            background: linear-gradient(45deg, #D4AF37, #FF6B35);
            color: black;
            font-weight: bold;
            padding: 10px 24px !important;
            border-radius: 50px;
            font-size: 0.95rem !important;
        }

        .btn-ver-detalle:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(212, 175, 55, 0.7);
        }

        footer {
            background: var(--dark-surface);
            border-top: 1px solid var(--secondary-color);
        }

        /* ESTILOS DEL MODAL ELEGANTE (solo esto es nuevo) */
        .modal-content {
            background: var(--dark-card);
            border: 2px solid var(--primary-color);
            border-radius: 20px;
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.6);
        }

        .modal-header {
            border-bottom: 1px solid var(--primary-color);
        }

        .modal-title {
            color: var(--primary-color);
            font-weight: 900;
        }

        .btn-close {
            filter: invert(1);
        }

        .modal-body img {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            max-height: 400px;
        }

        .precio-unitario {
            font-size: 2.2rem;
            color: var(--primary-color);
            font-weight: 900;
        }

        /* ESTO EMPUJA EL FOOTER AL FINAL DE LA PÁGINA SIEMPRE */
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1 0 auto;
            /* ← ESTO ES LO IMPORTANTE */
        }

        footer {
            flex-shrink: 0;
            background: var(--dark-surface);
            border-top: 1px solid var(--secondary-color);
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
                        <li class="nav-item"><a class="nav-link text-warning fw-bold"
                                href="{{ route('public.producto.lista') }}">Productos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.contacto') }}">Contacto</a></li>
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
            <!-- AQUÍ VAN LOS MENSAJES (dorado y negro, perfecto con tu estilo) -->
            @if (session('success'))
                <div class="alert alert-success border border-warning text-white bg-success bg-opacity-90 shadow-lg mb-4 rounded-4"
                    role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border border-warning text-white bg-danger bg-opacity-90 shadow-lg mb-4 rounded-4"
                    role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                </div>
            @endif
            <h2
                class="text-center display-4 fw-bold titulo-negro mb-5 d-flex align-items-center justify-content-center gap-3">
                <i class="bi bi-box-seam-fill" style="font-size: 2.5rem; color: #000;"></i>
                Todos Nuestros Productos
            </h2>

            @if (!isset($productos) || $productos->count() == 0)
                <div class="text-center py-5">
                    <h4 class="text-muted">Pronto tendremos más productos disponibles</h4>
                </div>
            @else
                <div class="row g-4 g-xl-5 justify-content-center">
                    @foreach ($productos as $p)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-4">
                            <div class="text-center">
                                <!-- IMAGEN (se adapta sola) -->
                                <div class="d-inline-block position-relative">
                                    <img src="{{ asset($p->imagen) }}" alt="{{ $p->nombre }}"
                                        class="img-fluid rounded-4 shadow-lg"
                                        style="max-height: 380px; object-fit: contain; transition: all 0.4s ease;">

                                    <!-- NUEVO BOTÓN COMPRAR → ENVÍA A VISTA CALCULAR -->
                                    <!-- BOTONES EN UNA SOLA FILA -->
                                    <div class="mt-3 px-2">
                                        <div class="d-flex justify-content-center gap-3">
                                            <a href="{{ route('pedido.calcular', $p->id_producto) }}"
                                                class="btn btn-ver-detalle btn-sm px-3 py-2 fw-bold shadow flex-fill flex-md-grow-0">
                                                Comprar
                                            </a>

                                            <button type="button"
                                                class="btn btn-ver-detalle btn-sm px-3 py-2 fw-bold shadow flex-fill flex-md-grow-0"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalProducto{{ $p->id_producto }}">
                                                Ver_Detalle
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Efecto hover bonito -->
                                <style>
                                    .d-inline-block:hover img {
                                        transform: translateY(-10px) scale(1.02);
                                        filter: brightness(1.1);
                                    }

                                    .d-inline-block:hover .btn {
                                        transform: translateY(-8px);
                                        box-shadow: 0 15px 35px rgba(212, 175, 55, 0.6) !important;
                                    }
                                </style>
                            </div>
                        </div>

                        <!-- MODAL ELEGANTE -->
                        <div class="modal fade" id="modalProducto{{ $p->id_producto }}" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ $p->nombre }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset($p->imagen) }}" class="img-fluid mb-4"
                                            alt="{{ $p->nombre }}">

                                        <div class="row text-start mt-4">
                                            <div class="col-md-6">
                                                <p><strong>Categoría:</strong>
                                                    {{ $p->categoria->nombre_cat ?? 'Sin categoría' }}</p>
                                                <p><strong>Tipo:</strong>
                                                    {{ $p->tipoCeramica->nombre ?? 'Sin tipo' }}
                                                </p>
                                                <p><strong>Medida:</strong> {{ $p->medida->ancho_cm }} x
                                                    {{ $p->medida->largo_cm }} cm</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Precio por caja:</strong> Bs
                                                    {{ number_format($p->precio_caja, 2) }}</p>
                                                <p><strong>Piezas por caja:</strong> {{ $p->piezas_por_caja }}</p>
                                                <h3 class="precio-unitario">
                                                    Bs
                                                    {{ number_format($p->precio_caja / $p->piezas_por_caja, 2) }}
                                                    /unidad
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-ver-detalle"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <footer class="text-center py-4 mt-auto">
        <p class="mb-0">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

</body>

</html>
