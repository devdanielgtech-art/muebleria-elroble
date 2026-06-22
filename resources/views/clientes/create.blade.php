@extends('layouts.app')

@section('title', 'Nuevo Cliente - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-person-plus"></i> Nuevo Cliente</h4>
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre Completo *</label>
                    <input type="text" name="nombre_completo" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">CI / NIT *</label>
                    <input type="text" name="ci_nit" class="form-control" placeholder="Ej: 1234567" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" placeholder="Ej: 71234567">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" placeholder="cliente@mail.com">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" placeholder="Ej: Av. Juan Pablo II, Calle 5">
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-save"></i> Guardar Cliente
            </button>
        </form>
    </div>
</div>
@endsection