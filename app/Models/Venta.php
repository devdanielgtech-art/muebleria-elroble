<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';
    
    protected $fillable = [
        'fecha_venta',
        'id_cliente',
        'id_usuario',
        'tipo_pago',
        'subtotal',
        'descuento',
        'total',
        'monto_recibido',
        'cambio',
        'estado_pago',
        'estado'
    ];
    
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }
    
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta');
    }
    
    public function cuotas()
    {
        return $this->hasMany(CuotaCredito::class, 'id_venta');
    }
}