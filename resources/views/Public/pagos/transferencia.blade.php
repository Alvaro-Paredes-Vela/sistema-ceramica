@php($cuenta = config('pagos.transferencia'))

<h3 class="text-success mb-4">Pagá por transferencia</h3>

<div class="text-start mx-auto mb-4" style="max-width: 460px;">
    <div class="detalle-item mb-2"><strong>Banco:</strong> {{ $cuenta['banco'] }}</div>
    <div class="detalle-item mb-2"><strong>Tipo de cuenta:</strong> {{ $cuenta['tipo_cuenta'] }}</div>
    <div class="detalle-item mb-2"><strong>N° de cuenta:</strong> {{ $cuenta['cuenta'] }}</div>
    <div class="detalle-item mb-2"><strong>Titular:</strong> {{ $cuenta['titular'] }}</div>
    <div class="detalle-item mb-2"><strong>Referencia:</strong> Pedido #{{ $pedido->id_pedido }}</div>
</div>

<p class="fs-5">Transferí exactamente:</p>
<h2 class="text-success fw-bold mb-4">Bs {{ number_format($pedido->total_pagar) }}</h2>

@include('Public.pagos._comprobante')
