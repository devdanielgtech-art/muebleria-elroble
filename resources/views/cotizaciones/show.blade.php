@extends('layouts.app')

@section('title', 'Detalle Cotización #' . $cotizacion->id_cotizacion)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-file-earmark-text"></i> Cotización #{{ $cotizacion->id_cotizacion }}</h4>
    <div>
        <a href="{{ route('cotizaciones.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        @if($cotizacion->estado == 1)
        <form action="{{ route('cotizaciones.convertir', $cotizacion->id_cotizacion) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('¿Convertir esta cotización en venta?')">
                <i class="bi bi-cart-plus"></i> Convertir en Venta
            </button>
        </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0">Información de la Cotización</h6>
            </div>
            <div class="card-body">
                <p><strong>Fecha de Emisión:</strong> {{ date('d/m/Y H:i', strtotime($cotizacion->fecha_emision)) }}</p>
                <p><strong>Fecha de Validez:</strong> {{ date('d/m/Y', strtotime($cotizacion->fecha_validez)) }}</p>
                <p><strong>Cliente:</strong> {{ $cotizacion->cliente->nombre_completo ?? 'Sin cliente' }}</p>
                <p><strong>Vendedor:</strong> {{ $cotizacion->usuario->nombre_completo ?? 'N/A' }}</p>
                <p><strong>Monto Estimado:</strong> <strong>Bs {{ number_format($cotizacion->monto_estimado, 2) }}</strong></p>
                <p><strong>Estado:</strong>
                    <span class="badge {{ $cotizacion->estado == 1 ? 'bg-success' : ($cotizacion->estado == 2 ? 'bg-danger' : 'bg-secondary') }}">
                        {{ $cotizacion->estado == 1 ? 'Activa' : ($cotizacion->estado == 2 ? 'Vencida' : 'Convertida') }}
                    </span>
                </p>
                @if($cotizacion->observaciones)
                <p><strong>Observaciones:</strong> {{ $cotizacion->observaciones }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-list"></i> Productos Cotizados</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                            @foreach($cotizacion->detalleCotizaciones as $detalle)
                            <tr>
                                <td>{{ $detalle->producto->nombre_producto ?? 'N/A' }}</td>
                                <td>{{ $detalle->cantidad }}</td>
                                <td>Bs {{ number_format($detalle->precio_cotizado, 2) }}</td>
                                <td>Bs {{ number_format($detalle->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>Bs {{ number_format($cotizacion->monto_estimado, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection