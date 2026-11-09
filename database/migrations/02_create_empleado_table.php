<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleado', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('num_identificacion', 20)->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 150)->unique();
            $table->string('nombre_usuario', 50)->unique();
            $table->string('password', 255);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->date('fecha_ingreso');
            $table->unsignedBigInteger('id_rol');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_rol')->references('id')->on('rol')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleado');
    }
};
