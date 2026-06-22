<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCotizacion extends Model
{
    protected $table = 'detalle_cotizaciones';
    protected $primaryKey = 'id_detalle_cotizacion';
    
    protected $fillable = [
        'id_cotizacion',
        'id_producto',
        'cantidad',
        'precio_cotizado',
        'subtotal'
    ];
    
    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'id_cotizacion');
    }
    
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}