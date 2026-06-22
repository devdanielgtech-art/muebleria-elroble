<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $primaryKey = 'id_proveedor';
    
    protected $fillable = [
        'razon_social',
        'nit',
        'telefono',
        'direccion',
        'email',
        'contacto_ventas',
        'estado'
    ];
    
    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_proveedor');
    }
}