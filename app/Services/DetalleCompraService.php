<?php

namespace App\Services;

use App\Interfaces\DetalleCompraInterface;
use App\Models\Compra;
use App\Models\DetalleCompra;
use Illuminate\Support\Facades\DB;

class DetalleCompraService
{
    protected DetalleCompraInterface $detalleCompraRepository;

    public function __construct(DetalleCompraInterface $detalleCompraRepository)
    {
        $this->detalleCompraRepository = $detalleCompraRepository;
    }

    public function getAll()
    {
        return $this->detalleCompraRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->detalleCompraRepository->getById($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['cantidad']) && ! isset($data['cantidad_comprada'])) {
                $data['cantidad_comprada'] = $data['cantidad'];
            }
            $data['cantidad_comprada'] = $data['cantidad_comprada'] ?? 1;
            $data['precio_unitario'] = $data['precio_unitario'] ?? 0;

            if (! isset($data['subtotal'])) {
                $data['subtotal'] = round((float) $data['cantidad_comprada'] * (float) $data['precio_unitario'], 2);
            }

            $detalle = $this->detalleCompraRepository->create($data);

            if (! empty($data['id_compra'])) {
                $this->recalcularTotalCompra((int) $data['id_compra']);
            }

            return $detalle;
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            if (isset($data['cantidad']) && ! isset($data['cantidad_comprada'])) {
                $data['cantidad_comprada'] = $data['cantidad'];
            }
            if (isset($data['cantidad_comprada']) || isset($data['precio_unitario'])) {
                $actual = $this->detalleCompraRepository->getById($id);
                $cantidad = $data['cantidad_comprada'] ?? $actual->cantidad_comprada;
                $precio = $data['precio_unitario'] ?? $actual->precio_unitario;
                $data['subtotal'] = round((float) $cantidad * (float) $precio, 2);
            }

            $detalle = $this->detalleCompraRepository->update($id, $data);

            if ($detalle && $detalle->id_compra) {
                $this->recalcularTotalCompra((int) $detalle->id_compra);
            }

            return $detalle;
        });
    }

    public function delete(int $id)
    {
        $detalle = $this->detalleCompraRepository->getById($id);
        $idCompra = $detalle ? $detalle->id_compra : null;

        $deleted = $this->detalleCompraRepository->delete($id);

        if ($deleted && $idCompra) {
            $this->recalcularTotalCompra((int) $idCompra);
        }

        return $deleted;
    }

    public function getByCompra(int $id_compra)
    {
        return $this->detalleCompraRepository->getByCompra($id_compra);
    }

    public function getByInsumo(int $id_insumo)
    {
        return $this->detalleCompraRepository->getByInsumo($id_insumo);
    }

    private function recalcularTotalCompra(int $idCompra): void
    {
        $total = DetalleCompra::where('id_compra', $idCompra)->sum('subtotal');
        Compra::where('id', $idCompra)->update(['total_compra' => $total]);
    }
}
