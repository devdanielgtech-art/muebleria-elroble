<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compras';
    protected $primaryKey = 'id_compra';
    
    protected $fillable = [
        'fecha_compra',
        'id_proveedor',
        'id_usuario',
        'nro_factura',
        'tipo_pago',
        'total_compra',
        'deuda_pendiente',
        'estado'
    ];
    
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor');
    }
    
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    
    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class, 'id_compra');
    }
}