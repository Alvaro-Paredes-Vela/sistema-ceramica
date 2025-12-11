@extends('adminlte::page')

@section('title', 'Lista de Empleados - Tu Hogar Cerámica')

@section('content_header')
    <h1 class="text-warning fw-bold">Gestión de Empleados</h1>
@stop

@section('content')
    <div class="card bg-dark border-warning shadow-lg">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold"><i class="fas fa-users-cog"></i> Lista de Empleados</h3>
            <input type="text" id="searchEmpleado"
                class="form-control form-control-sm bg-secondary text-white border-warning"
                placeholder="Buscar por nombre completo..." style="width: 300px;">
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-white" id="tablaEmpleados">
                    <thead class="bg-gradient-warning text-dark">
                        <tr>
                            <th>Foto</th>
                            <th>Nombre Completo</th>
                            <th>Cargo</th>
                            <th>Login</th>
                            <th>Sueldo</th>
                            <th>Ingreso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="empleadosBody">
                        @forelse($empleados as $e)
                            <tr data-nombre="{{ strtolower($e->nombre . ' ' . $e->paterno . ' ' . $e->materno) }}">
                                <td class="text-center">
                                    @if ($e->foto)
                                        <img src="{{ asset('storage/' . $e->foto) }}" class="rounded-circle" width="50"
                                            height="50">
                                    @else
                                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width:50px;height:50px;">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $e->nombre }} {{ $e->paterno }} {{ $e->materno }}</td>
                                <td>
                                    <span class="badge {{ $e->cargo === 'Gerente' ? 'bg-danger' : 'bg-info' }}">
                                        {{ $e->cargo }}
                                    </span>
                                </td>
                                <td>{{ $e->login }}</td>
                                <td>Bs {{ number_format($e->sueldo, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($e->fechaIngreso)->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.empleados.edit', $e->id) }}" class="btn btn-sm btn-warning"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No hay empleados registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $empleados->links() }}
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.getElementById('searchEmpleado').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#empleadosBody tr');

            filas.forEach(fila => {
                let nombre = fila.getAttribute('data-nombre') || '';
                fila.style.display = nombre.includes(filtro) ? '' : 'none';
            });
        });
    </script>
@stop
