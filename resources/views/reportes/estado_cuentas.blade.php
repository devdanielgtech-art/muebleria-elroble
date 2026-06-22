@extends('layouts.app')

@section('title', 'Estado de Cuentas - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-person-lines-fill"></i> Estado de Cuentas por Cobrar</h4>
    <button onclick="window.print()" class="btn btn-primary-custom">
        <i class="bi bi-printer"></i> Imprimir
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5>Mueblería Andina El Roble</h5>
            <p class="text-muted">Clientes con Deuda Pendiente</p>
            <p><strong>Fecha de Generación:</strong> {{ date('d/m/Y H:i') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Cliente</th>
                        <th>CI / NIT</th>
                        <th>Teléfono</th>
                        <th>N° Venta</th>
                        <th>Fecha Venta</th>
                        <th>Total</th>
                        <th>Saldo Pendiente</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        @foreach($cliente->ventas as $venta)
                        <tr>
                            <td>{{ $cliente->nombre_completo }}</td>
                            <td>{{ $cliente->ci_nit }}</td>
                            <td>{{ $cliente->telefono }}</td>
                            <td>#{{ $venta->id_venta }}</td>
                            <td>{{ date('d/m/Y', strtotime($venta->fecha_venta)) }}</td>
                            <td>Bs {{ number_format($venta->total, 2) }}</td>
                            <td class="text-danger">
                                <strong>Bs {{ number_format($venta->total - $venta->cuotas->where('estado_cuota', 'Pagado')->sum('monto_cuota'), 2) }}</strong>
                            </td>
                        </tr>
                        @endforeach
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay clientes con deuda pendiente.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection