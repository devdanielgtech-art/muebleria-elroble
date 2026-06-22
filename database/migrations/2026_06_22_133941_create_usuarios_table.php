<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre_completo', 150);
            $table->string('email', 100)->unique();
            $table->string('login', 50)->unique();
            $table->string('password_hash', 255);
            $table->string('telefono', 20)->nullable();
            $table->foreignId('id_rol')->constrained('roles', 'id_rol');
            $table->boolean('estado')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};