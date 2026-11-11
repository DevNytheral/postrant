<?php

namespace App\Services;

use App\Interfaces\PedidoInterface;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PedidoService
{
    protected PedidoInterface $pedidoRepository;

    public function __construct(PedidoInterface $pedidoRepository)
    {
        $this->pedidoRepository = $pedidoRepository;
    }

    public function getAll()
    {
        return $this->pedidoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->pedidoRepository->getById($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $mesaId = $data['mesa_id'] ?? $data['id_mesa'] ?? 1;
            $data['mesa_id'] = $mesaId;
            $data['mesero_id'] = $data['mesero_id'] ?? $data['id_mesero'] ?? 1;

            if (empty($data['codigo'])) {
                $consecutivo = Pedido::whereDate('created_at', today())->count() + 1;
                $data['codigo'] = sprintf('ORD-%s-%03d', date('Ymd'), $consecutivo);
            }

            $data['estado'] = 'abierto';
            $data['subtotal'] = 0.00;
            $data['total'] = 0.00;

            $pedido = $this->pedidoRepository->create($data);

            if (Schema::hasTable('mesas')) {
                DB::table('mesas')->where('id', $mesaId)->update(['estado' => 'ocupada']);
            }

            return $pedido;
        });
    }

    public function update(int $id, array $data)
    {
        return $this->pedidoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->pedidoRepository->delete($id);
    }

    public function findByCodigo(string $codigo)
    {
        return $this->pedidoRepository->findByCodigo($codigo);
    }

    public function findByMesa(int $idMesa)
    {
        return $this->pedidoRepository->findByMesa($idMesa);
    }

    public function findByEstado(string $estado)
    {
        return $this->pedidoRepository->findByEstado($estado);
    }

    public function solicitarCuenta(int $id)
    {
        return DB::transaction(function () use ($id) {
            $pedido = $this->pedidoRepository->getById($id);
            if (! $pedido || $pedido->estado !== 'abierto') {
                return null;
            }

            $this->pedidoRepository->recalculateTotals($id);
            $actualizado = $this->pedidoRepository->update($id, ['estado' => 'en_cuenta']);

            if (Schema::hasTable('mesas')) {
                DB::table('mesas')->where('id', $pedido->mesa_id)->update(['estado' => 'en_cuenta']);
            }

            return $actualizado;
        });
    }

    public function cancelar(int $id)
    {
        return DB::transaction(function () use ($id) {
            $pedido = $this->pedidoRepository->getById($id);
            if (! $pedido || $pedido->estado === 'pagado') {
                return null;
            }

            $pedido->detalles()->update(['estado' => 'cancelado']);

            $actualizado = $this->pedidoRepository->update($id, [
                'estado' => 'cancelado',
            ]);

            if (Schema::hasTable('mesas')) {
                DB::table('mesas')->where('id', $pedido->mesa_id)->update(['estado' => 'disponible']);
            }

            return $actualizado;
        });
    }
}
