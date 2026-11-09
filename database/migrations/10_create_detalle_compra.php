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
        Schema::create('detalle_compra', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_compra');
            $table->unsignedBigInteger('id_insumo');
            $table->decimal('cantidad_comprada', 12, 3);
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
            $table->softDeletes();

            // FK comentadas temporalmente para pruebas libres:
            // $table->foreign('id_compra')->references('id')->on('compra')->onDelete('cascade');
            // $table->foreign("id_insumo")->references("id")->on("insumo")->onDelete("cascade");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_compra');
    }
};
