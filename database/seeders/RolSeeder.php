<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['nombre_rol' => 'Administrador', 'descripcion' => 'Acceso total al sistema', 'estado' => 1],
            ['nombre_rol' => 'Vendedor', 'descripcion' => 'Acceso a ventas, cotizaciones y consultas', 'estado' => 1],
            ['nombre_rol' => 'Encargado Taller', 'descripcion' => 'Acceso a inventario y compras', 'estado' => 1],
        ]);
    }
}