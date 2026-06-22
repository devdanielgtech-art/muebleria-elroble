<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\DetalleCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index()
    {
        $compras = Compra::with(['proveedor', 'usuario'])
            ->orderBy('fecha_compra', 'desc')
            ->paginate(15);
        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $proveedores = Proveedor::where('estado', 1)->get();
        $productos = Producto::where('estado', 1)->get();
        return view('compras.create', compact('proveedores', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_proveedor' => 'required|exists:proveedores,id_proveedor',
            'tipo_pago' => 'required|in:Contado,Crédito',
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio_costo' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($request->productos as $item) {
                $total += $item['precio_costo'] * $item['cantidad'];
            }

            $compra = Compra::create([
                'fecha_compra' => now(),
                'id_proveedor' => $request->id_proveedor,
                'id_usuario' => auth()->id(),
                'nro_factura' => $request->nro_factura,
                'tipo_pago' => $request->tipo_pago,
                'total_compra' => $total,
                'deuda_pendiente' => $request->tipo_pago === 'Crédito' ? $total : 0,
            ]);

            foreach ($request->productos as $item) {
                DetalleCompra::create([
                    'id_compra' => $compra->id_compra,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio_costo' => $item['precio_costo'],
                    'subtotal' => $item['precio_costo'] * $item['cantidad'],
                ]);

                $producto = Producto::find($item['id_producto']);
                $producto->stock_actual += $item['cantidad'];
                $producto->save();
            }

            DB::commit();

            return redirect()->route('compras.index')
                ->with('success', 'Compra registrada exitosamente.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}