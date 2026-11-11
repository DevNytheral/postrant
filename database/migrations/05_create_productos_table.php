<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_producto', 150);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 12, 2);
            $table->boolean('disponible')->default(true);
            $table->unsignedBigInteger('id_categoria');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_categoria')->references('id')->on('categoria')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};
