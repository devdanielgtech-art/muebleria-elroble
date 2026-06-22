@extends('layouts.app')

@section('title', 'Productos - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box-seam"></i> Gestión de Productos</h4>
    <a href="{{ route('productos.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-circle"></i> Nuevo Producto
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio Venta</th>
                        <th>Stock</th>
                        <th>Mínimo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                    <tr>
                        <td><strong>{{ $producto->sku }}</strong></td>
                        <td>{{ $producto->nombre_producto }}</td>
                        <td>{{ $producto->categoria->nombre_categoria ?? 'N/A' }}</td>
                        <td>Bs {{ number_format($producto->precio_venta, 2) }}</td>
                        <td class="{{ $producto->stock_actual <= $producto->stock_minimo ? 'text-danger fw-bold' : '' }}">
                            {{ $producto->stock_actual }}
                        </td>
                        <td>{{ $producto->stock_minimo }}</td>
                        <td>
                            <span class="badge {{ $producto->estado ? 'bg-success' : 'bg-secondary' }}">
                                {{ $producto->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('productos.edit', $producto->id_producto) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('productos.destroy', $producto->id_producto) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay productos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $productos->links() }}
    </div>
</div>
@endsection