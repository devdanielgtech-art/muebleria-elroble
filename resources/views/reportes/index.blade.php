@extends('layouts.app')

@section('title', 'Reportes - Mueblería El Roble')

@section('content')
<h4 class="mb-3"><i class="bi bi-file-earmark-bar-graph"></i> Reportes y Estadísticas</h4>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-cash"></i> Reporte de Ventas</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('reportes.ventas') }}" method="POST" target="_blank">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" name="fecha_fin" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom mt-2">
                        <i class="bi bi-search"></i> Generar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-trophy"></i> Productos más Vendidos</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('reportes.productos-mas-vendidos') }}" method="POST" target="_blank">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" name="fecha_fin" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom mt-2">
                        <i class="bi bi-search"></i> Generar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-box"></i> Inventario</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('reportes.inventario') }}" class="btn btn-primary-custom w-100" target="_blank">
                    <i class="bi bi-file-earmark-pdf"></i> Ver Inventario Valorizado
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-person-lines-fill"></i> Estado de Cuentas</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('reportes.estado-cuentas') }}" class="btn btn-primary-custom w-100" target="_blank">
                    <i class="bi bi-file-earmark-pdf"></i> Clientes Deudores
                </a>
            </div>
        </div>
    </div>


    
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-truck"></i> Compras a Proveedores</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('reportes.compras-proveedores') }}" method="POST" target="_blank">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" name="fecha_fin" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom mt-2 w-100">
                        <i class="bi bi-search"></i> Generar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection