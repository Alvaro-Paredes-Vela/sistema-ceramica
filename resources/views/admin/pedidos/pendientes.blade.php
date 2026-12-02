{{-- resources/views/admin/pedidos/pendientes.blade.php --}}
@extends('adminlte::page')

@section('title', 'Pagos Pendientes - Tu Hogar Cerámica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-warning fw-bold">
            Pagos Pendientes
        </h1>
        <span class="badge badge-danger badge-lg">
            {{ $pedidos->count() }} en espera
        </span>
    </div>
@stop

@section('content')
    <div class="card border-warning shadow-lg" style="background: #1a1a1a;">
        <div class="card-header bg-warning text-dark">
            <h3 class="card-title mb-0 fw-bold">
                Verificación de Comprobantes
            </h3>
        </div>

        <div class="card-body p-0">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible m-3">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible m-3">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead class="bg-black text-uppercase">
                        <tr>
                            <th class="text-center"># PEDIDO</th>
                            <th>CLIENTE</th>
                            <th>PRODUCTO</th>
                            <th class="text-center">CAJAS</th>
                            <th class="text-end">TOTAL</th>
                            <th>FECHA</th>
                            <th class="text-center">MÉTODO</th>
                            <th class="text-center">COMPROBANTE</th>
                            <th class="text-center">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedidos as $p)
                            <tr class="align-middle">
                                <td class="text-center"><strong class="text-warning">#{{ $p->id_pedido }}</strong></td>
                                <td>
                                    <div>
                                        <strong>{{ $p->cliente->nombre }} {{ $p->cliente->paterno }}</strong>

                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark px-3 py-2">
                                        {{ $p->detalles[0]->producto->nombre }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success fs-5 px-3 py-2">
                                        {{ $p->detalles[0]->cantidad_cajas }}
                                    </span>
                                </td>
                                <td class="text-end text-success fw-bold fs-5">
                                    Bs {{ number_format($p->total_pagar, 2) }}
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $p->created_at->format('d/m/Y') }}<br>
                                        {{ $p->created_at->format('H:i') }}
                                    </small>
                                </td>

                                <!-- VER COMPROBANTE -->
                                <td class="text-center">
                                    <span class="badge badge-secondary px-3 py-2">{{ $p->metodo_pago_nombre }}</span>
                                </td>

                                <td class="text-center">
                                    @if ($p->comprobante_image)
                                        <a href="{{ asset('storage/' . $p->comprobante_image) }}" target="_blank"
                                            class="btn btn-sm btn-info">Ver</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <!-- ACCIONES 100% IGUAL QUE SOAT (Bootstrap 4) -->
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <form action="{{ route('admin.pedido.aprobar', $p->id_pedido) }}" method="POST"
                                            style="display:inline">
                                            @csrf
                                            @if ($p->pago_automatico)
                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    Verificar pago
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('¿Aprobar pago y descontar stock?')">
                                                    Aprobar
                                                </button>
                                            @endif
                                        </form>

                                        @unless ($p->pago_automatico)
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#rechazarModal{{ $p->id_pedido }}">
                                                Rechazar
                                            </button>
                                        @endunless
                                    </div>
                                </td>
                            </tr>

                            @unless ($p->pago_automatico)
                                <div class="modal fade" id="rechazarModal{{ $p->id_pedido }}" tabindex="-1">
                                    <div class="modal-dialog modal-md">
                                        <form action="{{ route('admin.pedido.rechazar', $p->id_pedido) }}" method="POST">
                                            @csrf
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">
                                                        Rechazar Pedido #{{ $p->id_pedido }}
                                                    </h5>
                                                    <button type="button" class="close text-white"
                                                        data-dismiss="modal">×</button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Cliente:</strong> {{ $p->cliente->nombre }}
                                                        {{ $p->cliente->paterno }}</p>
                                                    <p><strong>Producto:</strong>
                                                        {{ $p->detalles[0]->producto->nombre }}</p>
                                                    <p><strong>Total:</strong> Bs {{ number_format($p->total_pagar) }}</p>

                                                    <div class="form-group mt-3">
                                                        <label class="font-weight-bold">Motivo del rechazo *</label>
                                                        <textarea name="motivo_rechazo" class="form-control" rows="4"
                                                            placeholder="Ej: Monto incorrecto, comprobante ilegible..." required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                    <button type="submit" class="btn btn-danger">
                                                        Rechazar Pago
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endunless
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <h5>No hay pagos pendientes</h5>
                                    <p>Todos los comprobantes están procesados.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer text-center small text-muted bg-dark">
            Los pagos aprobados descontarán stock automáticamente.
        </div>
    </div>
@stop

@section('css')
    <style>
        .badge-lg {
            font-size: 1.2rem;
            padding: 0.6rem 1.2rem;
        }

        .modal-content {
            border-radius: 1rem;
        }
    </style>
@stop
