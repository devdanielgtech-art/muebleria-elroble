@extends('layouts.app')

@section('title', 'Editar Usuario - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil"></i> Editar Usuario</h4>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('usuarios.update', $usuario->id_usuario) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre Completo *</label>
                    <input type="text" name="nombre_completo" class="form-control" value="{{ old('nombre_completo', $usuario->nombre_completo) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Login *</label>
                    <input type="text" name="login" class="form-control" value="{{ old('login', $usuario->login) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nueva Contraseña (dejar vacío para no cambiar)</label>
                    <input type="password" name="password" class="form-control" minlength="6">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $usuario->telefono) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Rol *</label>
                    <select name="id_rol" class="form-control" required>
                        @foreach($roles as $rol)
                        <option value="{{ $rol->id_rol }}" {{ $usuario->id_rol == $rol->id_rol ? 'selected' : '' }}>
                            {{ $rol->nombre_rol }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-save"></i> Actualizar Usuario
            </button>
        </form>
    </div>
</div>
@endsection