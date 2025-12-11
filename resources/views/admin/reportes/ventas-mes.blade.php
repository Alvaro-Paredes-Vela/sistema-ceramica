@extends('adminlte::page')

@section('title', 'Ventas por Mes ' . now()->year)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-success fw-bold">
            <i class="fas fa-chart-line"></i> Ventas por Mes {{ now()->year }}
        </h1>
        <div class="text-end">
            <h3 class="text-gold mb-0">Bs {{ number_format($totalAnual, 0, ',', '.') }}</h3>
            <small class="text-muted">Ingresos Totales {{ now()->year }}</small>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <!-- GRÁFICA PRINCIPAL -->
        <div class="col-12">
            <div class="card bg-dark border-success shadow-lg">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-chart-area"></i> Evolución de Ventas Mensuales
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="ventasChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- TARJETAS RESUMEN -->
        <div class="col-md-4">
            <div class="info-box bg-gradient-success shadow-lg">
                <span class="info-box-icon"><i class="fas fa-calendar-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Mes Actual</span>
                    <span class="info-box-number text-white h3 mb-0">
                        Bs {{ number_format($mesActual, 0, ',', '.') }}
                    </span>
                    <small class="text-white-50">{{ now()->translatedFormat('F') }}</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box {{ $crecimiento >= 0 ? 'bg-gradient-info' : 'bg-gradient-danger' }} shadow-lg">
                <span class="info-box-icon">
                    <i class="fas fa-arrow-{{ $crecimiento >= 0 ? 'up' : 'down' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Crecimiento</span>
                    <span class="info-box-number text-white h3 mb-0">
                        {{ $crecimiento >= 0 ? '+' : '' }}{{ $crecimiento }}%
                    </span>
                    <small class="text-white-50">vs mes anterior</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-gradient-warning shadow-lg">
                <span class="info-box-icon"><i class="fas fa-trophy"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-dark">Mejor Mes</span>
                    <span class="info-box-number text-dark h4 mb-0">
                        {{ $mejorMes ?? 'Sin datos' }}
                    </span>
                    <small class="text-dark">Bs {{ number_format($mejorVenta ?? 0, 0, ',', '.') }}</small>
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
            border-radius: 15px;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('ventasChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($meses),
                datasets: [{
                    label: 'Ventas Mensuales (Bs)',
                    data: @json($ventas),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.3)',
                    borderWidth: 4,
                    pointBackgroundColor: '#D4AF37',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 8,
                    pointHoverRadius: 12,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#fff',
                            font: {
                                size: 14
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Bs ' + context.parsed.y.toLocaleString('es-BO');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            color: '#fff',
                            callback: function(value) {
                                return 'Bs ' + value.toLocaleString('es-BO');
                            }
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#fff'
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeInOutQuart'
                }
            }
        });
    </script>
@stop
