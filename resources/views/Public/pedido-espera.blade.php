<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado del Pago - Tu Hogar Cerámica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --gold: #D4AF37;
            --dark: #0F0F0F;
            --card: #1A1A1A;
            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        body {
            background: var(--dark);
            color: white;
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
            display: flex;
            align-items: center;
        }

        .brick {
            background: linear-gradient(135deg, #CD853F 0%, #B8860B 100%),
                linear-gradient(to right, #000 1px, transparent 1px),
                linear-gradient(to bottom, #000 1px, transparent 1px);
            background-size: 100% 100%, 80px 100%, 100% 30px;
        }

        .card-espera {
            max-width: 520px;
            margin: auto;
            background: var(--card);
            border: 3px solid var(--gold);
            border-radius: 32px;
            box-shadow: 0 25px 80px rgba(212, 175, 55, 0.4);
            overflow: hidden;
        }

        .header-gold {
            background: linear-gradient(90deg, var(--gold), #E8C66A);
            padding: 2rem;
            text-align: center;
        }

        .header-gold h1 {
            color: black;
            font-weight: 900;
            font-size: 2.2rem;
        }

        .spinner-border {
            width: 4rem;
            height: 4rem;
            border-width: 0.4em;
        }

        .icon-success {
            font-size: 5rem;
            color: var(--success);
        }

        .icon-danger {
            font-size: 5rem;
            color: var(--danger);
        }

        .btn-whatsapp {
            background: #25d366;
            border: none;
            padding: 16px 40px;
            font-size: 1.3rem;
            border-radius: 60px;
            font-weight: bold;
        }

        .btn-reintentar {
            background: var(--warning);
            color: black;
            border: none;
            padding: 16px 40px;
            font-size: 1.3rem;
            border-radius: 60px;
            font-weight: bold;
        }

        .btn-volver {
            background: #333;
            color: white;
            border: 2px solid var(--gold);
            padding: 14px 40px;
            border-radius: 60px;
        }

        .btn-factura {
            background: linear-gradient(45deg, #D4AF37, #facc15);
            color: black !important;
            font-weight: bold;
            border-radius: 60px;
            padding: 22px 70px;
            font-size: 1.6rem;
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
            transition: all 0.3s;
        }

        .btn-factura:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 25px 60px rgba(212, 175, 55, 0.7);
        }
    </style>
</head>

<body class="brick">

    <div class="container">
        <div class="card-espera">
            <div class="header-gold">
                <h1>ESTADO DEL PAGO</h1>
            </div>

            <div class="card-body text-center p-5">

                <!-- ESTADO APROBADO -->
                @if ($pedido->estado === 'Aprobado')
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill icon-success"></i>
                    </div>
                    <h2 class="text-success fw-bold mb-3">¡PAGO APROBADO!</h2>
                    <p class="text-white fs-5">Tu pedido está en preparación</p>

                    <div class="mt-4 p-4 bg-black bg-opacity-30 rounded-4">
                        <p class="mb-2"><strong>Pedido:</strong> #{{ $pedido->id_pedido }}</p>
                        <p class="mb-0"><strong>Monto:</strong> Bs {{ number_format($pedido->total_pagar, 2) }}</p>
                    </div>
                    <!-- NUEVA SECCIÓN: DESCARGAR FACTURA -->
                    <div class="factura-box mt-5">
                        <h4 class="text-warning mb-3">
                            <i class="bi bi-file-earmark-check-fill"></i> Tu Factura Está Lista
                        </h4>
                        <p class="text-white mb-4">Descarga tu comprobante oficial de pago</p>

                        <a href="{{ route('pedido.factura', $pedido->id_pedido) }}" target="_blank"
                            class="btn btn-lg text-decoration-none"
                            style="background: linear-gradient(45deg, #D4AF37, #facc15); color: black; font-weight: bold; border-radius: 60px; padding: 20px 60px; font-size: 1.5rem; box-shadow: 0 10px 30px rgba(212,175,55,0.4);">
                            <i class="bi bi-file-earmark-pdf-fill me-3" style="font-size: 1.8rem;"></i>
                            FACTURA PDF
                        </a>
                    </div>
                    <div class="mt-5">
                        <a href="https://wa.me/591{{ config('app.whatsapp_empresa', '71663864') }}?text=¡Hola!%20Mi%20pedido%20#{{ $pedido->id_pedido }}%20fue%20aprobado.%20Aquí%20te%20envío%20mi%20ubicación%20para%20la%20entrega."
                            target="_blank" class="btn btn-whatsapp text-white">
                            Enviar ubicación por WhatsApp
                        </a>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('public.producto.lista') }}" class="btn btn-volver">
                            Volver al catálogo
                        </a>
                    </div>

                    <!-- ESTADO RECHAZADO -->
                @elseif($pedido->estado === 'Rechazado')
                    <div class="mb-4">
                        <i class="bi bi-x-circle-fill icon-danger"></i>
                    </div>
                    <h2 class="text-danger fw-bold mb-3">PAGO RECHAZADO</h2>

                    <div class="alert alert-danger p-4">
                        <strong>Motivo del rechazo:</strong><br>
                        {{ $pedido->motivo_rechazo ?? 'No se especificó motivo.' }}
                    </div>

                    <a href="{{ route('pedido.ver', $pedido->id_pedido) }}" class="btn btn-reintentar">
                        {{ $estrategia->requiereComprobante() ? 'Subir nuevo comprobante' : 'Ver detalle del pedido' }}
                    </a>

                    <!-- ESTADO PENDIENTE / EN REVISIÓN -->
                @else
                    <div class="spinner-border text-warning mb-4" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <h3 class="text-warning fw-bold">
                        @if ($estrategia->esAutomatico())
                            Confirmando tu pago con la pasarela...
                        @elseif ($estrategia->requiereComprobante())
                            Verificando tu pago...
                        @else
                            Esperando tu pago en tienda...
                        @endif
                    </h3>
                    <p class="text-white opacity-90 fs-5">
                        @if ($estrategia->esAutomatico())
                            Si ya pagaste, se confirmará en unos instantes.<br>
                            Si todavía no pagaste, podés hacerlo ahora.
                        @elseif ($estrategia->requiereComprobante())
                            Esto puede tomar hasta 2 minutos.<br>
                            No cierres esta página.
                        @else
                            Acercate a la tienda con tu número de pedido.<br>
                            El personal confirmará tu pago al recibirlo.
                        @endif
                    </p>
                    @if ($estrategia->esAutomatico())
                        <a href="{{ route('pedido.pagar', $pedido->id_pedido) }}" class="btn btn-reintentar mb-3">
                            Ir a pagar con tarjeta
                        </a>
                    @endif

                    <div class="mt-4 p-4 bg-black bg-opacity-40 rounded-4">
                        <p class="mb-2"><strong>Pedido:</strong> #{{ $pedido->id_pedido }}</p>
                        <p class="mb-2"><strong>Método:</strong> {{ $estrategia->nombre() }}</p>
                        <p class="mb-2"><strong>Monto:</strong> Bs {{ number_format($pedido->total_pagar) }}</p>
                        @if ($estrategia->esAutomatico())
                            <p class="mb-0 text-warning"><strong>Esperando confirmación de la pasarela</strong></p>
                        @elseif ($estrategia->requiereComprobante())
                            <p class="mb-0 text-success"><strong>Comprobante recibido</strong></p>
                        @else
                            <p class="mb-0 text-warning"><strong>Pendiente de pago en tienda</strong></p>
                        @endif
                    </div>

                    <div class="mt-4">
                        <small class="text-white opacity-75">
                            Actualizando en <strong id="countdown">15</strong> segundos...
                        </small>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <!-- AUTO-REFRESH SOLO SI ESTÁ PENDIENTE -->
    @if ($pedido->estado === 'Pendiente' && ($pedido->comprobante_image || !$estrategia->requiereComprobante()))
        <script>
            let segundos = 15;
            const countdown = document.getElementById('countdown');

            const intervalo = setInterval(() => {
                segundos--;
                if (countdown) countdown.textContent = segundos;
                if (segundos <= 0) {
                    location.reload();
                }
            }, 1000);

            // Limpia al salir
            window.addEventListener('beforeunload', () => clearInterval(intervalo));
        </script>
    @endif

</body>

</html>
