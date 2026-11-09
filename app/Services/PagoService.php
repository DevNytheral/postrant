<?php

namespace App\Services;

use App\Interfaces\PagoInterface;
use App\Interfaces\PedidoInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PagoService
{
    protected PagoInterface $pagoRepository;

    protected PedidoInterface $pedidoRepository;

    public function __construct(
        PagoInterface $pagoRepository,
        PedidoInterface $pedidoRepository
    ) {
        $this->pagoRepository = $pagoRepository;
        $this->pedidoRepository = $pedidoRepository;
    }

    public function getAll()
    {
        return $this->pagoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->pagoRepository->getById($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $idPedido = (int) ($data['pedido_id'] ?? $data['id_pedido'] ?? 0);
            $pedido = $this->pedidoRepository->getById($idPedido);

            if (! $pedido || $pedido->estado === 'pagado' || $pedido->estado === 'cancelado') {
                return null;
            }

            if ($this->pagoRepository->findByPedido($idPedido)) {
                return null;
            }

            $pedido = $this->pedidoRepository->recalculateTotals($idPedido);
            $subtotal = (float) $pedido->subtotal;

            if ($subtotal <= 0) {
                return null;
            }

            $impoconsumo = round($subtotal * 0.08, 2);

            $propina = 0.00;
            if (! empty($data['incluye_propina'])) {
                $propina = isset($data['propina'])
                    ? (float) $data['propina']
                    : round($subtotal * 0.10, 2);
            }

            $totalPagado = round($subtotal + $impoconsumo + $propina, 2);

            $metodoPago = $data['metodo_pago'] ?? 'efectivo';
            $montoEfectivo = 0.00;
            $montoElectronico = 0.00;

            if ($metodoPago === 'efectivo') {
                $montoEfectivo = $totalPagado;
            } elseif ($metodoPago === 'mixto') {
                $montoEfectivo = (float) ($data['monto_efectivo'] ?? 0.00);
                $montoElectronico = (float) ($data['monto_electronico'] ?? 0.00);
            } else {
                $montoElectronico = $totalPagado;
            }

            $numeroComprobante = $data['numero_comprobante'] ?? $this->pagoRepository->generateConsecutivo();

            $pagoData = [
                'pedido_id' => $idPedido,
                'cajero_id' => $data['cajero_id'] ?? $data['id_cajero'] ?? 1,
                'numero_comprobante' => $numeroComprobante,
                'tipo_comprobante' => 'ticket_pos',
                'metodo_pago' => $metodoPago,
                'subtotal' => $subtotal,
                'impoconsumo' => $impoconsumo,
                'propina' => $propina,
                'total_pagado' => $totalPagado,
                'monto_efectivo' => $montoEfectivo,
                'monto_electronico' => $montoElectronico,
                'cliente_documento' => $data['cliente_documento'] ?? null,
                'cliente_nombre' => $data['cliente_nombre'] ?? null,
            ];

            $pago = $this->pagoRepository->create($pagoData);

            $this->pedidoRepository->update($idPedido, [
                'estado' => 'pagado',
                'total' => $totalPagado,
            ]);

            if (Schema::hasTable('mesas')) {
                DB::table('mesas')->where('id', $pedido->mesa_id)->update(['estado' => 'disponible']);
            }

            return $pago;
        });
    }

    public function update(int $id, array $data)
    {
        return $this->pagoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->pagoRepository->delete($id);
    }

    public function findByPedido(int $idPedido)
    {
        return $this->pagoRepository->findByPedido($idPedido);
    }

    public function findByComprobante(string $comprobante)
    {
        return $this->pagoRepository->findByComprobante($comprobante);
    }
}
