@extends('layouts.app')

@section('title', 'Ventas - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-cash-stack"></i> Historial de Ventas</h4>
    <a href="{{ route('ventas.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-circle"></i> Nueva Venta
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
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Tipo Pago</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                    <tr>
                        <td>#{{ $venta->id_venta }}</td>
                        <td>{{ date('d/m/Y H:i', strtotime($venta->fecha_venta)) }}</td>
                        <td>{{ $venta->cliente->nombre_completo ?? 'Mostrador' }}</td>
                        <td>{{ $venta->usuario->nombre_completo ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $venta->tipo_pago == 'Contado' ? 'bg-success' : 'bg-warning' }}">
                                {{ $venta->tipo_pago }}
                            </span>
                        </td>
                        <td><strong>Bs {{ number_format($venta->total, 2) }}</strong></td>
                        <td>
                            <span class="badge {{ $venta->estado_pago == 'Cancelado' ? 'bg-success' : 'bg-danger' }}">
                                {{ $venta->estado_pago }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('ventas.show', $venta->id_venta) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay ventas registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $ventas->links() }}
    </div>
</div>
@endsection