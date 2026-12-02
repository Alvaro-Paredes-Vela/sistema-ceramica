<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $producto->nombre }} | Tu Hogar Cerámica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">
    <main class="container py-5">
        <a href="{{ route('public.producto.lista') }}" class="btn btn-outline-warning mb-4">Volver a productos</a>

        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center">
                @if ($producto->imagen)
                    <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}"
                        class="img-fluid rounded" style="max-height: 480px; object-fit: contain;">
                @endif
            </div>
            <div class="col-md-6">
                <h1>{{ $producto->nombre }}</h1>
                <p><strong>Categoría:</strong> {{ $producto->categoria->nombre_cat ?? 'Sin categoría' }}</p>
                <p><strong>Tipo:</strong> {{ $producto->tipoCeramica->nombre ?? 'Sin tipo' }}</p>
                <p><strong>Medida:</strong>
                    @if ($producto->medida)
                        {{ $producto->medida->ancho_cm }} x {{ $producto->medida->largo_cm }} cm
                    @else
                        No especificada
                    @endif
                </p>
                <p><strong>Piezas por caja:</strong> {{ $producto->piezas_por_caja }}</p>
                <p class="fs-3 text-warning">Bs {{ number_format($producto->precio_caja, 2) }} por caja</p>
                <a href="{{ route('pedido.calcular', $producto->id_producto) }}" class="btn btn-warning">
                    Calcular pedido
                </a>
            </div>
        </div>
    </main>
</body>

</html>
