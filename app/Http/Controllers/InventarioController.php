<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\AjusteInventario;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'marca'])
            ->where('estado', 1)
            ->orderBy('nombre_producto')
            ->paginate(20);
        
        $stockBajo = Producto::where('estado', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->count();
            
        return view('inventario.index', compact('productos', 'stockBajo'));
    }

    public function ajuste(Request $request, $id)
    {
        $request->validate([
            'tipo_ajuste' => 'required|in:Ingreso por ajuste,Egreso por merma',
            'cantidad_afectada' => 'required|integer|min:1',
            'justificacion' => 'required|string|max:255',
        ]);

        $producto = Producto::findOrFail($id);
        $stockAnterior = $producto->stock_actual;

        if ($request->tipo_ajuste === 'Egreso por merma' && $stockAnterior < $request->cantidad_afectada) {
            return back()->withErrors(['error' => 'Stock insuficiente para realizar este ajuste.']);
        }

        $stockNuevo = $request->tipo_ajuste === 'Ingreso por ajuste' 
            ? $stockAnterior + $request->cantidad_afectada 
            : $stockAnterior - $request->cantidad_afectada;

        AjusteInventario::create([
            'id_producto' => $id,
            'id_usuario' => auth()->id(),
            'tipo_ajuste' => $request->tipo_ajuste,
            'cantidad_afectada' => $request->cantidad_afectada,
            'justificacion' => $request->justificacion,
            'stock_anterior' => $stockAnterior,
            'stock_nuevo' => $stockNuevo,
        ]);

        $producto->stock_actual = $stockNuevo;
        $producto->save();

        return redirect()->route('inventario.index')
            ->with('success', 'Ajuste de inventario registrado exitosamente.');
    }
}