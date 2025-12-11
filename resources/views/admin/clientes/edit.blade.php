@extends('adminlte::page')

@section('title', 'Editar Cliente')

@section('content_header')
    <h1 class="text-warning fw-bold">Editar Cliente</h1>
@stop

@section('content')
    <div class="card bg-dark border-warning shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h3 class="card-title fw-bold">Formulario de Edición</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.clientes.update', $cliente->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Paterno</label>
                        <input type="text" name="paterno" value="{{ old('paterno', $cliente->paterno) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Materno</label>
                        <input type="text" name="materno" value="{{ old('materno', $cliente->materno) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-gold">Correo</label>
                        <input type="email" name="correo" value="{{ old('correo', $cliente->correo) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-gold">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-gold">Dirección</label>
                    <textarea name="direccion" rows="3" class="form-control bg-secondary text-white border-warning" required>{{ old('direccion', $cliente->direccion) }}</textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="{{ route('admin.clientes') }}" class="btn btn-secondary btn-lg px-5">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@stop
