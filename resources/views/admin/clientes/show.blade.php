@extends('adminlte::page')

@section('title', 'Detalle del Cliente - Tu Hogar Cerámica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-warning fw-bold">
            <i class="fas fa-user"></i> Detalle del Cliente
        </h1>
        <a href="{{ route('admin.clientes') }}" class="btn btn-outline-light">
            <i class="fas fa-arrow-left"></i> Volver a la lista
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-dark border-warning shadow-lg">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-id-card"></i> Información Personal
                    </h3>
                </div>
                <div class="card-body text-white">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1"><strong class="text-gold">Nombre Completo:</strong></p>
                            <h4>{{ $cliente->nombre }} {{ $cliente->paterno }} {{ $cliente->materno }}</h4>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1"><strong class="text-gold">Correo Electrónico:</strong></p>
                            <h5><i class="fas fa-envelope text-info"></i> {{ $cliente->correo }}</h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1"><strong class="text-gold">Teléfono:</strong></p>
                            <h5><i class="fas fa-phone text-success"></i> {{ $cliente->telefono }}</h5>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1"><strong class="text-gold">Dirección:</strong></p>
                            <h5><i class="fas fa-map-marker-alt text-danger"></i> {{ $cliente->direccion }}</h5>
                        </div>
                    </div>

                    <hr class="bg-secondary">

                    <div class="text-center mt-4">
                        <h4 class="text-gold mb-3">
                            <i class="fas fa-shopping-cart"></i> Historial de Pedidos
                        </h4>
                        <span class="badge bg-success fs-4 px-4 py-3">
                            {{ $cliente->pedidos()->count() }} pedido(s) realizado(s)
                        </span>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.clientes.edit', $cliente->id) }}"
                            class="btn btn-warning btn-lg px-5 shadow">
                            <i class="fas fa-edit"></i> Editar Cliente
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .text-gold {
            color: #D4AF37 !important;
        }

        .card {
            border-radius: 15px;
        }
    </style>
@stop
