<?php

namespace App\Repositories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;

class CategoriaRepository
{
    public function getAll(): Collection
    {
        return Categoria::withCount('productos')->latest()->get();
    }

    public function findById(int $id): ?Categoria
    {
        return Categoria::withCount('productos')->find($id);
    }

    public function create(array $data): Categoria
    {
        return Categoria::create($data);
    }

    public function update(Categoria $categoria, array $data): Categoria
    {
        $categoria->update($data);
        return $categoria->fresh();
    }

    public function delete(Categoria $categoria): bool
    {
        return $categoria->delete();
    }
}