@extends('layouts.app')

@section('title', 'Productos más Vendidos - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-trophy"></i> Productos más Vendidos</h4>
    <button onclick="window.print()" class="btn btn-primary-custom">
        <i class="bi bi-printer"></i> Imprimir
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5>Mueblería Andina El Roble</h5>
            <p class="text-muted">Productos más Vendidos</p>
            <p><strong>Período:</strong> {{ request('fecha_inicio') }} al {{ request('fecha_fin') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>SKU</th>
                        <th>Categoría</th>
                        <th>Unidades Vendidas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $index => $producto)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $producto->nombre_producto }}</td>
                        <td>{{ $producto->sku }}</td>
                        <td>{{ $producto->categoria->nombre_categoria ?? 'N/A' }}</td>
                        <td class="text-center"><strong>{{ $producto->total_vendido }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay productos vendidos en el período seleccionado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection