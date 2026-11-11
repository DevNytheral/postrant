<?php

namespace App\Services;

use App\Interfaces\CategoriaInterface;

class CategoriaService
{
    protected CategoriaInterface $categoriaRepository;

    public function __construct(CategoriaInterface $categoriaRepository)
    {
        $this->categoriaRepository = $categoriaRepository;
    }

    public function getAll()
    {
        return $this->categoriaRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->categoriaRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->categoriaRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->categoriaRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->categoriaRepository->delete($id);
    }

    public function findByName(string $nombre_categoria)
    {
        return $this->categoriaRepository->findByName($nombre_categoria);
    }

    public function findByState(bool $activa)
    {
        return $this->categoriaRepository->findByState($activa);
    }
}
