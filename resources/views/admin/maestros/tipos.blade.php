@extends('adminlte::page')

@section('title', 'Tipos de Cerámica')

@section('content_header')
    <h1>Tipos de Cerámica</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header bg-info">
            <h3 class="card-title">Agregar Nuevo Tipo</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tipos') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-8">
                        <input type="text" name="nombre" class="form-control"
                            placeholder="Ej: Pulido, Mate, Antideslizante..." required>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-info btn-block">
                            <i class="fas fa-plus"></i> Agregar Tipo
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tipos Registrados ({{ $tipos->count() }})</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <tbody>
                    @forelse($tipos as $t)
                        <tr>
                            <td><strong>{{ $t->nombre }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4">No hay tipos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
