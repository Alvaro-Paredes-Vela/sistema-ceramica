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







        /* Estilos específicos para Calcular */

        body {
            background-color: var(--dark-bg);
            color: white;
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }



        .navbar-brand img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
        }

        .card-comprar {
            background: linear-gradient(135deg, #1A1A1A 0%, #111 100%);
            border: 2px solid var(--primary-color);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(212, 175, 55, 0.25);
            backdrop-filter: blur(10px);
        }

        .card-header-gold {
            background: linear-gradient(90deg, var(--primary-color), #E8C66A);
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header-gold::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .producto-img {
            max-height: 380px;
            object-fit: contain;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7);
            transition: all 0.4s ease;
        }

        .producto-img:hover {
            transform: translateY(-12px) scale(1.03);
            filter: brightness(1.15);
        }

        .info-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 16px;
            padding: 1.2rem;
            transition: all 0.3s;
        }

        .info-box:hover {
            background: rgba(212, 175, 55, 0.1);
            border-color: var(--primary-color);
        }

        .input-m2 {
            height: 90px !important;
            font-size: 2.5rem !important;
            font-weight: bold;
            text-align: center;
            background: #111 !important;
            border: 3px solid var(--primary-color) !important;
            border-radius: 20px !important;
            color: white !important;
        }

        .input-m2:focus {
            border-color: var(--accent-color) !important;
            box-shadow: 0 0 30px rgba(255, 107, 53, 0.6) !important;
        }

        .btn-calcular {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            padding: 18px 60px;
            font-size: 1.4rem;
            font-weight: 900;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.5);
            transition: all 0.4s;
        }

        .btn-calcular:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 20px 50px rgba(40, 167, 69, 0.7);
        }

        .btn-volver {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: black;
            font-weight: bold;
            border-radius: 30px;
            padding: 12px 30px;
        }
    </style>
</head>

<body class="brick-rectangular">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.producto.lista') }}">
                <img src="{{ asset('img/logo-ceramica.jpg') }}" alt="Logo"
                    style="width:100px;height:100px;border-radius:50%;">
                <div class="logo-text ms-3">
                    <span class="logo-main" style="font-size:2.2rem;font-weight:900;color:white;">TU HOGAR</span>
                    <span class="logo-company" style="color:var(--gold);font-weight:600;">cerámica de calidad</span>
                </div>
            </a>
            <a href="{{ route('public.producto.lista') }}" class="btn btn-volver">
                <i class="bi bi-arrow-left-circle"></i> Volver
            </a>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">

                <div class="card-comprar">

                    <!-- HEADER DORADO -->
                    <div class="card-header-gold">
                        <h1 class="display-5 fw-bold text-black mb-0">
                            COMPRAR
                        </h1>
                        <h3 class="mt-2 text-black opacity-90">{{ $producto->nombre }}</h3>
                    </div>

                    <div class="card-body p-5 p-lg-7">

                        <!-- IMAGEN DEL PRODUCTO -->
                        <div class="text-center mb-5">
                            <img src="{{ asset($producto->imagen) }}" class="producto-img img-fluid"
                                alt="{{ $producto->nombre }}">
                        </div>

                        <!-- DETALLES EN CAJAS -->
                        <div class="row g-4 mb-5">
                            <div class="col-md-4">
                                <div class="info-box text-center p-4">
                                    <i class="bi bi-rulers fs-1 text-warning mb-3"></i>
                                    <small class="text-white fw-bold d-block">Medida por baldosa</small>
                                    <h5 class="fw-bold text-white">{{ $producto->medida->ancho_cm }} ×
                                        {{ $producto->medida->largo_cm }} cm</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box text-center p-4">
                                    <i class="bi bi-grid-3x3-gap fs-1 text-warning mb-3"></i>
                                    <small class="text-white fw-bold d-block">Piezas por caja</small>
                                    <h5 class="fw-bold text-white">{{ $producto->piezas_por_caja }}</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box text-center p-4">
                                    <i class="bi bi-currency-exchange fs-1 text-warning mb-3"></i>
                                    <small class="text-white fw-bold d-block">Precio por caja</small>
                                    <h4 class="text-success fw-bold">Bs {{ number_format($producto->precio_caja, 2) }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <!-- NUEVO: LARGO × ANCHO + CÁLCULO AUTOMÁTICO -->
                        <form action="{{ route('pedido.procesar') }}" method="POST" class="text-center">
                            @csrf
                            <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">

                            <h2 class="text-warning fw-bold mb-5">
                                Medidas de tu ambiente
                            </h2>

                            <div class="row justify-content-center g-4 mb-4">
                                <div class="col-md-5">
                                    <label class="form-label fs-4 text-white fw-bold">Largo (metros)</label>
                                    <input type="number" step="0.01" id="largo" name="largo"
                                        class="form-control input-medida" placeholder="5.00" min="0.1" required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fs-4 text-white fw-bold">Ancho (metros)</label>
                                    <input type="number" step="0.01" id="ancho" name="ancho"
                                        class="form-control input-medida" placeholder="4.00" min="0.1" required>
                                </div>
                            </div>

                            <!-- ÁREA AUTOMÁTICA -->
                            <div class="area-resultado mx-auto mb-5" style="max-width:500px;">
                                <h3 class="mb-0">
                                    Área total: <span id="areaCalculada" class="text-success fw-bold">0.00</span> m²
                                </h3>
                            </div>

                            <!-- Input oculto que envía el área -->
                            <input type="hidden" name="area_m2" id="area_m2_input" value="0">

                            <button type="submit" class="btn btn-calcular text-white fw-bold">
                                CALCULAR Y VER RESUMEN
                            </button>

                            <div class="mt-4 p-4 rounded-4"
                                style="background: rgba(212,175,55,0.2); border: 2px solid var(--gold);">
                                <p class="mb-0 text-white fs-5">
                                    <i class="bi bi-info-circle-fill text-warning"></i>
                                    <strong>Se agrega automáticamente +10% por corte y desperdicio</strong><br>
                                    <small class="text-white opacity-90">El monto exacto aparecerá en el siguiente
                                        paso</small>
                                </p>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="text-center py-4 mt-5" style="background:#222; border-top:3px solid var(--gold);">
        <p class="mb-0 text-white">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

    <!-- SCRIPT PARA CALCULAR ÁREA EN TIEMPO REAL -->
    <script>
        const largoInput = document.getElementById('largo');
        const anchoInput = document.getElementById('ancho');
        const areaSpan = document.getElementById('areaCalculada');
        const areaInput = document.getElementById('area_m2_input');

        function calcularArea() {
            const largo = parseFloat(largoInput.value) || 0;
            const ancho = parseFloat(anchoInput.value) || 0;
            const area = (largo * ancho).toFixed(2);
            areaSpan.textContent = area;
            areaInput.value = area;
        }

        largoInput.addEventListener('input', calcularArea);
        anchoInput.addEventListener('input', calcularArea);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
