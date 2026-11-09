<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insumo', function (Blueprint $table) {
            $table->increments('id_insumo');
            $table->string('nombre_insumo', 120)->unique();
            $table->string('unidad_medida', 20);
            $table->decimal('stock_actual', 12, 3)->default(0.000);
            $table->decimal('stock_minimo', 12, 3)->default(1.000);
            $table->decimal('costo_unitario_promedio', 12, 2)->default(0.00);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insumo');
    }
};