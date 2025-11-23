@extends('adminlte::page')

@section('title', 'Categorías')

@section('content_header')
    <h1>Categorías de Productos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header bg-success">
            <h3 class="card-title">Registrar Nueva Categoría</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.categorias') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-8">
                        <input type="text" name="nombre_cat" class="form-control"
                            placeholder="Ej: Porcelanato, Cerámica, Revestimiento..." required>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-plus"></i> Agregar Categoría
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Categorías Registradas ({{ $categorias->count() }})</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <tbody>
                    @forelse($categorias as $cat)
                        <tr>
                            <td><strong>{{ $cat->nombre_cat }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4">No hay categorías registradas aún</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif
@stop
