@extends('adminlte::page')
@section('title', 'Ventas por Mes')

@section('content_header')
    <h1 class="text-success fw-bold"><i class="fas fa-chart-line"></i> Ventas por Mes {{ now()->year }}</h1>
@stop

@section('content')
    <div class="card bg-dark border-success shadow-lg">
        <div class="card-header bg-success text-white">
            <h3 class="card-title fw-bold">Evolución de Ingresos</h3>
        </div>
        <div class="card-body">
            <canvas id="ventasChart" height="100"></canvas>
        </div>
        <div class="card-footer bg-black">
            <div class="row text-center">
                <div class="col-md-4">
                    <h4 class="text-warning">Bs {{ number_format($totalAnual) }}</h4><small>Total Anual</small>
                </div>
                <div class="col-md-4">
                    <h4 class="text-success">Bs {{ number_format($mesActual) }}</h4><small>Mes Actual</small>
                </div>
                <div class="col-md-4">
                    <h4 class="text-gold">{{ $crecimiento >= 0 ? '+' : '' }}{{ $crecimiento }}%</h4><small>vs mes
                        anterior</small>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        new Chart(document.getElementById('ventasChart'), {
            type: 'line',
            data: {
                labels: @json($meses),
                datasets: [{
                    label: 'Ventas (Bs)',
                    data: @json($ventas),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40,167,69,0.3)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#D4AF37',
                    pointRadius: 7,
                    borderWidth: 4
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
    </script>
@stop
