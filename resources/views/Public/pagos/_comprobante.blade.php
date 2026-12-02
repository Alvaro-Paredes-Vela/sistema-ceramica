@if ($pedido->estado === 'Aprobado')
    <div class="alert alert-success fs-4 text-center p-5">
        ¡PAGO APROBADO!<br>
        Tu pedido está en preparación. Te contactaremos pronto.
    </div>
@elseif ($pedido->estado === 'Pendiente' && $pedido->comprobante_image)
    <div class="alert alert-info fs-4 text-center p-5">
        Comprobante recibido correctamente<br>
        <strong>Esperando aprobación del administrador...</strong>
        <div class="mt-3">
            <a href="{{ route('pedido.espera', $pedido->id_pedido) }}" class="btn btn-warning fw-bold">
                Ver estado del pago
            </a>
        </div>
    </div>
@else
    <div class="alert alert-warning fs-4 mb-4">
        @if ($pedido->estado === 'Rechazado' && $pedido->motivo_rechazo)
            <strong>Tu pago anterior fue rechazado:</strong><br>
            <em class="text-danger">{{ $pedido->motivo_rechazo }}</em>
            <hr>
            Podés volver a pagar y subir un nuevo comprobante
        @else
            Cuando pagues, subí tu comprobante
        @endif
    </div>

    <form action="{{ route('pedido.subir-comprobante', $pedido->id_pedido) }}" method="POST" enctype="multipart/form-data"
        class="mt-4">
        @csrf
        <div class="mb-3">
            <label class="form-label text-warning fs-4 fw-bold">
                {{ $pedido->estado === 'Rechazado' ? 'Subí tu nuevo comprobante' : 'Subí tu comprobante' }}
            </label>
            <input type="file" name="comprobante" accept="image/*" required
                class="form-control form-control-lg bg-dark text-white border-warning">
            @error('comprobante')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success btn-lg px-5 fw-bold">
            {{ $pedido->estado === 'Rechazado' ? 'Enviar Nuevo Comprobante' : 'Enviar Comprobante' }}
        </button>
    </form>
@endif
