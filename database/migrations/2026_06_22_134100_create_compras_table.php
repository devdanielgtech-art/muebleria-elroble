<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id('id_compra');
            $table->timestamp('fecha_compra')->useCurrent();
            $table->foreignId('id_proveedor')->constrained('proveedores', 'id_proveedor');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->string('nro_factura', 50)->nullable();
            $table->enum('tipo_pago', ['Contado', 'Crédito']);
            $table->decimal('total_compra', 10, 2);
            $table->decimal('deuda_pendiente', 10, 2)->default(0);
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};