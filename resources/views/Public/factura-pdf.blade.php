<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Factura #{{ $pedido->id_pedido }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 40px;
            color: #333;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #D4AF37;
            padding-bottom: 20px;
        }

        .logo {
            width: 130px;
            margin-bottom: 15px;
            border-radius: 50%;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #D4AF37;
            margin: 10px 0;
        }

        .info {
            font-size: 14px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .total-row {
            background-color: #D4AF37;
            color: black;
            font-size: 18px;
        }

        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }

        .gold {
            color: #D4AF37;
        }
    </style>
</head>

<body>

    <div class="header">
        @if (file_exists(public_path('img/logo-ceramica.jpg')))
            <img src="{{ public_path('img/logo-ceramica.jpg') }}" class="logo" alt="Tu Hogar Cerámica">
        @endif
        <div class="title">FACTURA OFICIAL</div>
        <div class="info">
            <strong>Tu Hogar Cerámica</strong> | NIT: 123456789<br>
            La Paz - Bolivia | Teléfono: +591 71663864<br>
            Fecha: {{ now()->format('d/m/Y') }} | Hora: {{ now()->format('H:i') }}
        </div>
    </div>

    <h2>Pedido #{{ $pedido->id_pedido }}</h2>
    <p><strong>Cliente:</strong> {{ $pedido->cliente->nombre }} {{ $pedido->cliente->paterno }}
        {{ $pedido->cliente->materno }}</p>
    <p><strong>Teléfono:</strong> {{ $pedido->cliente->telefono }}</p>
    <p><strong>Dirección:</strong> {{ $pedido->cliente->direccion }}</p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio por Caja</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedido->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>Bs {{ number_format($detalle->precio_caja, 2) }}</td>
                    <td>Bs {{ number_format($detalle->precio_caja * $detalle->cantidad_cajas, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>TOTAL A PAGAR</strong></td>
                <td><strong>Bs {{ number_format($pedido->total_pagar, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>¡Gracias por tu compra!</strong></p>
        <p>Tu Hogar Cerámica - Calidad que construye sueños</p>
        <p>WhatsApp: <span class="gold">+591 71663864</span></p>
    </div>

</body>

</html>
