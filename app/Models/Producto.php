<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    
    protected $fillable = [
        'sku',
        'nombre_producto',
        'descripcion',
        'dimensiones',
        'material',
        'color',
        'precio_compra',
        'precio_venta',
        'stock_actual',
        'stock_minimo',
        'id_categoria',
        'id_marca',
        'fotografia',
        'estado'
    ];
    
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }
    
    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }
    
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto');
    }
    
    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class, 'id_producto');
    }
    
    public function detalleCotizaciones()
    {
        return $this->hasMany(DetalleCotizacion::class, 'id_producto');
    }
    
    public function ajustes()
    {
        return $this->hasMany(AjusteInventario::class, 'id_producto');
    }
}