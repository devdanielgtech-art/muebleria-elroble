<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajuste_inventarios', function (Blueprint $table) {
            $table->id('id_ajuste');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->timestamp('fecha_ajuste')->useCurrent();
            $table->enum('tipo_ajuste', ['Ingreso por ajuste', 'Egreso por merma']);
            $table->integer('cantidad_afectada');
            $table->string('justificacion', 255);
            $table->integer('stock_anterior');
            $table->integer('stock_nuevo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajuste_inventarios');
    }
};