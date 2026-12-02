@extends('admin.layouts.app')

@section('content')
    <div class="container py-4">
        @component('components.card-form', [
            'titulo' => 'Crear Centro Deportivo',
            'show' => false,
        ])
            <form action="{{ route('centroDeportivo.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del centro deportivo</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" value="{{ old('direccion') }}" required>
                </div>
                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
                </div>
                <div class="mb-3">
                    <label for="canchas" class="form-label">Número de canchas</label>
                    <input type="number" id="canchas" name="numero_canchas" class="form-control" value="{{ old('numero_canchas', 1) }}" min="1" required>
                </div>
                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen de la sede</label>
                    <input type="file" name="imagen" accept="image/*" id="imagen" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="municipio_id" class="form-label">Ubicación (Ciudad / Departamento)</label>
                    <select id="municipio_id" name="municipio_id" class="form-control" required>
                        <option value="">Seleccione un municipio</option>
                        @foreach ($municipios as $municipio)
                            <option value="{{ $municipio->id }}" {{ old('municipio_id') == $municipio->id ? 'selected' : '' }}>
                                {{ $municipio->nombre }} ({{ $municipio->departamento?->nombre }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="parqueadero" class="form-label">¿Hay parqueadero disponible?</label>
                    <select id="parqueadero" name="parqueadero" class="form-control" required>
                        <option value="">Seleccione una opción</option>
                        <option value="si" {{ old('parqueadero') === 'si' ? 'selected' : '' }}>Sí</option>
                        <option value="no" {{ old('parqueadero') === 'no' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Guardar Datos</button>
                <a class="btn btn-secondary" href="{{ route('centroDeportivo.listar') }}">Ver Centros Deportivos</a>
            </form>
        @endcomponent
    </div>
@endsection
