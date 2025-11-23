<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Hogar - Cerámica</title>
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
            --text-muted: #E5E5E5;
            --text-strong: #F5F5F5;
            --background-gradient: linear-gradient(135deg, #0F0F0F 0%, #1A1A1A 50%, #2A2A2A 100%);
            --text-shadow: 0 0 0 rgba(0, 0, 0, 0);
            --glow-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        .brick-rectangular {
            background-image:
                linear-gradient(to right, #000000 1px, transparent 1px),
                linear-gradient(to right, #000000 1px, transparent 1px),
                linear-gradient(to right, transparent 39px, #000000 1px, transparent 1px),
                linear-gradient(to bottom, #000000 1px, transparent 1px),
                linear-gradient(to bottom, #000000 1px, transparent 1px),
                linear-gradient(135deg, #CD853F 0%, #D2691E 50%, #B8860B 100%);
            background-size: 80px 100%, 80px 100%, 80px 100%, 100% 30px, 100% 30px, 100% 100%;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            background-color: var(--dark-bg);
            color: var(--text-light) !important;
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

        /* LOGO REAL SIN NINGÚN BORDE EXTRA */
        .navbar-brand img {
            width: 120px !important;
            height: 120px !important;
            border-radius: 50%;
            object-fit: cover;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-brand:hover img {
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
            color: var(--primary-color) !important;
            letter-spacing: 4px;
            text-transform: uppercase;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .navbar-nav .nav-link {
            color: var(--text-strong) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-color) !important;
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
        }

        .btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.6);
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

        .hero {
            background: none;
            min-height: 700px;
            position: relative;
            overflow: hidden;
            animation: fadeIn 1.5s ease-in;
        }

        .hero-content {
            background: none;
            position: relative;
            z-index: 1;
            padding: 5rem 0;
        }

        .hero h1 {
            color: var(--text-light) !important;
            font-weight: 900;
            font-size: 4rem;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.9);
            margin-bottom: 2rem;
        }

        .hero .lead {
            color: var(--text-strong) !important;
            font-size: 1.3rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
            line-height: 1.8;
        }

        .sidebar-card {
            background: linear-gradient(135deg, var(--dark-card), var(--dark-surface));
            border: 2px solid var(--primary-color);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--glow-shadow);
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .sidebar-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .sidebar-card .card-title {
            color: var(--text-light) !important;
            font-size: 1.4rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            margin-bottom: 1.5rem;
        }

        .key-image {
            width: 150px !important;
            height: auto;
            max-width: 100%;
            margin: 0 auto 1rem;
            display: block;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
            transition: transform 0.3s ease;
        }

        .sidebar-card:hover .key-image {
            transform: scale(1.05);
        }

        .sidebar-card .card-text {
            color: var(--primary-color) !important;
            font-size: 1.8rem;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
            margin: 0;
        }

        .card-img-top {
            cursor: pointer !important;
            transition: all 0.3s ease;
            border-radius: 15px 15px 0 0;
        }

        .card-img-top:hover {
            transform: scale(1.02);
            filter: brightness(1.1);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
        }

        .modal-content {
            background: rgba(15, 15, 15, 0.95) !important;
            border: 2px solid var(--primary-color) !important;
            border-radius: 20px !important;
        }

        .modal-header {
            border-bottom: 2px solid var(--primary-color);
            background: var(--dark-surface);
            border-radius: 18px 18px 0 0 !important;
        }

        .modal-header .btn-close {
            filter: invert(1);
            opacity: 0.8;
        }

        .modal-header .btn-close:hover {
            opacity: 1;
        }

        .modal-title {
            color: var(--primary-color) !important;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .modal-body {
            background: var(--dark-bg);
            padding: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-img-large {
            max-width: 90%;
            max-height: 80vh;
            width: auto;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 0 50px rgba(212, 175, 55, 0.5);
        }

        .productos-section {
            background: var(--dark-bg);
            padding: 2rem 0;
        }

        .productos-section h2 {
            color: var(--text-light) !important;
            font-size: 3rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            margin-bottom: 2rem;
        }

        .card {
            background: var(--dark-card);
            border: 1px solid var(--dark-surface);
            transition: all 0.4s ease;
            border-radius: 15px;
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: var(--primary-color);
            box-shadow: var(--glow-shadow);
        }

        .card-title {
            color: var(--primary-color) !important;
            font-size: 1.3rem;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .card-text {
            color: var(--text-strong) !important;
            font-size: 1.1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        footer {
            background: var(--dark-surface);
            border-top: 1px solid var(--secondary-color);
        }

        footer p {
            color: var(--text-strong) !important;
            font-size: 1rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .navbar-brand img {
                width: 90px !important;
                height: 90px !important;
            }

            .logo-main {
                font-size: 1.8rem;
            }

            .logo-company {
                font-size: 0.8rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero .lead {
                font-size: 1.1rem;
            }

            .productos-section h2 {
                font-size: 2rem;
                margin-bottom: 1.5rem;
            }

            .key-image {
                width: 120px !important;
            }

            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }

            .btn:active {
                transform: translateY(-8px) scale(0.98);
            }

            .modal-img-large {
                max-width: 95%;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand img {
                width: 80px !important;
                height: 80px !important;
            }

            .logo-main {
                font-size: 1.6rem;
            }

            .logo-company {
                font-size: 0.7rem;
            }

            .key-image {
                width: 100px !important;
            }

            .productos-section {
                padding: 1.5rem 0;
            }
        }
    </style>
</head>

<body class="brick-rectangular">
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <!-- TU LOGO REAL REDONDO SIN BORDE -->
                    <img src="{{ asset('img/logo-ceramica.jpg') }}" alt="Tu Hogar Cerámica">
                    <!-- Si aún no lo tienes subido, usa esta línea temporalmente:
                    <img src="https://i.imgur.com/0Y8vRjJ.jpg" alt="Tu Hogar Cerámica"> -->

                    <div class="d-flex flex-column">
                        <span class="logo-main">TU HOGAR</span>
                        <span class="logo-company">cerámica de calidad</span>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        @if (Session::has('cliente_id'))
                            <li class="nav-item">
                                <span class="nav-link" style="color: var(--primary-color); font-weight: 600;">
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
                            <li class="nav-item"><a class="nav-link btn" href="{{ route('public.dashboard') }}">Mi
                                    Perfil</a></li>
                            <li class="nav-item">
                                <form action="{{ route('public.logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="nav-link btn">Cerrar Sesión</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link btn" href="{{ route('public.login') }}">Iniciar
                                    Sesión</a></li>
                            <li class="nav-item"><a class="nav-link btn"
                                    href="{{ route('public.register') }}">Registrarse</a></li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero brick-rectangular">
            <div class="container hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-2 fw-bold mb-4">Tu Hogar en 180 Días</h1>
                        <p class="lead fs-4">Construimos tu hogar con cerámica de calidad superior, termoeficiente y
                            lista en 6 meses. Ofrecemos modelos exclusivos de cerámica para pisos, paredes y más,
                            garantizando una vida útil de hasta 100 años. El momento es ahora, el hogar de tus sueños te
                            espera.</p>
                        <h1 class="display-2 fw-bold mb-4">Construyendo futuro desde 1936</h1>
                        <p class="lead fs-4">Por más de 88 años, nos hemos comprometido con la sociedad, mejorando
                            continuamente nuestros procesos para ofrecer productos con los más altos estándares de
                            calidad internacional.</p>
                        <a href="https://wa.me/59177817995?text=¡Hola!%20Quiero%20más%20información%20sobre%20Tu%20Hogar%20en%20180%20días%20y%20cerámica%20de%20calidad"
                            class="btn btn-lg mt-4" target="_blank">
                            Conocer Más <i class="bi bi-whatsapp ms-2"></i>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <div class="card sidebar-card text-center">
                            <div class="card-body">
                                <h5 class="card-title">TU HOGAR EN 180 DÍAS</h5>
                                <img src="https://constructoracasa.cl/wp-content/uploads/2015/09/3-caracteri%CC%81sticas-de-la-construccio%CC%81n-de-casas-llave-en-mano.jpeg"
                                    alt="Llave en mano" class="key-image">
                                <p class="card-text">LLAVE EN MANO</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="productos-section">
            <div class="container">
                <h2 class="text-center mb-4">Nuestros Productos de Cerámica</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100">
                            <img src="https://sc04.alicdn.com/kf/H99a9efa384b6490983c29a4f1c0e4b3eu.jpg"
                                class="card-img-top" alt="Cerámica para Pisos" data-bs-toggle="modal"
                                data-bs-target="#imageModal"
                                data-bs-img="https://sc04.alicdn.com/kf/H99a9efa384b6490983c29a4f1c0e4b3eu.jpg"
                                style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">Cerámica para Pisos</h5>
                                <p class="card-text">Diseños exclusivos con alta durabilidad.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <img src="https://azteca.es/wp-content/uploads/2022/03/A_CERVINO_120_01-2-scaled-e1646733441583.jpg"
                                class="card-img-top" alt="Cerámica para Paredes" data-bs-toggle="modal"
                                data-bs-target="#imageModal"
                                data-bs-img="https://azteca.es/wp-content/uploads/2022/03/A_CERVINO_120_01-2-scaled-e1646733441583.jpg"
                                style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">Cerámica para Paredes</h5>
                                <p class="card-text">Estilos modernos y termoeficientes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <img src="http://www.ceramicacoboce.com/wp-content/uploads/2021/10/Pisos-y-paredes-ceramicos-para-banos-Portada-Blog-Ceramica-COBOCE-1.jpg"
                                class="card-img-top" alt="Cerámica Especial" data-bs-toggle="modal"
                                data-bs-target="#imageModal"
                                data-bs-img="http://www.ceramicacoboce.com/wp-content/uploads/2021/10/Pisos-y-paredes-ceramicos-para-banos-Portada-Blog-Ceramica-COBOCE-1.jpg"
                                style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">Cerámica Especial</h5>
                                <p class="card-text">Modelos únicos para
                                    tu hogar.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Vista Detallada - Cerámica</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="" alt="Imagen Grande" class="img-fluid modal-img-large">
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4">
        <p class="mb-0">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageModal = document.getElementById('imageModal');
            imageModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const imgSrc = button.getAttribute('data-bs-img');
                const modalImg = imageModal.querySelector('.modal-img-large');
                modalImg.src = imgSrc;
            });
        });
    </script>
</body>

</html>
