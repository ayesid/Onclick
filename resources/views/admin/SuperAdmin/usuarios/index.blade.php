@extends('admin.layouts.app')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Usuarios / Roles</h4>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Control de Acceso y Roles (ISO/IEC 27001)</div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Cambiar Rol</th>
                            <th>Cuenta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            @php($rolActual = $usuario->getRoleName())
                            @php($esMismoAdmin = $usuario->id === auth()->id())
                            <tr>
                                <td><strong>{{ $usuario->name }} {{ $usuario->apellido }}</strong></td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->telefono }}</td>
                                <td>{{ $usuario->municipio?->nombre ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $rolActual === 'Administrador' ? 'dark' : 'primary' }}">
                                        {{ $rolActual }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $usuario->activo ? 'success' : 'danger' }}">
                                        {{ $usuario->activo ? 'Activa' : 'Bloqueada' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.usuarios.rol', $usuario->id) }}" class="d-flex flex-wrap align-items-center" style="gap: 0.4rem;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-control form-control-sm" {{ $esMismoAdmin ? 'disabled' : '' }}>
                                            <option value="Usuario" {{ $rolActual === 'Usuario' ? 'selected' : '' }}>Usuario</option>
                                            <option value="Administrador" {{ $rolActual === 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm" {{ $esMismoAdmin ? 'disabled' : '' }}>
                                            Aplicar
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.usuarios.estado', $usuario->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-{{ $usuario->activo ? 'danger' : 'success' }}" {{ $esMismoAdmin ? 'disabled' : '' }}>
                                            {{ $usuario->activo ? 'Bloquear' : 'Activar' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
