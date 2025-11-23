@extends('adminlte::page')

@section('title', 'Productos - Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Gestión de Productos</h1>
        <a href="{{ route('admin.productos.create') }}" class="btn btn-success">
            Nuevo Producto
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado de Productos</h3>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="80">Imagen</th>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Tipo</th>
                                    <th>Medida</th>
                                    <th>Precio Caja</th>
                                    <th>Piezas/Caja</th>
                                    <th>Stock</th>
                                    <th>Estado</th>
                                    <th width="150">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($productos as $p)
                                    <tr>
                                        <td>
                                            @if ($p->imagen)
                                                <img src="{{ asset($p->imagen) }}" alt="{{ $p->nombre }}"
                                                    class="img-thumbnail" width="60">
                                            @else
                                                <span class="text-muted">Sin imagen</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $p->nombre }}</strong></td>

                                        <td>{{ $p->categoria->nombre_cat ?? 'Sin categoría' }}</td>
                                        <td>{{ $p->tipoCeramica->nombre ?? 'Sin tipo' }}</td>

                                        <td>
                                            @if ($p->medida)
                                                {{ $p->medida->ancho_cm }} × {{ $p->medida->largo_cm }} cm
                                            @else
                                                Sin medida
                                            @endif
                                        </td>

                                        <td>S/ {{ number_format($p->precio_caja, 2) }}</td>
                                        <td>{{ $p->piezas_por_caja }}</td>

                                        <!-- STOCK CON ALERTA DE COLOR -->
                                        <td class="text-center">
                                            <span
                                                class="badge {{ ($p->inventario->stock_actual ?? 0) < ($p->inventario->stock_minimo ?? 10) ? 'bg-danger' : 'bg-success' }} px-3 py-2">
                                                {{ $p->inventario->stock_actual ?? 0 }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge {{ $p->activo ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $p->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>

                                        <!-- ACCIONES -->
                                        <td>
                                            <div class="btn-group" role="group">

                                                <!-- BOTÓN INGRESAR STOCK -->
                                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal"
                                                    data-target="#modalIngreso{{ $p->id_producto }}">
                                                    Stock
                                                </button>

                                                <!-- BOTÓN EDITAR -->
                                                <a href="{{ route('admin.productos.edit', $p->id_producto) }}"
                                                    class="btn btn-warning btn-sm">
                                                    Editar
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- MODAL PARA INGRESAR STOCK -->
                                    <div class="modal fade" id="modalIngreso{{ $p->id_producto }}">
                                        <div class="modal-dialog modal-sm">
                                            <form action="{{ route('admin.productos.ingresar-stock') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id_producto" value="{{ $p->id_producto }}">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title">Ingresar Stock</h5>
                                                        <button type="button" class="close"
                                                            data-dismiss="modal">×</button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <p class="mb-2"><strong>{{ Str::limit($p->nombre, 35) }}</strong>
                                                        </p>
                                                        <p class="text-muted mb-3">
                                                            Stock actual: <strong class="text-primary">
                                                                {{ $p->inventario->stock_actual ?? 0 }} cajas
                                                            </strong>
                                                        </p>
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Cajas a ingresar</label>
                                                            <input type="number" name="cantidad"
                                                                class="form-control text-center" min="1"
                                                                max="5000" value="10" required autofocus>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-success btn-block">
                                                            Ingresar Stock
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4 text-muted">
                                            No hay productos registrados
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
@stop

@section('js')
    <script>
        // Cerrar alertas automáticamente
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    </script>
@stop
