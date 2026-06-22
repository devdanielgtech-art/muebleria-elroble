<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'marca'])
            ->orderBy('fecha_registro', 'desc')
            ->paginate(15);
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 1)->get();
        $marcas = Marca::where('estado', 1)->get();
        return view('productos.create', compact('categorias', 'marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_producto' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'dimensiones' => 'nullable|string|max:50',
            'material' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:30',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0|gt:precio_compra',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:1',
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'id_marca' => 'nullable|exists:marcas,id_marca',
        ]);

        $sku = 'MUE-' . strtoupper(Str::random(6));
        
        Producto::create([
            'sku' => $sku,
            'nombre_producto' => $request->nombre_producto,
            'descripcion' => $request->descripcion,
            'dimensiones' => $request->dimensiones,
            'material' => $request->material,
            'color' => $request->color,
            'precio_compra' => $request->precio_compra,
            'precio_venta' => $request->precio_venta,
            'stock_actual' => $request->stock_actual,
            'stock_minimo' => $request->stock_minimo,
            'id_categoria' => $request->id_categoria,
            'id_marca' => $request->id_marca,
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado exitosamente. SKU: ' . $sku);
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::where('estado', 1)->get();
        $marcas = Marca::where('estado', 1)->get();
        return view('productos.edit', compact('producto', 'categorias', 'marcas'));
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'nombre_producto' => 'required|string|max:150',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0|gt:precio_compra',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:1',
            'id_categoria' => 'required|exists:categorias,id_categoria',
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->estado = 0;
        $producto->save();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado lógicamente.');
    }
}