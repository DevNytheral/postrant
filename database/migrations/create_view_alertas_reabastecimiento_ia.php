<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW vista_alertas_reabastecimiento_ia AS
            SELECT
                i.id_insumo,
                i.nombre_insumo,
                i.unidad_medida,
                i.stock_actual,
                i.stock_minimo,
                p.stock_recomendado,
                GREATEST(p.stock_recomendado - i.stock_actual, 0) AS cantidad_compra_sugerida,
                p.nivel_riesgo,
                p.fecha_generacion
            FROM
                INSUMO i
            JOIN (
                SELECT DISTINCT ON (id_insumo)
                    id_insumo,
                    stock_recomendado,
                    nivel_riesgo,
                    fecha_generacion
                FROM PREDICCION_IA
                ORDER BY id_insumo, fecha_generacion DESC
            ) p ON i.id_insumo = p.id_insumo
            WHERE
                i.stock_actual <= i.stock_minimo
                OR p.nivel_riesgo IN ('Alto', 'Crítico');
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_alertas_reabastecimiento_ia;");
    }
};