@php($tienda = config('pagos.efectivo'))

<h3 class="text-success mb-4">Pagá en efectivo en tienda</h3>

<div class="text-start mx-auto mb-4" style="max-width: 460px;">
    <div class="detalle-item mb-2"><strong>N° de pedido:</strong> #{{ $pedido->id_pedido }}</div>
    <div class="detalle-item mb-2"><strong>Dirección:</strong> {{ $tienda['direccion'] }}</div>
    <div class="detalle-item mb-2"><strong>Horario:</strong> {{ $tienda['horario'] }}</div>
</div>

<p class="fs-5">Monto a pagar:</p>
<h2 class="text-success fw-bold mb-4">Bs {{ number_format($pedido->total_pagar) }}</h2>

@if ($pedido->estado === 'Aprobado')
    <div class="alert alert-success fs-4 text-center p-5">
        ¡PAGO CONFIRMADO!<br>
        Tu pedido está en preparación. Te contactaremos pronto.
    </div>
@elseif ($pedido->estado === 'Rechazado')
    <div class="alert alert-danger fs-5">
        <strong>Tu pedido fue rechazado:</strong><br>
        <em>{{ $pedido->motivo_rechazo ?? 'No se especificó motivo.' }}</em>
    </div>
@else
    <div class="alert alert-info fs-5 text-center p-4">
        Presentá tu número de pedido en caja.<br>
        <strong>El personal confirmará tu pago cuando lo reciba.</strong>
        <div class="mt-3">
            <a href="{{ route('pedido.espera', $pedido->id_pedido) }}" class="btn btn-warning fw-bold">
                Ver estado del pago
            </a>
        </div>
    </div>
@endif
