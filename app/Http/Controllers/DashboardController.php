<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ventasHoy = Venta::whereDate('fecha_venta', today())->sum('total');
        $ventasMes = Venta::whereMonth('fecha_venta', now()->month)->sum('total');
        $totalProductos = Producto::where('estado', 1)->count();
        $totalClientes = Cliente::where('estado', 1)->count();
        $stockBajo = Producto::where('estado', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->limit(10)
            ->get();
        $ultimasVentas = Venta::with(['cliente', 'usuario'])
            ->orderBy('fecha_venta', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'ventasHoy',
            'ventasMes',
            'totalProductos',
            'totalClientes',
            'stockBajo',
            'ultimasVentas'
        ));
    }
}