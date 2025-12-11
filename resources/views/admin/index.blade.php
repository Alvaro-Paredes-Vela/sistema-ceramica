{{-- resources/views/admin/dashboard/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Dashboard - Tu Hogar Cerámica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-center text-md-left">
            <h1 class="m-0 text-warning fw-bold">
                Bienvenido/a, {{ $empleado->nombre }}
            </h1>
            <small class="text-muted">Hoy es {{ now()->format('l d \d\e F \d\e Y') }}</small>
        </div>

        {{-- BOTÓN CERRAR SESIÓN (estilo dorado, elegante y visible) --}}
        <div>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-warning btn-lg shadow-lg px-4"
                    onclick="return confirm('¿Estás seguro de cerrar sesión?')">
                    <i class="fas fa-sign-out-alt mr-2"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
@stop

@section('content')

    {{-- BIENVENIDA ELEGANTE Y SIMPLE --}}
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="card bg-dark border-warning shadow-lg">
                <div class="card-body p-5">
                    <div class="row align-items-center text-center text-md-left">

                        {{-- FOTO DEL EMPLEADO --}}
                        <div class="col-md-3 text-center">
                            @if ($empleado->foto ?? false)
                                <img src="{{ asset('storage/' . $empleado->foto) }}"
                                    class="rounded-circle shadow-lg border border-warning"
                                    style="width: 160px; height: 160px; object-fit: cover; border-width: 6px !important;">
                            @else
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto shadow-lg border border-warning"
                                    style="width: 160px; height: 160px; border-width: 6px !important;">
                                    <i class="fas fa-user-tie text-white" style="font-size: 70px;"></i>
                                </div>
                            @endif
                        </div>

                        {{-- TEXTO DE BIENVENIDA --}}
                        <div class="col-md-9 mt-4 mt-md-0">
                            <h2 class="text-white fw-bold mb-2">
                                ¡Que tengas un excelente día, {{ $empleado->nombre }}!
                            </h2>
                            <p class="lead text-gold mb-2">
                                <i class="fas fa-briefcase mr-2"></i>
                                <strong>Cargo:</strong> {{ $empleado->cargo }}
                            </p>
                            <p class="text-muted mb-3">
                                <i class="fas fa-calendar-check mr-2"></i>
                                @php
                                    $fechaIngreso = $empleado->fechaIngreso
                                        ? \Carbon\Carbon::make($empleado->fechaIngreso)->translatedFormat(
                                            'd \d\e F \d\e Y',
                                        )
                                        : 'Fecha no registrada';
                                @endphp
                                En la empresa desde el <strong class="text-gold">{{ $fechaIngreso }}</strong>
                            </p>

                            <div class="mt-4">
                                <a href="{{ route('admin.pendientes') }}" class="btn btn-warning btn-lg px-5 shadow-lg">
                                    <i class="fas fa-clock"></i> Pagos Pendientes ({{ $pendientes }})
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- VISTA PREVIA RÁPIDA - 4 TARJETAS BONITAS --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="info-box bg-warning shadow-lg">
                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-dark fw-bold">Pendientes</span>
                    <span class="info-box-number text-dark">{{ $pendientes }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box bg-success shadow-lg">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Aprobados</span>
                    <span class="info-box-number">{{ $aprobados }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box bg-danger shadow-lg">
                <span class="info-box-icon"><i class="fas fa-times-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Rechazados</span>
                    <span class="info-box-number">{{ $rechazados }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box bg-info shadow-lg">
                <span class="info-box-icon"><i class="fas fa-gem"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Productos</span>
                    <span class="info-box-number">{{ $totalProductos }}</span>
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

        .info-box {
            border-radius: 1rem;
            overflow: hidden;
        }

        .info-box-icon {
            font-size: 2.5rem;
        }

        /* Hace que el botón de cerrar sesión se vea perfecto en móviles */
        @media (max-width: 576px) {
            .btn-outline-warning {
                font-size: 0.9rem;
                padding: 0.5rem 1rem;
            }
        }
    </style>
@stop
