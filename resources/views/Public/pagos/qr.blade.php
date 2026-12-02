<h3 class="text-success mb-4">Pagá con QR</h3>

<img src="{{ asset($pedido->qr_image) }}" class="img-fluid rounded shadow-lg mb-4" style="max-width: 380px;">

<p class="fs-5">Depositá exactamente:</p>
<h2 class="text-success fw-bold mb-4">Bs {{ number_format($pedido->total_pagar) }}</h2>

@include('public.pagos._comprobante')
