<?php

namespace App\Services;

use App\Interfaces\DetallePedidoInterface;
use App\Interfaces\PedidoInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DetallePedidoService
{
    protected DetallePedidoInterface $detallePedidoRepository;

    protected PedidoInterface $pedidoRepository;

    public function __construct(
        DetallePedidoInterface $detallePedidoRepository,
        PedidoInterface $pedidoRepository
    ) {
        $this->detallePedidoRepository = $detallePedidoRepository;
        $this->pedidoRepository = $pedidoRepository;
    }

    public function getAll()
    {
        return $this->detallePedidoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->detallePedidoRepository->getById($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $pedidoId = $data['pedido_id'] ?? $data['id_pedido'] ?? null;
            $pedido = $this->pedidoRepository->getById((int) $pedidoId);
            if (! $pedido || $pedido->estado !== 'abierto') {
                return null;
            }

            $productoId = $data['producto_id'] ?? $data['id_producto'] ?? 1;
            $data['pedido_id'] = $pedidoId;
            $data['producto_id'] = $productoId;

            if (! isset($data['precio_unitario'])) {
                $precio = null;
                if (Schema::hasTable('productos')) {
                    $precio = DB::table('productos')->where('id', $productoId)->value('precio');
                }
                $data['precio_unitario'] = $precio ?? 0.00;
            }

            $cantidad = (int) ($data['cantidad'] ?? 1);
            $data['cantidad'] = $cantidad;
            $data['subtotal'] = round((float) $data['precio_unitario'] * $cantidad, 2);
            $data['estado'] = $data['estado'] ?? 'solicitado';

            $detalle = $this->detallePedidoRepository->create($data);

            $this->pedidoRepository->recalculateTotals($pedido->id);

            return $detalle;
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $detalle = $this->detallePedidoRepository->getById($id);
            if (! $detalle) {
                return null;
            }

            if (isset($data['cantidad']) || isset($data['precio_unitario'])) {
                $cantidad = (int) ($data['cantidad'] ?? $detalle->cantidad);
                $precio = (float) ($data['precio_unitario'] ?? $detalle->precio_unitario);
                $data['subtotal'] = round($precio * $cantidad, 2);
            }

            $actualizado = $this->detallePedidoRepository->update($id, $data);

            $this->pedidoRepository->recalculateTotals($detalle->pedido_id);

            return $actualizado;
        });
    }

    public function delete(int $id)
    {
        return DB::transaction(function () use ($id) {
            $detalle = $this->detallePedidoRepository->getById($id);
            if (! $detalle) {
                return null;
            }

            $pedidoId = $detalle->pedido_id;
            $res = $this->detallePedidoRepository->delete($id);

            $this->pedidoRepository->recalculateTotals($pedidoId);

            return $res;
        });
    }

    public function findByPedido(int $idPedido)
    {
        return $this->detallePedidoRepository->findByPedido($idPedido);
    }
}
