@extends('layouts.app')

@section('title', 'Nueva Cotización - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-file-earmark-text"></i> Nueva Cotización</h4>
    <a href="{{ route('cotizaciones.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('cotizaciones.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cliente</label>
                    <select name="id_cliente" class="form-control">
                        <option value="">Sin cliente</option>
                        @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre_completo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de Validez *</label>
                    <input type="date" name="fecha_validez" class="form-control" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Productos</label>
                    <div id="productosContainer">
                        <div class="row producto-row mb-2">
                            <div class="col-md-6">
                                <select name="productos[0][id_producto]" class="form-control" required>
                                    <option value="">Seleccionar...</option>
                                    @foreach($productos as $producto)
                                    <option value="{{ $producto->id_producto }}">{{ $producto->nombre_producto }} (Bs {{ number_format($producto->precio_venta, 2) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="productos[0][cantidad]" class="form-control" placeholder="Cantidad" min="1" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control" value="Precio automático" disabled>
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
                <i class="bi bi-save"></i> Generar Cotización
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
        <div class="col-md-6">
            <select name="productos[${productoIndex}][id_producto]" class="form-control" required>
                <option value="">Seleccionar...</option>
                @foreach($productos as $producto)
                <option value="{{ $producto->id_producto }}">{{ $producto->nombre_producto }} (Bs {{ number_format($producto->precio_venta, 2) }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="productos[${productoIndex}][cantidad]" class="form-control" placeholder="Cantidad" min="1" required>
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control" value="Precio automático" disabled>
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