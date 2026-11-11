<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Crear vista de escandallo y costo de recetas.
     */
    public function up(): void
    {
        DB::statement("
            CREATE VIEW vista_escandallo_costo_recetas AS
            SELECT
                p.id AS id_producto, p.nombre_producto, c.nombre_categoria,
                p.precio AS precio_venta,
                COUNT(i.id) AS cantidad_insumos,
                ROUND( 
                COALESCE(
                        SUM(
                            pi.cantidad_requerida *
                            i.costo_unitario_promedio
                        ), 0
                    ), 2
                ) AS costo_total_insumos,
                ROUND(
                    p.precio -
                    COALESCE(
                        SUM(
                            pi.cantidad_requerida *
                            i.costo_unitario_promedio
                        ), 0
                    ), 2
                ) AS ganancia_bruta,
                ROUND(
                    CASE
                    WHEN p.precio > 0
                    AND COUNT(i.id) > 0
                    THEN
                    (
                    (
                        p.precio -
                        SUM(
                        pi.cantidad_requerida * i.costo_unitario_promedio
                        )
                        ) / p.precio
                        ) * 100
                    ELSE NULL
                END, 2
            ) AS margen_rentabilidad_porcentaje

        FROM producto p
        INNER JOIN categoria c
            ON p.id_categoria = c.id
            AND c.deleted_at IS NULL
        LEFT JOIN producto_insumo pi
            ON p.id = pi.id_producto
            AND pi.deleted_at IS NULL
        LEFT JOIN insumo i
            ON pi.id_insumo = i.id
            AND i.deleted_at IS NULL
         WHERE p.deleted_at IS NULL

        GROUP BY
            p.id,
            p.nombre_producto,
            c.nombre_categoria,
            p.precio
        ");
    }

    //Eliminar, la vista al revertir la migración.
     
    public function down(): void
    {
        DB::statement("
            DROP VIEW IF EXISTS vista_escandallo_costo_recetas
        ");
    }
};

