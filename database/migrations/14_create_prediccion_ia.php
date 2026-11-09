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
        Schema::create('prediccion_ia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_insumo');
            $table->dateTime('fecha_generacion')->useCurrent();
            $table->integer('horizonte_dias')->default(7);
            $table->decimal('consumo_estimado', 12, 3);
            $table->decimal('stock_recomendado', 12, 3);
            $table->enum('nivel_riesgo', ['bajo', 'medio', 'critico'])->default('bajo');
            $table->enum('estado', ['pendiente', 'aplicada', 'descartada'])->default('pendiente');
            $table->text('observacion')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // FK comentada temporalmente hasta que se cree la tabla 'insumo':
            // $table->foreign("id_insumo")->references("id")->on("insumo")->onDelete("cascade");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediccion_ia');
    }
};
