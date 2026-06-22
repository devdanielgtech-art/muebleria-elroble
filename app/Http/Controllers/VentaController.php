<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\CuotaCredito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente', 'usuario'])
            ->orderBy('fecha_venta', 'desc')
            ->paginate(15);
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $clientes = Cliente::where('estado', 1)->get();
        $productos = Producto::where('estado', 1)
            ->where('stock_actual', '>', 0)
            ->get();
        return view('ventas.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'nullable|exists:clientes,id_cliente',
            'tipo_pago' => 'required|in:Contado,Crédito',
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id_producto']);
                if ($producto->stock_actual < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para: " . $producto->nombre_producto);
                }
                $subtotal += $producto->precio_venta * $item['cantidad'];
            }

            $descuento = $request->descuento ?? 0;
            $total = $subtotal - $descuento;

            $venta = Venta::create([
                'fecha_venta' => now(),
                'id_cliente' => $request->id_cliente,
                'id_usuario' => auth()->id(),
                'tipo_pago' => $request->tipo_pago,
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'monto_recibido' => $request->monto_recibido,
                'cambio' => $request->monto_recibido ? $request->monto_recibido - $total : null,
                'estado_pago' => $request->tipo_pago === 'Contado' ? 'Cancelado' : 'Pendiente',
            ]);

            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id_producto']);
                
                DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precio_venta,
                    'subtotal' => $producto->precio_venta * $item['cantidad'],
                ]);

                $producto->stock_actual -= $item['cantidad'];
                $producto->save();
            }

            if ($request->tipo_pago === 'Crédito' && $request->cuotas) {
                foreach ($request->cuotas as $cuota) {
                    CuotaCredito::create([
                        'id_venta' => $venta->id_venta,
                        'numero_cuota' => $cuota['numero'],
                        'monto_cuota' => $cuota['monto'],
                        'fecha_vencimiento' => $cuota['fecha_vencimiento'],
                        'estado_cuota' => 'Pendiente',
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('ventas.show', $venta->id_venta)
                ->with('success', 'Venta registrada exitosamente. ID: ' . $venta->id_venta);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $venta = Venta::with(['cliente', 'usuario', 'detalleVentas.producto', 'cuotas'])
            ->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }
}