@extends('layouts.app')

@section('title', 'Dashboard - Mueblería El Roble')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h5 class="text-muted">Ventas Hoy</h5>
            <h3 class="text-success">Bs {{ number_format($ventasHoy, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h5 class="text-muted">Ventas del Mes</h5>
            <h3 class="text-primary">Bs {{ number_format($ventasMes, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h5 class="text-muted">Productos en Stock</h5>
            <h3 class="text-info">{{ $totalProductos }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h5 class="text-muted">Clientes Registrados</h5>
            <h3 class="text-warning">{{ $totalClientes }}</h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Alertas de Stock Bajo</h5>
            </div>
            <div class="card-body">
                @if($stockBajo->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Producto</th><th>Stock</th><th>Mínimo</th></tr>
                            </thead>
                            <tbody>
                                @foreach($stockBajo as $producto)
                                <tr class="alert-stock-bajo">
                                    <td>{{ $producto->nombre_producto }}</td>
                                    <td><strong class="text-danger">{{ $producto->stock_actual }}</strong></td>
                                    <td>{{ $producto->stock_minimo }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-success"><i class="bi bi-check-circle"></i> Todos los productos tienen stock suficiente.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Últimas Ventas</h5>
            </div>
            <div class="card-body">
                @if($ultimasVentas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Fecha</th><th>Cliente</th><th>Total</th></tr>
                            </thead>
                            <tbody>
                                @foreach($ultimasVentas as $venta)
                                <tr>
                                    <td>{{ date('d/m/Y H:i', strtotime($venta->fecha_venta)) }}</td>
                                    <td>{{ $venta->cliente->nombre_completo ?? 'Mostrador' }}</td>
                                    <td><strong>Bs {{ number_format($venta->total, 2) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No hay ventas registradas.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection