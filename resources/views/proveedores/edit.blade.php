@extends('layouts.app')

@section('title', 'Editar Proveedor - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil"></i> Editar Proveedor</h4>
    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('proveedores.update', $proveedor->id_proveedor) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Razón Social *</label>
                    <input type="text" name="razon_social" class="form-control" value="{{ old('razon_social', $proveedor->razon_social) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIT *</label>
                    <input type="text" name="nit" class="form-control" value="{{ old('nit', $proveedor->nit) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $proveedor->telefono) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $proveedor->email) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contacto de Ventas</label>
                    <input type="text" name="contacto_ventas" class="form-control" value="{{ old('contacto_ventas', $proveedor->contacto_ventas) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $proveedor->direccion) }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-save"></i> Actualizar Proveedor
            </button>
        </form>
    </div>
</div>
@endsection