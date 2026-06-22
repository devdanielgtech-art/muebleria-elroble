<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id('id_cotizacion');
            $table->timestamp('fecha_emision')->useCurrent();
            $table->date('fecha_validez');
            $table->foreignId('id_cliente')->nullable()->constrained('clientes', 'id_cliente');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->decimal('monto_estimado', 10, 2);
            $table->text('observaciones')->nullable();
            $table->enum('estado', [1, 0, 2])->default(1)->comment('1=Activa, 0=Convertida en venta, 2=Vencida');
            $table->timestamp('fecha_conversion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};