@extends('layouts.app')

@section('title', 'Editar Producto - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil"></i> Editar Producto: {{ $producto->nombre_producto }}</h4>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('productos.update', $producto->id_producto) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del Producto *</label>
                    <input type="text" name="nombre_producto" class="form-control" value="{{ old('nombre_producto', $producto->nombre_producto) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Categoría *</label>
                    <select name="id_categoria" class="form-control" required>
                        @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria }}" {{ $producto->id_categoria == $categoria->id_categoria ? 'selected' : '' }}>
                            {{ $categoria->nombre_categoria }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Marca</label>
                    <select name="id_marca" class="form-control">
                        <option value="">Sin marca</option>
                        @foreach($marcas as $marca)
                        <option value="{{ $marca->id_marca }}" {{ $producto->id_marca == $marca->id_marca ? 'selected' : '' }}>
                            {{ $marca->nombre_marca }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Material</label>
                    <input type="text" name="material" class="form-control" value="{{ old('material', $producto->material) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio de Compra *</label>
                    <input type="number" name="precio_compra" class="form-control" step="0.01" value="{{ old('precio_compra', $producto->precio_compra) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio de Venta *</label>
                    <input type="number" name="precio_venta" class="form-control" step="0.01" value="{{ old('precio_venta', $producto->precio_venta) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stock Actual *</label>
                    <input type="number" name="stock_actual" class="form-control" value="{{ old('stock_actual', $producto->stock_actual) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stock Mínimo *</label>
                    <input type="number" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', $producto->stock_minimo) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Color</label>
                    <input type="text" name="color" class="form-control" value="{{ old('color', $producto->color) }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-save"></i> Actualizar Producto
            </button>
        </form>
    </div>
</div>
@endsection