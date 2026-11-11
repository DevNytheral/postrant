<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_insumo', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_producto');
            $table->unsignedBigInteger('id_insumo');
            $table->decimal('cantidad_requerida', 12, 3);

            // Un insumo solo puede aparecer una vez en la receta de un producto
            $table->unique(['id_producto', 'id_insumo']);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_producto')->references('id')->on('producto')->onDelete('cascade');
            $table->foreign('id_insumo')->references('id')->on('insumo')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_insumo');
    }
};
