<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';
    protected $primaryKey = 'id_cotizacion';
    
    protected $fillable = [
        'fecha_emision',
        'fecha_validez',
        'id_cliente',
        'id_usuario',
        'monto_estimado',
        'observaciones',
        'estado',
        'fecha_conversion'
    ];
    
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }
    
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    
    public function detalleCotizaciones()
    {
        return $this->hasMany(DetalleCotizacion::class, 'id_cotizacion');
    }
}