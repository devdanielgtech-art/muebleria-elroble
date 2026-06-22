<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['nombre_categoria' => 'Mueble Terminado', 'descripcion' => 'Muebles listos para la venta', 'estado' => 1],
            ['nombre_categoria' => 'Materia Prima', 'descripcion' => 'Insumos para producción de muebles', 'estado' => 1],
        ]);
    }
}