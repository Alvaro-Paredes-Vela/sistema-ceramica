{{-- resources/views/public/pedido.blade.php --}}
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisar Pedido - Tu Hogar Cerámica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --gold: #D4AF37;
            --dark: #0F0F0F;
            --card: #1A1A1A;
        }

        body {
            background: var(--dark);
            color: white;
            min-height: 100vh;
        }

        .brick {
            background: linear-gradient(135deg, #CD853F 0%, #B8860B 100%),
                linear-gradient(to right, #000 1px, transparent 1px),
                linear-gradient(to bottom, #000 1px, transparent 1px);
            background-size: 100% 100%, 80px 100%, 100% 30px;
        }

        .card-pedido {
            background: var(--card);
            border: 2px solid var(--gold);
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(212, 175, 55, 0.3);
        }

        .monto {
            font-size: 4rem;
            font-weight: 900;
            color: var(--gold);
            text-shadow: 0 0 30px rgba(212, 175, 55, 0.7);
        }

        .btn-continuar {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            padding: 18px 70px;
            font-size: 1.5rem;
            border-radius: 60px;
        }

        .btn-continuar:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(40, 167, 69, 0.7);
        }

        .detalle-item {
            background: rgba(255, 255, 255, 0.05);
            border-left: 4px solid var(--gold);
            padding: 1rem 1.5rem;
            border-radius: 0 15px 15px 0;
        }
    </style>
</head>

<body class="brick">

    <nav class="navbar py-3" style="background:#222; border-bottom:2px solid var(--gold);">
        <div class="container d-flex justify-content-between">
            <a href="{{ route('public.producto.lista') }}" class="btn btn-outline-warning">
                Volver a Productos
            </a>
            <h4 class="text-warning mb-0">Pedido #{{ $pedido->id_pedido }}</h4>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">

                <div class="card-pedido p-5 p-lg-7 text-center">

                    @if (session('success'))
                        <div class="alert alert-success fs-5">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger fs-5">{{ session('error') }}</div>
                    @endif

                    <h1 class="display-5 text-warning fw-bold mb-5">
                        Revisá tu pedido antes de continuar
                    </h1>

                    <div class="text-start mb-5">

                        <div class="detalle-item mb-3">
                            <strong>Cliente:</strong>
                            {{ $pedido->cliente->nombre }} {{ $pedido->cliente->paterno }}
                            {{ $pedido->cliente->materno ?? '' }}
                        </div>

                        <div class="detalle-item mb-3">
                            <strong>Producto:</strong> {{ $pedido->detalles[0]->producto->nombre }}
                        </div>

                        <div class="detalle-item mb-3">
                            <strong>Área del ambiente:</strong> {{ $pedido->area_m2 }} m²
                        </div>

                        <div class="detalle-item mb-3">
                            <strong>Cajas necesarias:</strong>
                            <span class="text-success fs-4 fw-bold">{{ $pedido->detalles[0]->cantidad_cajas }}</span>
                            cajas
                        </div>

                        <div class="detalle-item mb-3">
                            <strong>Cantidad total de baldosas:</strong>
                            <span class="text-info fs-4 fw-bold">
                                {{ $pedido->detalles[0]->cantidad_cajas * $pedido->detalles[0]->producto->piezas_por_caja }}
                            </span> baldosas
                        </div>

                        <div class="detalle-item mb-3">
                            <strong>Método de pago:</strong> {{ $estrategia->nombre() }}
                        </div>

                        <div class="detalle-item mb-3">
                            <strong>Incluye +10% por corte y desperdicio</strong>
                        </div>

                    </div>

                    <div class="monto mb-4">
                        Bs {{ number_format($pedido->total_pagar) }}
                    </div>
                    <p class="text-white fs-5 mb-5 fw-medium">Monto total a pagar (ya incluye +10% por desperdicio)
                    </p>

                    <button type="button" class="btn btn-continuar text-white fw-bold" id="btnVerPago">
                        Ver cómo pagar ({{ $estrategia->nombre() }})
                    </button>

                    {{-- Cada método dibuja aquí sus propias instrucciones (tarjeta, QR, transferencia, efectivo) --}}
                    <div id="seccionPago"
                        class="d-none mt-5 p-5 border border-success rounded-4 bg-black bg-opacity-30">
                        @include($estrategia->vista(), ['pedido' => $pedido])
                    </div>

                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5" style="background:#222; border-top:2px solid var(--gold);">
        <p class="mb-0">© 2025 Tu Hogar - Todos los derechos reservados.</p>
    </footer>

    <script>
        document.getElementById('btnVerPago').addEventListener('click', () => {
            const seccion = document.getElementById('seccionPago');
            seccion.classList.remove('d-none');
            setTimeout(() => seccion.scrollIntoView({
                behavior: 'smooth'
            }), 150);
        });

        // Si volvemos con un mensaje (ej. error de la pasarela), mostramos el pago abierto.
        @if (session('error') || session('success'))
            document.getElementById('seccionPago').classList.remove('d-none');
        @endif
    </script>

</body>

</html>
