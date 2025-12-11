@extends('adminlte::page')

@section('title', 'Stock Crítico - Alertas Urgentes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-danger fw-bold">
            <i class="fas fa-exclamation-triangle fa-beat"></i> Stock Crítico
        </h1>
        <div class="text-end">
            <h3 class="text-danger mb-0">{{ $productos->count() }}</h3>
            <small class="text-muted">productos en alerta</small>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        @if ($productos->count() == 0)
            <div class="col-12">
                <div class="card bg-dark border-success shadow-lg">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-check-circle text-success" style="font-size: 120px;"></i>
                        <h2 class="text-success mt-4 fw-bold">¡Todo en orden!</h2>
                        <p class="lead text-white">No hay productos con stock crítico</p>
                    </div>
                </div>
            </div>
        @else
            <!-- GRÁFICA SUPER BONITA -->
            <div class="col-12 mb-5">
                <div class="card bg-dark border-danger shadow-lg">
                    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title fw-bold">
                            <i class="fas fa-chart-bar"></i> Nivel de Stock Actual
                        </h3>
                        <span class="badge bg-black fs-5 px-4">
                            <i class="fas fa-skull-crossbones"></i>
                            {{ $productos->where('stock_actual', 0)->count() }} agotados
                        </span>
                    </div>
                    <div class="card-body">
                        <canvas id="stockChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <!-- TABLA DETALLADA -->
            <div class="col-12">
                <div class="card bg-dark border-danger shadow-lg">
                    <div class="card-header bg-black text-danger">
                        <h3 class="card-title fw-bold">
                            <i class="fas fa-list-alt"></i> Productos que Urgen Reponer
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0">
                                <thead class="bg-gradient-danger">
                                    <tr>
                                        <th>#</th>
                                        <th>Producto</th>
                                        <th class="text-center">Stock Actual</th>
                                        <th class="text-center">Mínimo</th>
                                        <th class="text-center">Faltan</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($productos as $index => $item)
                                        @php
                                            $p = $item->producto;
                                            $faltan = max(0, $item->stock_minimo - $item->stock_actual);
                                        @endphp
                                        <tr class="border-bottom border-secondary"> {{-- Fondo limpio, solo borde sutil --}}
                                            <td class="text-warning fw-bold">{{ $index + 1 }}</td>
                                            <td>
                                                <strong class="text-white">{{ $p->nombre }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $p->medida->ancho_cm }}x{{ $p->medida->largo_cm }} cm
                                                    @if ($p->categoria)
                                                        - {{ $p->categoria->nombre_cat }}
                                                    @endif
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                @if ($item->stock_actual == 0)
                                                    <h4
                                                        class="mb-0 text-black bg-danger px-3 py-1 rounded fw-bold d-inline-block">
                                                        0</h4>
                                                @else
                                                    <h4 class="mb-0 text-danger fw-bold">{{ $item->stock_actual }}</h4>
                                                @endif
                                            </td>
                                            <td class="text-center text-white">{{ $item->stock_minimo }}</td>
                                            <td class="text-center text-warning fw-bold">{{ $faltan }}</td>
                                            <td class="text-center">
                                                @if ($item->stock_actual == 0)
                                                    <span class="badge bg-black text-danger fs-6 px-4">AGOTADO</span>
                                                @else
                                                    <span class="badge bg-gradient-danger text-white fs-6 px-4">REPONER
                                                        YA</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.productos.index') }}"
                                                    class="btn btn-sm btn-outline-warning border-2">
                                                    <i class="fas fa-plus-circle"></i> Ingresar Stock
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@stop

@section('css')
    <style>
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

        .text-gold {
            color: #D4AF37 !important;
        }

        .card {
            border-radius: 15px;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.15) !important;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @if ($productos->count() > 0)
            const ctx = document.getElementById('stockChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($productos->pluck('producto.nombre')),
                    datasets: [{
                            label: 'Stock Actual',
                            data: @json($productos->pluck('stock_actual')),
                            backgroundColor: '#dc3545',
                            borderColor: '#c82333',
                            borderWidth: 4,
                            borderRadius: 12,
                            borderSkipped: false,
                        },
                        {
                            label: 'Stock Mínimo',
                            data: @json($productos->pluck('stock_minimo')),
                            backgroundColor: 'rgba(255, 255, 255, 0.25)',
                            borderColor: '#D4AF37',
                            borderWidth: 3,
                            borderRadius: 12,
                            type: 'line',
                            borderDash: [10, 5],
                            pointBackgroundColor: '#D4AF37',
                            pointRadius: 8,
                            pointHoverRadius: 12,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: '#fff',
                                font: {
                                    size: 16,
                                    weight: 'bold'
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.9)',
                            titleColor: '#D4AF37',
                            bodyColor: '#fff',
                            titleFont: {
                                size: 16
                            },
                            bodyFont: {
                                size: 14
                            },
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y + ' cajas';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#fff',
                                font: {
                                    size: 14
                                },
                                callback: function(value) {
                                    return value + ' cajas';
                                }
                            },
                            grid: {
                                color: 'rgba(255,255,255,0.15)'
                            }
                        },
                        x: {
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
                        easing: 'easeInOutQuart'
                    }
                }
            });
        @endif
    </script>
@stop
