<?php

namespace Database\Factories;

use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pago>
 */
class PagoFactory extends Factory
{
    protected $model = Pago::class;

    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 20000, 250000);
        $impoconsumo = round($subtotal * 0.08, 2);
        $propina = $this->faker->boolean(75) ? round($subtotal * 0.10, 2) : 0.00;
        $total = round($subtotal + $impoconsumo + $propina, 2);

        $metodo = $this->faker->randomElement([
            'efectivo',
            'tarjeta_debito',
            'tarjeta_credito',
            'transferencia',
            'mixto',
        ]);

        if ($metodo === 'efectivo') {
            $montoEfectivo = $total;
            $montoElectronico = 0.00;
        } elseif ($metodo === 'mixto') {
            $montoEfectivo = round($total * 0.40, 2);
            $montoElectronico = round($total - $montoEfectivo, 2);
        } else {
            $montoEfectivo = 0.00;
            $montoElectronico = $total;
        }

        return [
            'pedido_id' => Pedido::factory()->state(['estado' => 'pagado']),
            'cajero_id' => Usuario::factory(),
            'numero_comprobante' => $this->faker->unique()->numerify('POS-######'),
            'tipo_comprobante' => $this->faker->randomElement(['ticket_pos', 'factura_electronica']),
            'metodo_pago' => $metodo,
            'subtotal' => $subtotal,
            'impoconsumo' => $impoconsumo,
            'propina' => $propina,
            'total_pagado' => $total,
            'monto_efectivo' => $montoEfectivo,
            'monto_electronico' => $montoElectronico,
            'cliente_documento' => $this->faker->optional()->numerify('10########'),
            'cliente_nombre' => $this->faker->optional()->name(),
        ];
    }
}
