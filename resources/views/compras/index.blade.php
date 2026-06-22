@extends('layouts.app')

@section('title', 'Compras - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box-arrow-in-down"></i> Historial de Compras</h4>
    <a href="{{ route('compras.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-circle"></i> Nueva Compra
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Proveedor</th>
                        <th>Factura</th>
                        <th>Tipo Pago</th>
                        <th>Total</th>
                        <th>Deuda</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                    <tr>
                        <td>#{{ $compra->id_compra }}</td>
                        <td>{{ date('d/m/Y', strtotime($compra->fecha_compra)) }}</td>
                        <td>{{ $compra->proveedor->razon_social ?? 'N/A' }}</td>
                        <td>{{ $compra->nro_factura ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $compra->tipo_pago == 'Contado' ? 'bg-success' : 'bg-warning' }}">
                                {{ $compra->tipo_pago }}
                            </span>
                        </td>
                        <td><strong>Bs {{ number_format($compra->total_compra, 2) }}</strong></td>
                        <td>
                            @if($compra->deuda_pendiente > 0)
                                <span class="text-danger">Bs {{ number_format($compra->deuda_pendiente, 2) }}</span>
                            @else
                                <span class="text-success">Cancelado</span>
                            @endif
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay compras registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $compras->links() }}
    </div>
</div>
@endsection