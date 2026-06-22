@extends('layouts.app')

@section('title', 'Inventario - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box"></i> Control de Inventario</h4>
    <div>
        <span class="badge bg-danger me-2">Stock Bajo: {{ $stockBajo }}</span>
        <a href="{{ route('reportes.inventario') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-pdf"></i> Reporte
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                    <tr class="{{ $producto->stock_actual <= $producto->stock_minimo ? 'alert-stock-bajo' : '' }}">
                        <td><strong>{{ $producto->sku }}</strong></td>
                        <td>{{ $producto->nombre_producto }}</td>
                        <td>{{ $producto->categoria->nombre_categoria ?? 'N/A' }}</td>
                        <td class="fw-bold {{ $producto->stock_actual <= $producto->stock_minimo ? 'text-danger' : 'text-success' }}">
                            {{ $producto->stock_actual }}
                        </td>
                        <td>{{ $producto->stock_minimo }}</td>
                        <td>
                            <span class="badge {{ $producto->stock_actual <= $producto->stock_minimo ? 'bg-danger' : 'bg-success' }}">
                                {{ $producto->stock_actual <= $producto->stock_minimo ? 'Crítico' : 'Normal' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ajusteModal" 
                                    data-id="{{ $producto->id_producto }}"
                                    data-nombre="{{ $producto->nombre_producto }}"
                                    data-stock="{{ $producto->stock_actual }}">
                                <i class="bi bi-pencil"></i> Ajustar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay productos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $productos->links() }}
    </div>
</div>

<!-- Modal Ajuste -->
<div class="modal fade" id="ajusteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajuste de Inventario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="ajusteForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p><strong>Producto:</strong> <span id="productoNombre"></span></p>
                    <p><strong>Stock Actual:</strong> <span id="stockActual"></span></p>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Ajuste</label>
                        <select name="tipo_ajuste" class="form-control" required>
                            <option value="Ingreso por ajuste">Ingreso por ajuste</option>
                            <option value="Egreso por merma">Egreso por merma</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad_afectada" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Justificación</label>
                        <input type="text" name="justificacion" class="form-control" placeholder="Motivo del ajuste" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom">Guardar Ajuste</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('ajusteModal').addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    const id = button.dataset.id;
    const nombre = button.dataset.nombre;
    const stock = button.dataset.stock;
    
    document.getElementById('productoNombre').textContent = nombre;
    document.getElementById('stockActual').textContent = stock;
    document.getElementById('ajusteForm').action = '/inventario/' + id + '/ajuste';
});
</script>
@endpush
@endsection