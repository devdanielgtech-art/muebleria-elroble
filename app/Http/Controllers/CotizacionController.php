<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\DetalleCotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CotizacionController extends Controller
{
    public function index()
    {
        $cotizaciones = Cotizacion::with(['cliente', 'usuario'])
            ->orderBy('fecha_emision', 'desc')
            ->paginate(15);
        return view('cotizaciones.index', compact('cotizaciones'));
    }

    public function create()
    {
        $clientes = Cliente::where('estado', 1)->get();
        $productos = Producto::where('estado', 1)->get();
        return view('cotizaciones.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'nullable|exists:clientes,id_cliente',
            'fecha_validez' => 'required|date|after:today',
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id_producto']);
                $total += $producto->precio_venta * $item['cantidad'];
            }

            $cotizacion = Cotizacion::create([
                'fecha_emision' => now(),
                'fecha_validez' => $request->fecha_validez,
                'id_cliente' => $request->id_cliente,
                'id_usuario' => auth()->id(),
                'monto_estimado' => $total,
                'observaciones' => $request->observaciones,
                'estado' => 1,
            ]);

            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id_producto']);
                DetalleCotizacion::create([
                    'id_cotizacion' => $cotizacion->id_cotizacion,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio_cotizado' => $producto->precio_venta,
                    'subtotal' => $producto->precio_venta * $item['cantidad'],
                ]);
            }

            DB::commit();

            return redirect()->route('cotizaciones.index')
                ->with('success', 'Cotización generada exitosamente. ID: ' . $cotizacion->id_cotizacion);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $cotizacion = Cotizacion::with(['cliente', 'usuario', 'detalleCotizaciones.producto'])
            ->findOrFail($id);
        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function convertirVenta($id)
    {
        $cotizacion = Cotizacion::findOrFail($id);
        $cotizacion->estado = 0;
        $cotizacion->fecha_conversion = now();
        $cotizacion->save();

        return redirect()->route('ventas.create')
            ->with('success', 'Cotización convertida a venta. Puede completar el registro.');
    }
}