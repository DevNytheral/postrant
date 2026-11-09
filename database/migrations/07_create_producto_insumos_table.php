<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_insumo', function (Blueprint $table) {
            $table->increments('id_producto_insumo');

            $table->unsignedInteger('id_producto');
            $table->unsignedInteger('id_insumo');
            $table->decimal('cantidad_requerida', 12, 3);

            $table->foreign('id_producto')
                  ->references('id_producto')
                  ->on('producto')
                  ->onDelete('cascade');

            $table->foreign('id_insumo')
                  ->references('id_insumo')
                  ->on('insumo')
                  ->onDelete('restrict');

            // Un insumo solo puede aparecer una vez en la receta de un producto
            $table->unique(['id_producto', 'id_insumo']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_insumo');
    }
};