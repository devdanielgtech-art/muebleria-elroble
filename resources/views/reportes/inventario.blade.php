@extends('layouts.app')

@section('title', 'Reporte de Inventario - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box"></i> Reporte de Inventario Valorizado</h4>
    <button onclick="window.print()" class="btn btn-primary-custom">
        <i class="bi bi-printer"></i> Imprimir
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5>Mueblería Andina El Roble</h5>
            <p class="text-muted">Inventario Actual</p>
            <p><strong>Fecha de Generación:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <div class="alert alert-info">
                    <strong>Total Productos:</strong> {{ $productos->count() }}
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-success">
                    <strong>Valor Total:</strong> Bs {{ number_format($valorTotal, 2) }}
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-danger">
                    <strong>Stock Bajo:</strong> {{ $productos->where('stock_actual', '<=', 'stock_minimo')->count() }}
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>SKU</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Mínimo</th>
                        <th>Precio Compra</th>
                        <th>Valor en Stock</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                    <tr class="{{ $producto->stock_actual <= $producto->stock_minimo ? 'table-danger' : '' }}">
                        <td>{{ $producto->sku }}</td>
                        <td>{{ $producto->nombre_producto }}</td>
                        <td>{{ $producto->categoria->nombre_categoria ?? 'N/A' }}</td>
                        <td class="text-center"><strong>{{ $producto->stock_actual }}</strong></td>
                        <td class="text-center">{{ $producto->stock_minimo }}</td>
                        <td class="text-end">Bs {{ number_format($producto->precio_compra, 2) }}</td>
                        <td class="text-end">Bs {{ number_format($producto->stock_actual * $producto->precio_compra, 2) }}</td>
                        <td>
                            <span class="badge {{ $producto->stock_actual <= $producto->stock_minimo ? 'bg-danger' : 'bg-success' }}">
                                {{ $producto->stock_actual <= $producto->stock_minimo ? 'Crítico' : 'Normal' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay productos en el inventario.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="6" class="text-end"><strong>Valor Total del Inventario:</strong></td>
                        <td colspan="2"><strong>Bs {{ number_format($valorTotal, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection