<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW vista_arqueo_ventas_pagos AS
            SELECT
                p.numero_comprobante,
                pe.codigo                                 AS codigo_pedido,
                m.numero_mesa,
                cajero.nombres || ' ' || cajero.apellidos AS nombre_cajero,
                mesero.nombres || ' ' || mesero.apellidos AS nombre_mesero,
                p.metodo_pago,
                p.subtotal,
                p.impoconsumo,
                p.propina,
                p.total_pagado,
                p.monto_efectivo,
                p.monto_electronico,
                p.created_at                              AS fecha_pago
            FROM pagos p
                INNER JOIN pedidos pe  ON p.pedido_id  = pe.id
                INNER JOIN mesa m      ON pe.mesa_id   = m.id
                INNER JOIN usuario cajero  ON p.cajero_id  = cajero.id
                INNER JOIN usuario mesero  ON pe.mesero_id = mesero.id
            WHERE p.deleted_at IS NULL
              AND pe.deleted_at IS NULL;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_arqueo_ventas_pagos");
    }
};
