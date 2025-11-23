@extends('adminlte::page')
@section('title', 'Top 10 Productos Más Vendidos')

@section('content_header')
    <h1 class="text-warning fw-bold"><i class="fas fa-trophy"></i> Top 10 Productos Más Vendidos</h1>
@stop

@section('content')
    <div class="card bg-dark border-warning shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h3 class="card-title fw-bold">Ranking {{ now()->year }}</h3>
        </div>
        <div class="card-body">
            <canvas id="topChart" height="140"></canvas>
        </div>
    </div>
@stop

@section('js')
    <script>
        new Chart(document.getElementById('topChart'), {
            type: 'bar',
            data: {
                labels: @json($productos->pluck('Nombre')),
                datasets: [{
                    label: 'Cajas Vendidas',
                    data: @json($productos->pluck('total_cajas')),
                    backgroundColor: 'rgba(212,175,55,0.9)',
                    borderColor: '#D4AF37',
                    borderWidth: 3
                }]
            },
            options: {
                indexAxis: 'y',
                plugins: {
                    legend: {
                        labels: {
                            color: '#fff'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#fff'
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    y: {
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
