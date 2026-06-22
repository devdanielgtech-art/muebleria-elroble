<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AjusteInventario extends Model
{
    protected $table = 'ajuste_inventarios';
    protected $primaryKey = 'id_ajuste';
    
    protected $fillable = [
        'id_producto',
        'id_usuario',
        'fecha_ajuste',
        'tipo_ajuste',
        'cantidad_afectada',
        'justificacion',
        'stock_anterior',
        'stock_nuevo'
    ];
    
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
    
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}