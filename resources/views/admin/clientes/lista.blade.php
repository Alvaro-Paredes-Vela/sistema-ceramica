@extends('adminlte::page')

@section('title', 'Lista de Clientes - Tu Hogar Cerámica')

@section('content_header')
    <h1 class="text-warning fw-bold">Gestión de Clientes</h1>
@stop

@section('content')
    <div class="card bg-dark border-warning shadow-lg">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold"><i class="fas fa-users"></i> Lista de Clientes</h3>

            {{-- BUSCADOR + BOTÓN NUEVO CLIENTE (a la derecha, como antes) --}}
            <div class="d-flex align-items-center gap-3">
                <input type="text" id="searchCliente"
                    class="form-control form-control-sm bg-secondary text-white border-warning"
                    placeholder="Buscar por nombre..." style="width: 280px;">
                <a href="{{ route('admin.clientes.create') }}" class="btn btn-dark btn-sm">
                    <i class="fas fa-plus"></i> Nuevo Cliente
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-white" id="tablaClientes">
                    <thead class="bg-gradient-info text-dark">
                        <tr>
                            <th>Nombre Completo</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Pedidos</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="clientesBody">
                        @forelse($clientes as $c)
                            <tr data-nombre="{{ strtolower($c->nombre . ' ' . $c->paterno . ' ' . $c->materno) }}">
                                <td>{{ $c->nombre }} {{ $c->paterno }} {{ $c->materno }}</td>
                                <td>{{ $c->correo }}</td>
                                <td>{{ $c->telefono }}</td>
                                <td>{{ $c->direccion }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $c->pedidos()->count() }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.clientes.show', $c->id) }}" class="btn btn-sm btn-info"
                                        title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.clientes.edit', $c->id) }}" class="btn btn-sm btn-warning"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No hay clientes registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $clientes->links() }}
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.getElementById('searchCliente').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#clientesBody tr');

            filas.forEach(fila => {
                let nombre = fila.getAttribute('data-nombre') || '';
                fila.style.display = nombre.includes(filtro) ? '' : 'none';
            });
        });
    </script>
@stop
