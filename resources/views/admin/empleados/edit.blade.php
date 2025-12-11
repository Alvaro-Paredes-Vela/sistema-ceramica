@extends('adminlte::page')

@section('title', 'Editar Empleado - Tu Hogar Cerámica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-warning fw-bold">
            <i class="fas fa-user-edit"></i> Editar Empleado
        </h1>
        <a href="{{ route('admin.empleados') }}" class="btn btn-outline-light">
            <i class="fas fa-arrow-left"></i> Volver a la lista
        </a>
    </div>
@stop

@section('content')
    <div class="card bg-dark border-warning shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h3 class="card-title fw-bold">Formulario de Edición</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.empleados.update', $empleado->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $empleado->nombre) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Apellido Paterno</label>
                        <input type="text" name="paterno" value="{{ old('paterno', $empleado->paterno) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Apellido Materno</label>
                        <input type="text" name="materno" value="{{ old('materno', $empleado->materno) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-gold">Login</label>
                        <input type="text" name="login" value="{{ old('login', $empleado->login) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-gold">Cargo</label>
                        <select name="cargo" class="form-control bg-secondary text-white border-warning" required>
                            <option value="Gerente" {{ old('cargo', $empleado->cargo) === 'Gerente' ? 'selected' : '' }}>
                                Gerente</option>
                            <option value="Encargado de Ventas"
                                {{ old('cargo', $empleado->cargo) === 'Encargado de Ventas' ? 'selected' : '' }}>Encargado
                                de Ventas</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Sueldo</label>
                        <input type="number" step="0.01" name="sueldo" value="{{ old('sueldo', $empleado->sueldo) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Fecha de Ingreso</label>
                        <input type="date" name="fechaIngreso" value="{{ old('fechaIngreso', $empleado->fechaIngreso) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-gold">Fecha de Nacimiento</label>
                        <input type="date" name="fechaNacimiento"
                            value="{{ old('fechaNacimiento', $empleado->fechaNacimiento) }}"
                            class="form-control bg-secondary text-white border-warning" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-gold">Sexo</label>
                        <select name="sexo" class="form-control bg-secondary text-white border-warning" required>
                            <option value="M" {{ old('sexo', $empleado->sexo) === 'M' ? 'selected' : '' }}>Masculino
                            </option>
                            <option value="F" {{ old('sexo', $empleado->sexo) === 'F' ? 'selected' : '' }}>Femenino
                            </option>
                            <option value="Otro" {{ old('sexo', $empleado->sexo) === 'Otro' ? 'selected' : '' }}>Otro
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-gold">Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" name="password" class="form-control bg-secondary text-white border-warning">
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg px-5 shadow-lg">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="{{ route('admin.empleados') }}" class="btn btn-secondary btn-lg px-5">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')
    <style>
        .text-gold {
            color: #D4AF37 !important;
        }

        .card {
            border-radius: 15px;
        }
    </style>
@stop
