@extends('admin.layouts.app')

@section('content')
    <div class="container py-4">
        @component('components.card-form', [
            'titulo' => 'Editar Centro Deportivo',
            'show' => false,
        ])
            <form action="{{ route('centroDeportivo.update', $centroDeportivo->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del centro deportivo</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $centroDeportivo->nombre) }}" required>
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" value="{{ old('direccion', $centroDeportivo->direccion) }}" required>
                </div>
                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" value="{{ old('telefono', $centroDeportivo->telefono) }}" required>
                </div>
                <div class="mb-3">
                    <label for="canchas" class="form-label">Número de canchas</label>
                    <input type="number" id="canchas" name="numero_canchas" class="form-control" value="{{ old('numero_canchas', $centroDeportivo->numero_canchas) }}" min="1" required>
                </div>
                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen de la sede</label>
                    <input type="file" name="imagen" accept="image/*" id="imagen" class="form-control">
                    @if ($centroDeportivo->imagen)
                        <p class="mt-2">
                            Imagen actual:
                            <img src="{{ asset('img/' . $centroDeportivo->imagen) }}" width="120" alt="{{ $centroDeportivo->nombre }}" class="rounded border">
                        </p>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control">{{ old('descripcion', $centroDeportivo->descripcion) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="municipio_id" class="form-label">Ubicación (Ciudad / Departamento)</label>
                    <select id="municipio_id" name="municipio_id" class="form-control" required>
                        <option value="">Seleccione un municipio</option>
                        @foreach ($municipios as $municipio)
                            <option value="{{ $municipio->id }}" {{ old('municipio_id', $centroDeportivo->municipio_id) == $municipio->id ? 'selected' : '' }}>
                                {{ $municipio->nombre }} ({{ $municipio->departamento?->nombre }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="parqueadero" class="form-label">¿Hay parqueadero disponible?</label>
                    <select id="parqueadero" name="parqueadero" class="form-control" required>
                        <option value="si" {{ old('parqueadero', $centroDeportivo->parqueadero) === 'si' ? 'selected' : '' }}>Sí</option>
                        <option value="no" {{ old('parqueadero', $centroDeportivo->parqueadero) === 'no' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <div class="mb-3 form-check">
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ old('activo', $centroDeportivo->activo) ? 'checked' : '' }}>
                    <label class="form-check-label" for="activo">Sede activa</label>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Datos</button>
                <a class="btn btn-secondary" href="{{ route('centroDeportivo.listar') }}">Volver a Sedes</a>
            </form>
        @endcomponent
    </div>
@endsection
