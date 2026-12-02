@extends('adminlte::page')

@section('title', 'Crear empleado')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Crear empleado</h1>
        <a href="{{ route('admin.empleados') }}" class="btn btn-secondary">Volver a la lista</a>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.empleados.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                        @error('nombre')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="paterno">Apellido paterno</label>
                        <input id="paterno" name="paterno" class="form-control" value="{{ old('paterno') }}" required>
                        @error('paterno')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="materno">Apellido materno</label>
                        <input id="materno" name="materno" class="form-control" value="{{ old('materno') }}" required>
                        @error('materno')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="login">Usuario de acceso</label>
                        <input id="login" name="login" class="form-control" value="{{ old('login') }}" required>
                        @error('login')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="cargo">Cargo</label>
                        <select id="cargo" name="cargo" class="form-control" required>
                            <option value="">Selecciona un cargo</option>
                            @foreach (['Gerente', 'Encargado de Ventas'] as $cargo)
                                <option value="{{ $cargo }}" @selected(old('cargo') === $cargo)>{{ $cargo }}</option>
                            @endforeach
                        </select>
                        @error('cargo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="password">Contraseña</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="password_confirmation">Confirmar contraseña</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="sueldo">Sueldo</label>
                        <input id="sueldo" type="number" step="0.01" min="0" name="sueldo"
                            class="form-control" value="{{ old('sueldo') }}" required>
                        @error('sueldo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="fechaIngreso">Fecha de ingreso</label>
                        <input id="fechaIngreso" type="date" name="fechaIngreso" class="form-control"
                            value="{{ old('fechaIngreso') }}" required>
                        @error('fechaIngreso')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="fechaNacimiento">Fecha de nacimiento</label>
                        <input id="fechaNacimiento" type="date" name="fechaNacimiento" class="form-control"
                            value="{{ old('fechaNacimiento') }}" required>
                        @error('fechaNacimiento')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="sexo">Sexo</label>
                    <select id="sexo" name="sexo" class="form-control" required>
                        <option value="">Selecciona una opción</option>
                        @foreach (['M' => 'Masculino', 'F' => 'Femenino', 'Otro' => 'Otro'] as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('sexo') === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    @error('sexo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Guardar empleado</button>
                <a href="{{ route('admin.empleados') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@stop
