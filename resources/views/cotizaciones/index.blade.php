@extends('layouts.app')

@section('title', 'Cotizaciones - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-file-earmark-text"></i> Cotizaciones</h4>
    <a href="{{ route('cotizaciones.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-circle"></i> Nueva Cotización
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
                        <th>Monto</th>
                        <th>Validez</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cotizaciones as $cotizacion)
                    <tr>
                        <td>#{{ $cotizacion->id_cotizacion }}</td>
                        <td>{{ date('d/m/Y', strtotime($cotizacion->fecha_emision)) }}</td>
                        <td>{{ $cotizacion->cliente->nombre_completo ?? 'N/A' }}</td>
                        <td>{{ $cotizacion->usuario->nombre_completo ?? 'N/A' }}</td>
                        <td>Bs {{ number_format($cotizacion->monto_estimado, 2) }}</td>
                        <td>{{ date('d/m/Y', strtotime($cotizacion->fecha_validez)) }}</td>
                        <td>
                            <span class="badge {{ $cotizacion->estado == 1 ? 'bg-success' : ($cotizacion->estado == 2 ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $cotizacion->estado == 1 ? 'Activa' : ($cotizacion->estado == 2 ? 'Vencida' : 'Convertida') }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('cotizaciones.show', $cotizacion->id_cotizacion) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($cotizacion->estado == 1)
                            <form action="{{ route('cotizaciones.convertir', $cotizacion->id_cotizacion) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('¿Convertir esta cotización en venta?')">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay cotizaciones registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $cotizaciones->links() }}
    </div>
</div>
@endsection