<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Tu Hogar Cerámica</title>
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
            font-family: 'Montserrat', sans-serif';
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

        /* Tarjetas del blog */
        .blog-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 20px 20px 0 0;
        }

        .blog-card {
            background: var(--dark-card);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .blog-card:hover {
            transform: translateY(-20px) scale(1.03);
            box-shadow: 0 30px 60px rgba(212, 175, 55, 0.4);
        }

        .blog-card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-title {
            font-size: 1.5rem;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.8rem;
        }

        .blog-meta {
            font-size: 0.9rem;
            color: #aaa;
            margin-bottom: 1rem;
        }

        .blog-excerpt {
            color: #ccc;
            font-size: 0.95rem;
            flex-grow: 1;
            margin-bottom: 1.5rem;
        }

        .btn-leer-mas {
            background: linear-gradient(45deg, #D4AF37, #FF6B35);
            color: black;
            font-weight: bold;
            padding: 10px 28px;
            border-radius: 50px;
            align-self: flex-start;
            font-size: 0.95rem;
        }

        .btn-leer-mas:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(212, 175, 55, 0.7);
        }

        /* Modal */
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
        }

        footer {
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

    <!-- NAVBAR EXACTAMENTE IGUAL A LA VISTA DE PRODUCTOS -->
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
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.contacto') }}">Contacto</a></li>
                        <li class="nav-item"><a class="nav-link text-warning fw-bold"
                                href="{{ route('public.blog') }}">Blog</a></li>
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
                Nuestro Blog
            </h2>

            @php
                $posts = [
                    [
                        'id' => 1,
                        'titulo' => 'Tendencias en cerámica 2025: formatos grandes y acabados mate',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'Los formatos grandes (120x120, 120x260) dominan 2025. El mate antihuella es el favorito porque no se ven marcas. Marcas y precios reales en Bolivia.',
                        'autor' => 'María González',
                        'fecha' => '18 noviembre 2025',
                    ],
                    [
                        'id' => 2,
                        'titulo' => 'Cómo la luz de tu casa cambia totalmente el color de la cerámica',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=800&auto=format&fit=crop',
                        'contenido' => 'Pruebas reales con luz cálida, fría y neutra para que elijas sin equivocarte.',
                        'autor' => 'Luis Ramírez',
                        'fecha' => '16 noviembre 2025',
                    ],
                    [
                        'id' => 3,
                        'titulo' => 'Porcelanato pulido vs satinado: cuál resiste más con niños y mascotas',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1600210492493-0946911123ea?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'El pulido brilla pero se raya fácil. El satinado es casi indestructible y seguro.',
                        'autor' => 'Carla Mendoza',
                        'fecha' => '14 noviembre 2025',
                    ],
                    [
                        'id' => 4,
                        'titulo' => '5 trucos para que un baño pequeño parezca suite de hotel',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=800&auto=format&fit=crop',
                        'contenido' =>
                            "1. Mismo piso en todo\n2. Juntas mínimas\n3. Espejos grandes\n4. Grifería dorada o negra\n5. Nichos empotrados",
                        'autor' => 'Andrea López',
                        'fecha' => '12 noviembre 2025',
                    ],
                    [
                        'id' => 5,
                        'titulo' => 'Cerámica imitación madera: la reina de salas y dormitorios 2025',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'Calidez de madera + cero mantenimiento. Marcas líderes y trucos para que las vetas queden perfectas.',
                        'autor' => 'María González',
                        'fecha' => '10 noviembre 2025',
                    ],
                    [
                        'id' => 6,
                        'titulo' => 'Truco profesional para limpiar cerámica sin marcas',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=800&auto=format&fit=crop',
                        'contenido' => 'El error del 90% y cómo evitarlo para siempre con un paño secreto.',
                        'autor' => 'Roberto Sánchez',
                        'fecha' => '8 noviembre 2025',
                    ],
                    [
                        'id' => 7,
                        'titulo' => 'Cocinas negras y doradas: la tendencia que arrasa en 2025',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1556912172-45b7abe8b7e1?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'Negro mate + vetas doradas, terrazo y cemento pulido. Fotos reales de proyectos en Bolivia.',
                        'autor' => 'Luis Ramírez',
                        'fecha' => '6 noviembre 2025',
                    ],
                    [
                        'id' => 8,
                        'titulo' => 'Los 10 errores más caros al comprar cerámica en Bolivia',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?w=800&auto=format&fit=crop',
                        'contenido' => 'No calcular repuesto, elegir sin ver luz real… Lista completa con soluciones.',
                        'autor' => 'María González',
                        'fecha' => '4 noviembre 2025',
                    ],
                    [
                        'id' => 9,
                        'titulo' => 'Cerámica 3D y relieves: cómo usarlos sin recargar',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'Los relieves vuelven pero con inteligencia. Cómo combinarlos con lisos para que quede elegante.',
                        'autor' => 'Sofía Torres',
                        'fecha' => '2 noviembre 2025',
                    ],
                    [
                        'id' => 10,
                        'titulo' => 'Pisos continuos: la magia de no tener juntas visibles',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'Cómo lograr el efecto infinito con porcelanato rectificado. Ideal para salas y oficinas modernas.',
                        'autor' => 'Diego Vargas',
                        'fecha' => '30 octubre 2025',
                    ],

                    [
                        'id' => 11,
                        'titulo' => 'Cerámica antibacteriana: ¿realmente funciona en baños y cocinas?',
                        'imagen' => 'https://images.pexels.com/photos/1239460/pexels-photo-1239460.jpeg?w=800&fit=crop',
                        'contenido' =>
                            'Tecnología con iones de plata y pruebas reales. Perfecta para familias con niños pequeños.',
                        'autor' => 'Dra. Laura Méndez',
                        'fecha' => '28 octubre 2025',
                    ],

                    [
                        'id' => 12,
                        'titulo' => 'Azulejos hexagonales: cómo usarlos en 2025 sin que se vea pasado de moda',
                        'imagen' =>
                            'https://images.unsplash.com/photo-1600585154363-67eb9e2e2099?w=800&auto=format&fit=crop',
                        'contenido' =>
                            'Combinaciones actuales, tamaños recomendados y 5 proyectos reales que están rompiendo.',
                        'autor' => 'Camila Rojas',
                        'fecha' => '26 octubre 2025',
                    ],
                ];
            @endphp

            <div class="row g-4 justify-content-center">
                @foreach ($posts as $post)
                    <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xl-3">
                        <div class="blog-card">
                            <img src="{{ $post['imagen'] }}" alt="{{ $post['titulo'] }}" class="blog-img">

                            <div class="blog-card-body">
                                <h5 class="blog-title">{{ $post['titulo'] }}</h5>

                                <div class="blog-meta">
                                    {{ $post['fecha'] }} • Por {{ $post['autor'] }}
                                </div>

                                <p class="blog-excerpt">
                                    {{ Str::limit(strip_tags($post['contenido']), 100) }}
                                </p>

                                <button type="button" class="btn btn-leer-mas" data-bs-toggle="modal"
                                    data-bs-target="#modalPost{{ $post['id'] }}">
                                    Leer más
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL -->
                    <div class="modal fade" id="modalPost{{ $post['id'] }}" tabindex="-1">
                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">{{ $post['titulo'] }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="{{ $post['imagen'] }}" class="img-fluid rounded mb-4" alt="">
                                    <p class="blog-meta mb-4">{{ $post['fecha'] }} • {{ $post['autor'] }}</p>
                                    <div class="post-content">
                                        {!! nl2br(e($post['contenido'])) !!}
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-leer-mas"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

    <footer class="text-center py-4">
        <p class="mb-0">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

</body>

</html>
