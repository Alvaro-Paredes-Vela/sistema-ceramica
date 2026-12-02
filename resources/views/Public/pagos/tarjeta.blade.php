<h3 class="text-success mb-4">Pagá con tarjeta</h3>

<p class="fs-5">Pagarás en la pasarela segura de Libélula (Visa o Mastercard).<br>
    Tus datos de tarjeta nunca pasan por este sistema.</p>

<p class="fs-5 mb-1">Monto a pagar:</p>
<h2 class="text-success fw-bold mb-4">Bs {{ number_format($pedido->total_pagar) }}</h2>

@if ($pedido->estado === 'Aprobado')
    <div class="alert alert-success fs-4 text-center p-5">
        ¡PAGO CONFIRMADO!<br>
        Tu pedido está en preparación.
        <div class="mt-3">
            <a href="{{ route('pedido.espera', $pedido->id_pedido) }}" class="btn btn-warning fw-bold">Ver estado del
                pago</a>
        </div>
    </div>
@else
    <a href="{{ route('pedido.pagar', $pedido->id_pedido) }}" class="btn btn-success btn-lg px-5 fw-bold">
        Pagar ahora con tarjeta
    </a>
    <div class="mt-3">
        <a href="{{ route('pedido.espera', $pedido->id_pedido) }}" class="btn btn-outline-warning">
            Ya pagué, ver estado del pago
        </a>
    </div>
@endif
