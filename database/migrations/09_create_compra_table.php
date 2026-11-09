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
        Schema::create('compra', function (Blueprint $table) {
            $table->id();
            $table->string('numero_factura_proveedor', 50);
            $table->dateTime('fecha_compra')->useCurrent();
            $table->decimal('total_compra', 12, 2)->default(0.00);

            $table->unsignedBigInteger('id_proveedor');
            $table->unsignedBigInteger('id_empleado');

            $table->timestamps();
            $table->softDeletes();

            // FK comentadas temporalmente para pruebas libres:
            // $table->foreign('id_proveedor')->references('id')->on('proveedor')->onDelete('cascade');
            // $table->foreign("id_empleado")->references("id")->on("empleado")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compra');
    }
};
