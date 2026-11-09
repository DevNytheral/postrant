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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->unsignedBigInteger('mesa_id');
            $table->unsignedBigInteger('mesero_id');
            $table->string('estado', 30)->default('abierto');
            $table->decimal('subtotal', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2)->default(0.00);
            $table->timestamps();
            $table->softDeletes();

            // FK comentadas temporalmente hasta que Sergio cree las tablas 'mesas' y 'empleados':
            // $table->foreign('mesa_id')->references('id')->on('mesas')->onDelete('cascade');
            // $table->foreign('mesero_id')->references('id')->on('empleados')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
