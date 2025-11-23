{{-- resources/views/admin/pedidos/aprobados.blade.php --}}
@extends('adminlte::page')

@section('title', 'Pagos Aprobados - Tu Hogar Cerámica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-success fw-bold">
            Pagos Aprobados
        </h1>
        <span class="badge badge-success badge-lg">
            {{ $pedidos->count() }} aprobados
        </span>
    </div>
@stop

@section('content')
    <div class="card border-success shadow-lg" style="background: #1a1a1a;">
        <div class="card-header bg-success text-white">
            <h3 class="card-title mb-0 fw-bold">
                Pedidos Aprobados y en Proceso
            </h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead class="bg-black text-uppercase">
                        <tr>
                            <th class="text-center"># PEDIDO</th>
                            <th>CLIENTE</th>
                            <th>PRODUCTO</th>
                            <th class="text-center">CAJAS</th>
                            <th class="text-end">TOTAL</th>
                            <th>APROBADO POR</th>
                            <th>FECHA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedidos as $p)
                            <tr class="align-middle">
                                <!-- Solo un puntito verde a la izquierda para indicar que está aprobado -->
                                <td class="text-center position-relative">
                                    <span
                                        class="position-absolute start-0 top-50 translate-middle-y w-3 h-3 bg-success rounded-circle ms-2"></span>
                                    <strong class="text-success">#{{ $p->id_pedido }}</strong>
                                </td>
                                <td>
                                    <strong>{{ $p->cliente->nombre }} {{ $p->cliente->paterno }}</strong>

                                </td>
                                <td>
                                    <span class="badge bg-info text-dark px-3 py-2">
                                        {{ $p->detalles[0]->producto->nombre }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark fs-5 px-3 py-2">
                                        {{ $p->detalles[0]->cantidad_cajas }}
                                    </span>
                                </td>
                                <td class="text-end text-success fw-bold fs-5">
                                    Bs {{ number_format($p->total_pagar, 2) }}
                                </td>
                                <td><small class="text-muted">{{ $p->empleado->nombre ?? 'Sistema' }}</small></td>
                                <td>
                                    <small class="text-muted">
                                        {{ $p->fecha_aprobacion?->format('d/m/Y') }}<br>
                                        {{ $p->fecha_aprobacion?->format('H:i') }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <h5>No hay pagos aprobados aún</h5>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer text-center small text-muted bg-dark">
            Stock ya descontado • Pedido en preparación
        </div>
    </div>
@stop

@section('css')
    <style>
        .badge-lg {
            font-size: 1.2rem;
            padding: 0.6rem 1.2rem;
        }

        /* El puntito verde */
        .w-3 {
            width: 12px;
        }

        .h-3 {
            height: 12px;
        }
    </style>
@stop
