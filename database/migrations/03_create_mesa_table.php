<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesa', function (Blueprint $table) {
            $table->id();
            $table->string('numero_mesa', 10)->unique();
            $table->unsignedSmallInteger('capacidad')->default(4);
            $table->string('ubicacion', 50)->default('Salón Principal');
            $table->enum('estado', ['disponible', 'ocupada', 'reservada', 'en_cuenta', 'mantenimiento'])->default('disponible');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesa');
    }
};
