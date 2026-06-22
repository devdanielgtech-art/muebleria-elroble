@extends('layouts.app')

@section('title', 'Nueva Compra - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box-arrow-in-down"></i> Nueva Compra</h4>
    <a href="{{ route('compras.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('compras.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Proveedor *</label>
                    <select name="id_proveedor" class="form-control" required>
                        <option value="">Seleccionar...</option>
                        @foreach($proveedores as $proveedor)
                        <option value="{{ $proveedor->id_proveedor }}">{{ $proveedor->razon_social }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Número de Factura</label>
                    <input type="text" name="nro_factura" class="form-control" placeholder="FAC-001">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo de Pago *</label>
                    <select name="tipo_pago" class="form-control" required>
                        <option value="Contado">Contado</option>
                        <option value="Crédito">Crédito</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Productos</label>
                    <div id="productosContainer">
                        <div class="row producto-row mb-2">
                            <div class="col-md-5">
                                <select name="productos[0][id_producto]" class="form-control" required>
                                    <option value="">Seleccionar...</option>
                                    @foreach($productos as $producto)
                                    <option value="{{ $producto->id_producto }}">{{ $producto->nombre_producto }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="productos[0][cantidad]" class="form-control" placeholder="Cantidad" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="productos[0][precio_costo]" class="form-control" placeholder="Precio Costo" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger" onclick="eliminarProducto(this)">X</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="agregarProducto()">
                        <i class="bi bi-plus-circle"></i> Agregar Producto
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-save"></i> Registrar Compra
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
let productoIndex = 1;

function agregarProducto() {
    const container = document.getElementById('productosContainer');
    const row = document.createElement('div');
    row.className = 'row producto-row mb-2';
    row.innerHTML = `
        <div class="col-md-5">
            <select name="productos[${productoIndex}][id_producto]" class="form-control" required>
                <option value="">Seleccionar...</option>
                @foreach($productos as $producto)
                <option value="{{ $producto->id_producto }}">{{ $producto->nombre_producto }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="productos[${productoIndex}][cantidad]" class="form-control" placeholder="Cantidad" min="1" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="productos[${productoIndex}][precio_costo]" class="form-control" placeholder="Precio Costo" step="0.01" min="0" required>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger" onclick="eliminarProducto(this)">X</button>
        </div>
    `;
    container.appendChild(row);
    productoIndex++;
}

function eliminarProducto(btn) {
    const row = btn.closest('.producto-row');
    if (document.querySelectorAll('.producto-row').length > 1) {
        row.remove();
    } else {
        alert('Debe haber al menos un producto.');
    }
}
</script>
@endpush
@endsection