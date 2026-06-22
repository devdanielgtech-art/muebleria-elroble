@extends('layouts.app')

@section('title', 'Detalle Venta #' . $venta->id_venta)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-receipt"></i> Detalle de Venta #{{ $venta->id_venta }}</h4>
    <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0">Información de la Venta</h6>
            </div>
            <div class="card-body">
                <p><strong>Fecha:</strong> {{ date('d/m/Y H:i', strtotime($venta->fecha_venta)) }}</p>
                <p><strong>Cliente:</strong> {{ $venta->cliente->nombre_completo ?? 'Mostrador' }}</p>
                <p><strong>Vendedor:</strong> {{ $venta->usuario->nombre_completo ?? 'N/A' }}</p>
                <p><strong>Tipo Pago:</strong> {{ $venta->tipo_pago }}</p>
                <p><strong>Estado:</strong> {{ $venta->estado_pago }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0">Totales</h6>
            </div>
            <div class="card-body">
                <p><strong>Subtotal:</strong> Bs {{ number_format($venta->subtotal, 2) }}</p>
                <p><strong>Descuento:</strong> Bs {{ number_format($venta->descuento, 2) }}</p>
                <h5><strong>Total:</strong> Bs {{ number_format($venta->total, 2) }}</h5>
                @if($venta->monto_recibido)
                <p><strong>Monto Recibido:</strong> Bs {{ number_format($venta->monto_recibido, 2) }}</p>
                <p><strong>Cambio:</strong> Bs {{ number_format($venta->cambio, 2) }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-list"></i> Productos</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr><th>Producto</th><th>Cantidad</th><th>Precio Unit.</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach($venta->detalleVentas as $detalle)
                    <tr>
                        <td>{{ $detalle->producto->nombre_producto ?? 'N/A' }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>Bs {{ number_format($detalle->precio_unitario, 2) }}</td>
                        <td>Bs {{ number_format($detalle->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($venta->cuotas->count() > 0)
<div class="card mt-3">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-calendar-event"></i> Cuotas de Crédito</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr><th>Cuota</th><th>Monto</th><th>Vencimiento</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    @foreach($venta->cuotas as $cuota)
                    <tr>
                        <td>{{ $cuota->numero_cuota }}</td>
                        <td>Bs {{ number_format($cuota->monto_cuota, 2) }}</td>
                        <td>{{ date('d/m/Y', strtotime($cuota->fecha_vencimiento)) }}</td>
                        <td>
                            <span class="badge {{ $cuota->estado_cuota == 'Pagado' ? 'bg-success' : ($cuota->estado_cuota == 'Mora' ? 'bg-danger' : 'bg-warning') }}">
                                {{ $cuota->estado_cuota }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection