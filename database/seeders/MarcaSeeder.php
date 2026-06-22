<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('marcas')->insert([
            ['nombre_marca' => 'Roble', 'estado' => 1],
            ['nombre_marca' => 'Cedro', 'estado' => 1],
            ['nombre_marca' => 'Tela', 'estado' => 1],
            ['nombre_marca' => 'Protect', 'estado' => 1],
            ['nombre_marca' => 'Industrial', 'estado' => 1],
        ]);
    }
}