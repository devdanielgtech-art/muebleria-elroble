@extends('layouts.app')

@section('title', 'Usuarios - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-people-fill"></i> Gestión de Usuarios</h4>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-person-plus"></i> Nuevo Usuario
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Login</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id_usuario }}</td>
                        <td>{{ $usuario->nombre_completo }}</td>
                        <td><strong>{{ $usuario->login }}</strong></td>
                        <td>{{ $usuario->email }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $usuario->rol->nombre_rol ?? 'N/A' }}</span>
                        </td>
                        <td>{{ $usuario->telefono }}</td>
                        <td>
                            <span class="badge {{ $usuario->estado ? 'bg-success' : 'bg-danger' }}">
                                {{ $usuario->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('usuarios.edit', $usuario->id_usuario) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('usuarios.destroy', $usuario->id_usuario) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('¿Estás seguro de {{ $usuario->estado ? 'desactivar' : 'activar' }} este usuario?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm {{ $usuario->estado ? 'btn-danger' : 'btn-success' }}">
                                    <i class="bi {{ $usuario->estado ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                    {{ $usuario->estado ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay usuarios registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $usuarios->links() }}
    </div>
</div>
@endsection