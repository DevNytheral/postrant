<?php

namespace Database\Seeders;

use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder
{
    public function run(): void
    {
        $cajeroRolId = Rol::where('nombre_rol', 'Cajero')->value('id');
        $cajeroIds = Usuario::where('id_rol', $cajeroRolId)->pluck('id');

        $pedidosPagadosSinPago = Pedido::where('estado', 'pagado')
            ->doesntHave('pago')
            ->get();

        $metodos = ['efectivo', 'tarjeta_debito', 'tarjeta_credito', 'transferencia', 'mixto'];

        foreach ($pedidosPagadosSinPago as $index => $pedido) {
            $subtotal = (float) $pedido->subtotal;
            $impoconsumo = round($subtotal * 0.08, 2);
            $propina = ($index % 3 === 0) ? 0.00 : round($subtotal * 0.10, 2);
            $totalPagado = round($subtotal + $impoconsumo + $propina, 2);

            $metodo = $metodos[$index % count($metodos)];

            if ($metodo === 'efectivo') {
                $montoEfectivo = $totalPagado;
                $montoElectronico = 0.00;
            } elseif ($metodo === 'mixto') {
                $montoEfectivo = round($totalPagado * 0.40, 2);
                $montoElectronico = round($totalPagado - $montoEfectivo, 2);
            } else {
                $montoEfectivo = 0.00;
                $montoElectronico = $totalPagado;
            }

            Pago::factory()->create([
                'pedido_id' => $pedido->id,
                'cajero_id' => $cajeroIds->random(),
                'metodo_pago' => $metodo,
                'subtotal' => $subtotal,
                'impoconsumo' => $impoconsumo,
                'propina' => $propina,
                'total_pagado' => $totalPagado,
                'monto_efectivo' => $montoEfectivo,
                'monto_electronico' => $montoElectronico,
            ]);
        }
    }
}
