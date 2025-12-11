@extends('adminlte::page')

@section('title', 'Crear Cliente - Tu Hogar Cerámica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-warning fw-bold">Crear Nuevo Cliente</h1>
        <a href="{{ route('admin.clientes') }}" class="btn btn-outline-light">
            <i class="fas fa-arrow-left"></i> Volver a la lista
        </a>
    </div>
@stop

@section('content')
    <div class="card bg-dark border-warning shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h3 class="card-title fw-bold"><i class="fas fa-user-plus"></i> Formulario de Registro</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.clientes.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-gold">Nombre</label>
                        <input type="text" name="nombre" class="form-control bg-secondary text-white border-warning"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-gold">Apellido Paterno</label>
                        <input type="text" name="paterno" class="form-control bg-secondary text-white border-warning"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-gold">Apellido Materno</label>
                        <input type="text" name="materno" class="form-control bg-secondary text-white border-warning"
                            required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-gold">Correo Electrónico</label>
                        <input type="email" name="correo" class="form-control bg-secondary text-white border-warning"
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-gold">Teléfono</label>
                        <input type="text" name="telefono" class="form-control bg-secondary text-white border-warning"
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-gold">Dirección</label>
                    <textarea name="direccion" rows="3" class="form-control bg-secondary text-white border-warning" required></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg px-5 shadow-lg">
                        <i class="fas fa-save"></i> Guardar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')
    <style>
        .text-gold {
            color: #D4AF37 !important;
        }
    </style>
@stop
