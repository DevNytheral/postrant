<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pedido_id')->unique();
            $table->unsignedBigInteger('cajero_id');
            $table->string('numero_comprobante', 50)->unique();
            $table->string('tipo_comprobante', 20)->default('ticket_pos');
            $table->string('metodo_pago', 30)->default('efectivo');
            $table->decimal('subtotal', 10, 2)->default(0.00);
            $table->decimal('impoconsumo', 10, 2)->default(0.00);
            $table->decimal('propina', 10, 2)->default(0.00);
            $table->decimal('total_pagado', 10, 2)->default(0.00);
            $table->decimal('monto_efectivo', 10, 2)->default(0.00);
            $table->decimal('monto_electronico', 10, 2)->default(0.00);
            $table->string('cliente_documento', 30)->nullable();
            $table->string('cliente_nombre', 150)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // FK comentadas temporalmente hasta que se creen las tablas 'pedidos' y 'empleados':
            // $table->foreign('pedido_id')->references('id')->on('pedidos')->onDelete('cascade');
            // $table->foreign('cajero_id')->references('id')->on('empleados')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
