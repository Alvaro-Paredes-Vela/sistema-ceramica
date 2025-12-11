@extends('adminlte::page')

@section('title', 'Top 10 Productos Más Vendidos {{ now()->year }}')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-warning fw-bold">
            <i class="fas fa-trophy"></i> Top 10 Productos Más Vendidos
        </h1>
        <div class="text-end">
            <h3 class="text-gold mb-0">{{ now()->year }}</h3>
            <small class="text-muted">Ranking Anual</small>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <!-- GRÁFICA PRINCIPAL -->
        <div class="col-12">
            <div class="card bg-dark border-warning shadow-lg">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-bold mb-0">
                        <i class="fas fa-medal"></i> Ranking de Ventas por Cajas
                    </h3>
                    <div>
                        <span class="badge bg-dark text-warning fs-6 px-3 py-2">
                            <i class="fas fa-boxes"></i> Total Cajas Vendidas: {{ $productos->sum('total_cajas') }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="topChart" height="140"></canvas>
                </div>
            </div>
        </div>

        <!-- TARJETAS DE RESUMEN (OPCIONALES) -->
        <div class="col-md-4 mt-4">
            <div class="info-box bg-gradient-warning shadow-lg">
                <span class="info-box-icon text-dark"><i class="fas fa-crown"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-dark">Producto Estrella</span>
                    <span class="info-box-number text-dark h4 mb-0">
                        {{ $productos->first()?->nombre ?? 'N/A' }}
                    </span>
                    <small class="text-dark-50">
                        {{ $productos->first()?->total_cajas ?? 0 }} cajas vendidas
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4 mt-4">
            <div class="info-box bg-gradient-success shadow-lg">
                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cajas</span>
                    <span class="info-box-number h3 mb-0">
                        {{ number_format($productos->sum('total_cajas')) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mt-4">
            <div class="info-box bg-gradient-info shadow-lg">
                <span class="info-box-icon"><i class="fas fa-gem"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Productos en Top</span>
                    <span class="info-box-number h3 mb-0">
                        {{ $productos->count() }}/10
                    </span>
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
        const ctx = document.getElementById('topChart').getContext('2d');

        // Colores dorados degradados para cada barra
        const colores = [
            'rgba(255, 215, 0, 0.9)', // Oro puro
            'rgba(255, 193, 7, 0.85)',
            'rgba(255, 182, 0, 0.8)',
            'rgba(255, 170, 0, 0.75)',
            'rgba(255, 160, 0, 0.7)',
            'rgba(255, 150, 0, 0.65)',
            'rgba(255, 140, 0, 0.6)',
            'rgba(255, 130, 0, 0.55)',
            'rgba(255, 120, 0, 0.5)',
            'rgba(255, 110, 0, 0.45)'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($productos->pluck('nombre')),
                datasets: [{
                    label: 'Cajas Vendidas',
                    data: @json($productos->pluck('total_cajas')),
                    backgroundColor: colores,
                    borderColor: '#D4AF37',
                    borderWidth: 3,
                    borderRadius: 10,
                    borderSkipped: false,
                }]
            },
            options: {
                indexAxis: 'y', // Barras horizontales
                responsive: true,
                plugins: {
                    legend: {
                        display: false // Quitamos la leyenda porque ya es obvio
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.x + ' cajas';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#fff',
                            font: {
                                size: 14
                            }
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#fff',
                            font: {
                                size: 13,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutBounce'
                },
                // Efecto de ranking con números
                plugins: {
                    datalabels: {
                        color: '#000',
                        anchor: 'end',
                        align: 'end',
                        font: {
                            weight: 'bold',
                            size: 16
                        },
                        formatter: (value, context) => context.chart.data.index + 1
                    }
                }
            },
            plugins: [{
                id: 'ranking',
                afterDatasetsDraw(chart) {
                    const {
                        ctx,
                        data
                    } = chart;
                    ctx.save();
                    data.datasets[0].data.forEach((value, index) => {
                        const meta = chart.getDatasetMeta(0);
                        const bar = meta.data[index];
                        ctx.fillStyle = '#000';
                        ctx.font = 'bold 20px Arial';
                        ctx.textAlign = 'left';
                        ctx.fillText((index + 1) + '°', bar.x + 10, bar.y + 5);
                    });
                }
            }]
        });
    </script>
@stop
