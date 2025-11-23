@extends('adminlte::page')

@section('title', 'Crear Producto')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Crear Nuevo Producto</h1>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-9">
            <div class="card card-primary shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-box-open"></i> Formulario de Registro de Producto
                    </h3>
                </div>

                <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">

                        <!-- Nombre del producto -->
                        <div class="form-group">
                            <label for="nombre">Nombre del Producto <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre"
                                class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}"
                                placeholder="Ej: Porcelanato Milano Gris 60x60" required>
                            @error('nombre')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Precio y Piezas por caja -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="precio_caja">Precio por Caja (S/.) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="precio_caja" id="precio_caja"
                                        class="form-control @error('precio_caja') is-invalid @enderror"
                                        value="{{ old('precio_caja') }}" placeholder="89.90" required>
                                    @error('precio_caja')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="piezas_por_caja">Piezas por Caja <span class="text-danger">*</span></label>
                                    <input type="number" name="piezas_por_caja" id="piezas_por_caja"
                                        class="form-control @error('piezas_por_caja') is-invalid @enderror"
                                        value="{{ old('piezas_por_caja', 4) }}" min="1" required>
                                    @error('piezas_por_caja')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Categoría, Tipo y Medida -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Categoría <span class="text-danger">*</span></label>
                                    <select name="id_categoria"
                                        class="form-control @error('id_categoria') is-invalid @enderror" required>
                                        <option value="">Seleccionar categoría</option>
                                        @foreach ($categorias as $cat)
                                            <option value="{{ $cat->id_categoria }}"
                                                {{ old('id_categoria') == $cat->id_categoria ? 'selected' : '' }}>
                                                {{ $cat->nombre_cat }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_categoria')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Cerámica <span class="text-danger">*</span></label>
                                    <select name="id_tipo_ceramica"
                                        class="form-control @error('id_tipo_ceramica') is-invalid @enderror" required>
                                        <option value="">Seleccionar tipo</option>
                                        @foreach ($tipos as $tipo)
                                            <option value="{{ $tipo->id_tipo_ceramica }}"
                                                {{ old('id_tipo_ceramica') == $tipo->id_tipo_ceramica ? 'selected' : '' }}>
                                                {{ $tipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_tipo_ceramica')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Medida <span class="text-danger">*</span></label>
                                    <select name="id_medida" class="form-control @error('id_medida') is-invalid @enderror"
                                        required>
                                        <option value="">Seleccionar medida</option>
                                        @foreach ($medidas as $med)
                                            <option value="{{ $med->id_medida }}"
                                                {{ old('id_medida') == $med->id_medida ? 'selected' : '' }}>
                                                {{ $med->ancho_cm }} × {{ $med->largo_cm }} cm
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_medida')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Imagen -->
                        <div class="form-group">
                            <label>Imagen del Producto <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" name="imagen"
                                    class="custom-file-input @error('imagen') is-invalid @enderror" id="imagen"
                                    accept="image/*" required>
                                <label class="custom-file-label" for="imagen">Seleccionar imagen...</label>
                            </div>
                            @error('imagen')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="text-muted">Formatos: jpg, jpeg, png | Máx: 5MB</small>
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Guardar Producto
                        </button>
                        <a href="{{ route('admin.productos.index') }}" class="btn btn-danger btn-lg">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .card {
            border-radius: 12px;
        }

        .card-header {
            background: linear-gradient(90deg, #007bff, #0056b3);
            color: white;
        }
    </style>
@stop

@section('js')
    <script>
        // Mostrar nombre del archivo seleccionado
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Seleccionar imagen...';
            e.target.nextElementSibling.innerText = fileName;
        });

        // SweetAlert si se guarda con éxito (opcional, puedes activarlo en el store)
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    </script>
@stop
