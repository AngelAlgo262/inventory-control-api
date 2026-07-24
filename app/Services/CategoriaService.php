<?php

namespace App\Services;

use App\Models\Categoria;
use App\Repositories\CategoriaRepository;
use Illuminate\Database\Eloquent\Collection;

class CategoriaService
{
    public function __construct(
        protected CategoriaRepository $categoriaRepository
    ) {}

    public function listCategorias(): Collection
    {
        return $this->categoriaRepository->getAll();
    }

    public function createCategoria(array $data): Categoria
    {
        return $this->categoriaRepository->create($data);
    }

    public function updateCategoria(int $id, array $data): Categoria
    {
        $categoria = $this->categoriaRepository->findById($id);

        if (!$categoria) {
            throw new \Exception("La categoría especificada no existe.", 404);
        }

        return $this->categoriaRepository->update($categoria, $data);
    }

    public function deleteCategoria(int $id): bool
    {
        $categoria = $this->categoriaRepository->findById($id);

        if (!$categoria) {
            throw new \Exception("La categoría especificada no existe.", 404);
        }

        if ($categoria->productos_count > 0) {
            throw new \Exception("No se puede eliminar la categoría porque tiene productos asociados.", 422);
        }

        return $this->categoriaRepository->delete($categoria);
    }
}