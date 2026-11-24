<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     */
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS vista_estado_restaurante;');

        DB::statement("
            CREATE VIEW vista_estado_restaurante AS

            SELECT
                -- INFORMACION DE LA MESA
                m.id AS id_mesa,
                m.numero_mesa,
                m.capacidad,
                m.ubicacion,
                m.estado AS estado_mesa,

                -- INFORMACION DE LA COMANDA
                p.id AS id_comanda,
                p.codigo AS codigo_comanda,
                p.estado AS estado_comanda,
                p.subtotal,
                p.total,
                p.created_at AS fecha_comanda,

                -- INFORMACION DEL MESERO
                u.id AS id_mesero,
                u.nombres || ' ' || u.apellidos AS nombre_mesero,
                u.estado AS estado_mesero,

                -- CANTIDAD DE COMANDAS ABIERTAS POR MESERO
                COUNT(p.id) OVER (
                    PARTITION BY u.id
                ) AS total_comandas_mesero

            FROM mesa m

            LEFT JOIN pedidos p
                ON m.id = p.mesa_id
                AND p.estado = 'abierto'
                AND p.deleted_at IS NULL

            LEFT JOIN usuario u
                ON p.mesero_id = u.id
                AND u.deleted_at IS NULL

            WHERE m.deleted_at IS NULL;
        ");
            
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('view_monitoreo_salon_mesas');
    }
};
