<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id('id_venta');
            $table->timestamp('fecha_venta')->useCurrent();
            $table->foreignId('id_cliente')->nullable()->constrained('clientes', 'id_cliente');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->enum('tipo_pago', ['Contado', 'Crédito']);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->decimal('monto_recibido', 10, 2)->nullable();
            $table->decimal('cambio', 10, 2)->nullable();
            $table->enum('estado_pago', ['Cancelado', 'Pendiente'])->default('Pendiente');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};