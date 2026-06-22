@extends('layouts.app')

@section('title', 'Reporte de Ventas - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-file-earmark-bar-graph"></i> Reporte de Ventas</h4>
    <button onclick="window.print()" class="btn btn-primary-custom">
        <i class="bi bi-printer"></i> Imprimir
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5>Mueblería Andina El Roble</h5>
            <p class="text-muted">Reporte de Ventas</p>
            <p><strong>Período:</strong> {{ request('fecha_inicio') }} al {{ request('fecha_fin') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Fecha</th>
                        <th>Comprobante</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Tipo Pago</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                    <tr>
                        <td>{{ date('d/m/Y H:i', strtotime($venta->fecha_venta)) }}</td>
                        <td>#{{ $venta->id_venta }}</td>
                        <td>{{ $venta->cliente->nombre_completo ?? 'Mostrador' }}</td>
                        <td>{{ $venta->usuario->nombre_completo ?? 'N/A' }}</td>
                        <td>{{ $venta->tipo_pago }}</td>
                        <td class="text-end"><strong>Bs {{ number_format($venta->total, 2) }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay ventas en el período seleccionado.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total General:</strong></td>
                        <td class="text-end"><strong>Bs {{ number_format($total, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection