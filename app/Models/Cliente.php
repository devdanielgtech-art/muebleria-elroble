<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';
    
    protected $fillable = [
        'nombre_completo',
        'ci_nit',
        'telefono',
        'direccion',
        'email',
        'estado'
    ];
    
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_cliente');
    }
    
    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class, 'id_cliente');
    }
}