@extends('adminlte::page')

@section('title', 'Detalle del empleado')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Detalle del empleado</h1>
        <a href="{{ route('admin.empleados') }}" class="btn btn-secondary">Volver a la lista</a>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Nombre</dt>
                <dd class="col-sm-8">{{ $empleado->nombre }} {{ $empleado->paterno }} {{ $empleado->materno }}</dd>

                <dt class="col-sm-4">Usuario</dt>
                <dd class="col-sm-8">{{ $empleado->login }}</dd>

                <dt class="col-sm-4">Cargo</dt>
                <dd class="col-sm-8">{{ $empleado->cargo }}</dd>

                <dt class="col-sm-4">Sueldo</dt>
                <dd class="col-sm-8">Bs {{ number_format($empleado->sueldo, 2) }}</dd>

                <dt class="col-sm-4">Fecha de ingreso</dt>
                <dd class="col-sm-8">{{ $empleado->fechaIngreso }}</dd>

                <dt class="col-sm-4">Fecha de nacimiento</dt>
                <dd class="col-sm-8">{{ $empleado->fechaNacimiento }}</dd>

                <dt class="col-sm-4">Sexo</dt>
                <dd class="col-sm-8">{{ $empleado->sexo }}</dd>
            </dl>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.empleados.edit', $empleado->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
@stop
