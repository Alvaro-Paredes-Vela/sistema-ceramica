@extends('adminlte::page')

@section('title', 'Medidas')

@section('content_header')
    <h1>Medidas de Productos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header bg-warning">
            <h3 class="card-title">Agregar Nueva Medida</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.medidas') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-4">
                        <label>Ancho (cm)</label>
                        <input type="number" step="0.01" name="ancho_cm" class="form-control" placeholder="60.00"
                            required>
                    </div>
                    <div class="col-4">
                        <label>Largo (cm)</label>
                        <input type="number" step="0.01" name="largo_cm" class="form-control" placeholder="60.00"
                            required>
                    </div>
                    <div class="col-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-plus"></i> Agregar Medida
                        </button>
                    </div>
                </div>
                @error('ancho_cm')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                @error('largo_cm')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Medidas Registradas ({{ $medidas->count() }})</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <tbody>
                    @forelse($medidas as $m)
                        <tr>
                            <td><strong>{{ $m->ancho_cm }} × {{ $m->largo_cm }} cm</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4">No hay medidas registradas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif
    @if (session('error'))
        <script>
            toastr.error("{{ session('error') }}");
        </script>
    @endif
@stop
