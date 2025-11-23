@extends('adminlte::page')
@section('title', 'Stock Crítico')

@section('content_header')
    <h1 class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Stock Crítico</h1>
@stop

@section('content')
    <div class="card bg-dark border-danger shadow-lg">
        <div class="card-header bg-danger text-white">
            <h3 class="card-title fw-bold">Productos con Bajo Stock</h3>
        </div>
        <div class="card-body">
            @if ($productos->count() == 0)
                <div class="text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    <h3 class="text-success">¡Todo en orden!</h3>
                </div>
            @else
                <canvas id="stockChart" height="100" class="mb-4"></canvas>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead class="bg-black">
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Stock Actual</th>
                                <th class="text-center">Mínimo</th>
                                <th class="text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productos as $p)
                                <tr class="{{ $p->stock_actual == 0 ? 'table-danger' : '' }}">
                                    <td><strong>{{ $p->Nombre }}</strong></td>
                                    <td class="text-center text-danger fw-bold">{{ $p->stock_actual }}</td>
                                    <td class="text-center">{{ $p->stock_minimo }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger fs-6">
                                            {{ $p->stock_actual == 0 ? 'AGOTADO' : 'REPONER YA' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@stop

@section('js')
    <script>
        @if ($productos->count() > 0)
            new Chart(document.getElementById('stockChart'), {
                type: 'bar',
                data: {
                    labels: @json($productos->pluck('Nombre')),
                    datasets: [{
                        label: 'Stock Actual',
                        data: @json($productos->pluck('stock_actual')),
                        backgroundColor: '#dc3545',
                        borderColor: '#c82333',
                        borderWidth: 2
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            labels: {
                                color: '#fff'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#fff'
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
                    }
                }
            });
        @endif
    </script>
@stop
