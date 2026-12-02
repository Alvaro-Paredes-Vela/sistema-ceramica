<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen del Pedido - Tu Hogar Cerámica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --gold: #D4AF37;
            --dark: #0F0F0F;
            --card: #1A1A1A;
            --success: #20c997;
        }

        body {
            background: var(--dark);
            color: white;
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }

        .brick {
            background-image:
                linear-gradient(to right, #000 1px, transparent 1px),
                linear-gradient(to bottom, #000 1px, transparent 1px),
                linear-gradient(135deg, #CD853F 0%, #D2691E 50%, #B8860B 100%);
            background-size: 80px 100%, 100% 30px, 100% 100%;
        }

        .card-resumen {
            background: linear-gradient(135deg, #1A1A1A 0%, #111 100%);
            border: 3px solid var(--gold);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(212, 175, 55, 0.3);
        }

        .header-gold {
            background: linear-gradient(90deg, var(--gold), #E8C66A);
            padding: 2.5rem;
            text-align: center;
        }

        .header-gold h1 {
            color: black;
            font-weight: 900;
        }

        /* TODAS LAS LETRAS PEQUEÑAS AHORA SE VEN PERFECTO */
        .texto-pequeno {
            color: #FFFFFF !important;
            font-weight: 600 !important;
            opacity: 1 !important;
        }

        .texto-medio {
            color: #FFFFFF !important;
            font-size: 1.1rem !important;
        }

        .detalle-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(212, 175, 55, 0.5);
            border-radius: 20px;
            padding: 1.8rem;
            margin-bottom: 1.8rem;
            transition: all 0.3s;
        }

        .detalle-box:hover {
            background: rgba(212, 175, 55, 0.2);
            transform: translateY(-8px);
            border-color: var(--gold);
        }

        .monto-final {
            font-size: 5rem;
            font-weight: 900;
            color: var(--gold);
            text-shadow: 0 0 40px rgba(212, 175, 55, 0.8);
        }

        .btn-confirmar {
            background: linear-gradient(45deg, #28a745, var(--success));
            border: none;
            padding: 22px 90px;
            font-size: 1.7rem;
            font-weight: 900;
            border-radius: 60px;
            box-shadow: 0 15px 40px rgba(32, 201, 151, 0.6);
        }

        .btn-confirmar:hover {
            transform: translateY(-12px) scale(1.05);
            box-shadow: 0 30px 70px rgba(32, 201, 151, 0.8);
        }

        .btn-cancelar {
            background: #444;
            color: white;
            border: 2px solid #888;
            padding: 14px 50px;
            font-size: 1.2rem;
        }

        .nota-importante {
            background: rgba(212, 175, 55, 0.25);
            border: 2px solid var(--gold);
            border-radius: 20px;
            padding: 1.8rem;
        }
    </style>
</head>

<body class="brick">

    <nav class="navbar py-3" style="background:#222; border-bottom:4px solid var(--gold);">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('public.producto.lista') }}" class="btn btn-outline-warning btn-lg fw-bold">
                Volver a Productos
            </a>
            <h3 class="text-warning mb-0 fw-bold">Resumen del Pedido</h3>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">

                <div class="card-resumen">

                    <div class="header-gold">
                        <h1 class="display-5">Revisá todo antes de confirmar</h1>
                    </div>

                    <div class="card-body p-5 p-lg-7 text-center">

                        <div class="mb-5">
                            <img src="{{ asset($producto->imagen) }}" class="img-fluid rounded shadow-lg"
                                style="max-height: 400px; object-fit: contain;" alt="{{ $producto->nombre }}">
                        </div>

                        <div class="row g-4 mb-5">

                            <!-- CLIENTE -->
                            <div class="col-md-6">
                                <div class="detalle-box text-center">
                                    <i class="bi bi-person-fill text-warning fs-1 mb-3"></i>
                                    <p class="texto-pequeno mb-1">Cliente</p>
                                    <h4 class="fw-bold text-white">
                                        {{ session('cliente_nombre') ?? 'Cliente' }}
                                        {{ session('cliente_paterno') ?? '' }}
                                        {{ session('cliente_materno') ?? '' }}
                                    </h4>
                                </div>
                            </div>

                            <!-- PRODUCTO -->
                            <div class="col-md-6">
                                <div class="detalle-box text-center">
                                    <i class="bi bi-box-seam-fill text-warning fs-1 mb-3"></i>
                                    <p class="texto-pequeno mb-1">Producto seleccionado</p>
                                    <h4 class="fw-bold text-white">{{ $producto->nombre }}</h4>
                                </div>
                            </div>

                            <!-- ÁREA -->
                            <div class="col-md-4">
                                <div class="detalle-box text-center">
                                    <i class="bi bi-arrows-angle-expand text-info fs-1 mb-3"></i>
                                    <p class="texto-pequeno mb-1">Área del ambiente</p>
                                    <h3 class="text-info fw-bold">{{ $area }} m²</h3>
                                </div>
                            </div>

                            <!-- CAJAS -->
                            <div class="col-md-4">
                                <div class="detalle-box text-center">
                                    <i class="bi bi-grid-3x3-gap-fill text-success fs-1 mb-3"></i>
                                    <p class="texto-pequeno mb-1">Cajas necesarias</p>
                                    <h3 class="text-success fw-bold">{{ $cajasFinal }}</h3>
                                </div>
                            </div>

                            <!-- BALDOSAS -->
                            <div class="col-md-4">
                                <div class="detalle-box text-center">
                                    <i class="bi bi-grid-fill text-primary fs-1 mb-3"></i>
                                    <p class="texto-pequeno mb-1">Total de baldosas</p>
                                    <h3 class="text-primary fw-bold">{{ $baldosas }}</h3>
                                </div>
                            </div>
                        </div>

                        <!-- MONTO FINAL -->
                        <div class="monto-final mb-4">
                            Bs {{ number_format($total, 2) }}
                        </div>
                        <p class="texto-medio mb-5">Monto total a depositar (ya incluye +10% por corte y desperdicio)
                        </p>

                        <!-- BOTONES -->
                        <form action="{{ route('pedido.confirmar') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
                            <input type="hidden" name="area_m2" value="{{ $area }}">
                            <input type="hidden" name="cajas" value="{{ $cajasFinal }}">
                            <input type="hidden" name="total" value="{{ $total }}">

                            <div class="text-start mx-auto my-5" style="max-width: 560px;">
                                <h4 class="text-warning fw-bold mb-3 text-center">¿Cómo vas a pagar?</h4>
                                @foreach ($metodos as $m)
                                    <label for="mp_{{ $m->codigo() }}" class="d-block p-3 mb-3 rounded-4"
                                        style="border:2px solid rgba(212,175,55,.5); background:rgba(255,255,255,.08); cursor:pointer;">
                                        <input class="form-check-input me-2" type="radio" name="metodo_pago"
                                            id="mp_{{ $m->codigo() }}" value="{{ $m->codigo() }}"
                                            {{ old('metodo_pago', $metodos[0]->codigo()) === $m->codigo() ? 'checked' : '' }}
                                            required>
                                        <strong class="text-white fs-5">{{ $m->nombre() }}</strong><br>
                                        <small class="text-white">{{ $m->descripcion() }}</small>
                                    </label>
                                @endforeach
                                @error('metodo_pago')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-confirmar text-white fw-bold">
                                confirmar y generar pedido
                            </button>
                        </form>

                        <div class="mt-4">
                            <a href="{{ route('public.producto.lista') }}" class="btn btn-cancelar btn-lg">
                                Cancelar y volver al catálogo
                            </a>
                        </div>

                        <!-- NOTA IMPORTANTE BIEN VISIBLE -->
                        <div class="nota-importante mt-5">
                            <p class="mb-0 text-white fs-5 fw-bold">
                                El pedido SOLO se registrará cuando hagas clic en el botón verde.<br>
                                Si cerrás esta página ahora → <u>NO quedará ningún registro</u>.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5" style="background:#222; border-top:4px solid var(--gold);">
        <p class="mb-0 text-white">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

</body>

</html>
