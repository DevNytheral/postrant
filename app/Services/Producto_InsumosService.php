<?php

namespace App\Services;

use App\Interfaces\Productos_InsumosInterface;
use App\Models\ProductoInsumo;
use App\Repositories\Producto_InsumoRepository;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class Producto_InsumosService implements Productos_InsumosInterface
{
    public function __construct(
        private readonly Producto_InsumoRepository $recetas
    ) {
    }

    public function listar(): Collection
    {
        return $this->recetas->todos();
    }

    public function listarPorProducto(int $idProducto): Collection
    {
        return $this->recetas->porProducto($idProducto);
    }

    public function listarPorInsumo(int $idInsumo): Collection
    {
        return $this->recetas->porInsumo($idInsumo);
    }

    public function obtenerPorId(int $id): ProductoInsumo
    {
        return $this->recetas->encontrar($id);
    }

    public function crear(array $data): ProductoInsumo
    {
        $this->validarNoDuplicado($data['id_producto'], $data['id_insumo']);

        return $this->recetas->crear($data);
    }

    public function actualizar(ProductoInsumo $productoInsumo, array $data): ProductoInsumo
    {
        $idProducto = $data['id_producto'] ?? $productoInsumo->id_producto;
        $idInsumo   = $data['id_insumo'] ?? $productoInsumo->id_insumo;

        $this->validarNoDuplicado($idProducto, $idInsumo, $productoInsumo->id_producto_insumo);

        return $this->recetas->actualizar($productoInsumo, $data);
    }

    public function eliminar(ProductoInsumo $productoInsumo): bool
    {
        return $this->recetas->eliminar($productoInsumo);
    }

    /**
     * @throws InvalidArgumentException si el insumo ya está en la receta del producto.
     */
    private function validarNoDuplicado(int $idProducto, int $idInsumo, ?int $ignorarId = null): void
    {
        if ($this->recetas->existeCombinacion($idProducto, $idInsumo, $ignorarId)) {
            throw new InvalidArgumentException('Ese insumo ya forma parte de la receta de este producto.');
        }
    }
}