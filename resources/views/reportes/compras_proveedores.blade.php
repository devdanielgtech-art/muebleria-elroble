@extends('layouts.app')

@section('title', 'Compras a Proveedores - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-truck"></i> Reporte de Compras a Proveedores</h4>
    <button onclick="window.print()" class="btn btn-primary-custom">
        <i class="bi bi-printer"></i> Imprimir
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5>Mueblería Andina El Roble</h5>
            <p class="text-muted">Reporte de Compras</p>
            <p><strong>Período:</strong> {{ request('fecha_inicio') }} al {{ request('fecha_fin') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Fecha</th>
                        <th>Factura</th>
                        <th>Proveedor</th>
                        <th>Tipo Pago</th>
                        <th>Total</th>
                        <th>Deuda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                    <tr>
                        <td>{{ $compra->fecha_compra->format('d/m/Y') }}</td>
                        <td>{{ $compra->nro_factura ?? 'N/A' }}</td>
                        <td>{{ $compra->proveedor->razon_social ?? 'N/A' }}</td>
                        <td>{{ $compra->tipo_pago }}</td>
                        <td class="text-end"><strong>Bs {{ number_format($compra->total_compra, 2) }}</strong></td>
                        <td class="text-end">
                            @if($compra->deuda_pendiente > 0)
                                <span class="text-danger">Bs {{ number_format($compra->deuda_pendiente, 2) }}</span>
                            @else
                                <span class="text-success">Cancelado</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay compras en el período seleccionado.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="4" class="text-end"><strong>Total Compras:</strong></td>
                        <td class="text-end"><strong>Bs {{ number_format($compras->sum('total_compra'), 2) }}</strong></td>
                        <td class="text-end"><strong>Bs {{ number_format($compras->sum('deuda_pendiente'), 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection