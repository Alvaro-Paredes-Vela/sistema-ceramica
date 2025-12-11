@extends('adminlte::page')

@section('title', 'Estado Actual de Pedidos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-info fw-bold">
            <i class="fas fa-tasks"></i> Estado Actual de Pedidos
        </h1>
        <div class="text-end">
            <h2 class="text-gold mb-0">{{ $total }}</h2>
            <small class="text-muted">pedidos totales</small>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <!-- GRAFICA TIPO TORTA -->
        <div class="col-lg-8">
            <div class="card bg-dark border-info shadow-lg">
                <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-bold mb-0">
                        <i class="fas fa-chart-pie"></i> Distribución de Pedidos
                    </h3>
                    <span class="badge bg-black text-info fs-5">
                        {{ now()->translatedFormat('d \\d\\e F \\d\\e Y') }}
                    </span>
                </div>
                <div class="card-body text-center py-5">
                    <canvas id="donaChart" height="280"></canvas>
                </div>
            </div>
        </div>

        <!-- TARJETAS DE ESTADO -->
        <div class="col-lg-4">
            <!-- PENDIENTES -->
            <div class="info-box bg-gradient-warning shadow-lg mb-3">
                <span class="info-box-icon text-dark"><i class="fas fa-clock fa-beat"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-dark fw-bold fs-5">Pendientes</span>
                    <span class="info-box-number text-dark h2 mb-0">{{ $pendientes }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-dark"
                            style="width: {{ $total > 0 ? ($pendientes / $total) * 100 : 0 }}%">
                        </div>
                    </div>
                    <small class="text-dark-50">{{ $total > 0 ? round(($pendientes / $total) * 100, 1) : 0 }}%</small>
                </div>
            </div>

            <!-- APROBADOS -->
            <div class="info-box bg-gradient-success shadow-lg mb-3">
                <span class="info-box-icon"><i class="fas fa-check-double"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text fw-bold fs-5">Aprobados</span>
                    <span class="info-box-number h2 mb-0">{{ $aprobados }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-dark"
                            style="width: {{ $total > 0 ? ($aprobados / $total) * 100 : 0 }}%">
                        </div>
                    </div>
                    <small class="text-white-50">{{ $total > 0 ? round(($aprobados / $total) * 100, 1) : 0 }}%</small>
                </div>
            </div>

            <!-- RECHAZADOS -->
            <div class="info-box bg-gradient-danger shadow-lg">
                <span class="info-box-icon"><i class="fas fa-times-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text fw-bold fs-5">Rechazados</span>
                    <span class="info-box-number h2 mb-0">{{ $rechazados }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-black"
                            style="width: {{ $total > 0 ? ($rechazados / $total) * 100 : 0 }}%">
                        </div>
                    </div>
                    <small class="text-white-50">{{ $total > 0 ? round(($rechazados / $total) * 100, 1) : 0 }}%</small>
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

        .fa-beat {
            animation: fa-beat 1.5s ease-in-out infinite;
        }

        @keyframes fa-beat {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }
        }

        .info-box {
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .info-box:hover {
            transform: translateY(-8px);
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('donaChart').getContext('2d');

        new Chart(ctx, {
            type: 'pie', // ← GRAFICO TORTA
            data: {
                labels: ['Pendientes', 'Aprobados', 'Rechazados'],
                datasets: [{
                    data: [{{ $pendientes }}, {{ $aprobados }}, {{ $rechazados }}],
                    backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                    borderColor: '#000',
                    borderWidth: 2,
                    hoverOffset: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#fff',
                            font: {
                                size: 16,
                                weight: 'bold'
                            },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.9)',
                        titleColor: '#D4AF37',
                        bodyColor: '#fff',
                        borderColor: '#D4AF37',
                        borderWidth: 2,
                        cornerRadius: 12,
                        callbacks: {
                            label: ctx => `${ctx.label}: ${ctx.parsed} pedidos`
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
    </script>
@stop
