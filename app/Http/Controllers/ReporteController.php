<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\Compra;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    public function ventas(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $ventas = Venta::with(['cliente', 'usuario'])
            ->whereBetween('fecha_venta', [$request->fecha_inicio, $request->fecha_fin . ' 23:59:59'])
            ->get();

        $total = $ventas->sum('total');
        
        return view('reportes.ventas', compact('ventas', 'total'));
    }

    public function productosMasVendidos(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $productos = Producto::withCount(['detalleVentas as total_vendido' => function($query) use ($request) {
            $query->whereHas('venta', function($q) use ($request) {
                $q->whereBetween('fecha_venta', [$request->fecha_inicio, $request->fecha_fin . ' 23:59:59']);
            });
        }])
        ->having('total_vendido', '>', 0)
        ->orderBy('total_vendido', 'desc')
        ->limit(10)
        ->get();

        return view('reportes.productos_mas_vendidos', compact('productos'));
    }

    public function inventario()
    {
        $productos = Producto::where('estado', 1)
            ->with(['categoria', 'marca'])
            ->orderBy('nombre_producto')
            ->get();
            
        $valorTotal = $productos->sum(function($p) {
            return $p->stock_actual * $p->precio_compra;
        });

        return view('reportes.inventario', compact('productos', 'valorTotal'));
    }

    public function estadoCuentas()
    {
        $clientes = Cliente::whereHas('ventas', function($query) {
            $query->where('estado_pago', 'Pendiente');
        })->with(['ventas' => function($query) {
            $query->where('estado_pago', 'Pendiente');
        }])->get();

        return view('reportes.estado_cuentas', compact('clientes'));
    }

    public function comprasProveedores(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $compras = Compra::with(['proveedor', 'usuario'])
            ->whereBetween('fecha_compra', [$request->fecha_inicio, $request->fecha_fin . ' 23:59:59'])
            ->get();

        return view('reportes.compras_proveedores', compact('compras'));
    }
}