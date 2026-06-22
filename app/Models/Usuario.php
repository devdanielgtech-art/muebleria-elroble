<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    
    protected $fillable = [
        'nombre_completo',
        'email',
        'login',
        'password_hash',
        'telefono',
        'id_rol',
        'estado'
    ];
    
    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    // =============================================
    // MÉTODOS REQUERIDOS POR LARAVEL PARA AUTENTICACIÓN
    // =============================================
    
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    // =============================================
    // RELACIONES
    // =============================================
    
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }
    
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_usuario');
    }
    
    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_usuario');
    }
    
    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class, 'id_usuario');
    }
    
    public function ajustes()
    {
        return $this->hasMany(AjusteInventario::class, 'id_usuario');
    }
}