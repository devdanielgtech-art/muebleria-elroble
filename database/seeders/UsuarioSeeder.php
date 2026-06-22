<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'nombre_completo' => 'Administrador Principal',
                'email' => 'admin@elroble.com',
                'login' => 'admin',
                'password_hash' => Hash::make('Admin123!'),
                'telefono' => '71234567',
                'id_rol' => 1,
                'estado' => 1,
            ],
            [
                'nombre_completo' => 'María López',
                'email' => 'maria@elroble.com',
                'login' => 'vendedor',
                'password_hash' => Hash::make('vendedor123'),
                'telefono' => '71234568',
                'id_rol' => 2,
                'estado' => 1,
            ],
            [
                'nombre_completo' => 'Carlos Mamani',
                'email' => 'carlos@elroble.com',
                'login' => 'taller',
                'password_hash' => Hash::make('taller123'),
                'telefono' => '71234569',
                'id_rol' => 3,
                'estado' => 1,
            ],
        ]);
    }
}