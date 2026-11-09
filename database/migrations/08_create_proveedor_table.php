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
       Schema::create('proveedor', function (Blueprint $table) {
            $table->id(); // Llave primaria
            $table->string("nit", 30);
            $table->string("razon_social", 150);
            $table->string("contacto", 100)->nullable();
            $table->string("telefono", 30);
            $table->string("correo", 150)->nullable();
            $table->string("direccion", 200)->nullable();
            $table->enum("estado", ["activo", "inactivo"])->default("activo");

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("proveedor");
    }

};
