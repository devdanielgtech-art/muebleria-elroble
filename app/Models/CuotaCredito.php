<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuotaCredito extends Model
{
    protected $table = 'cuota_creditos';
    protected $primaryKey = 'id_cuota';
    
    protected $fillable = [
        'id_venta',
        'numero_cuota',
        'monto_cuota',
        'fecha_vencimiento',
        'fecha_pago',
        'estado_cuota'
    ];
    
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'id_venta');
    }
}