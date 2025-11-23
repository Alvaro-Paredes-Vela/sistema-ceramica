@extends('adminlte::page')
@section('title', 'Estado de Pedidos')

@section('content_header')
    <h1 class="text-info fw-bold"><i class="fas fa-tasks"></i> Estado Actual de Pedidos</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card bg-dark border-info shadow-lg">
                <div class="card-header bg-info text-dark">
                    <h3 class="card-title fw-bold">Distribución de Pedidos</h3>
                </div>
                <div class="card-body text-center">
                    <canvas id="donaChart" width="400" height="400"></canvas>
                    <h2 class="text-warning mt-4">Total: {{ $total }} pedidos</h2>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        new Chart(document.getElementById('donaChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pendientes', 'Aprobados', 'Rechazados'],
                datasets: [{
                    data: [{{ $pendientes }}, {{ $aprobados }}, {{ $rechazados }}],
                    backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                    borderColor: '#000',
                    borderWidth: 5,
                    hoverOffset: 15
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#fff',
                            font: {
                                size: 16
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.label + ': ' + ctx.parsed + ' pedidos'
                        }
                    }
                }
            }
        });
    </script>
@stop
