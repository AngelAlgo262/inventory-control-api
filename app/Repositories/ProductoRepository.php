<?php

namespace App\Repositories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

class ProductoRepository
{
    public function getAll(array $filters = []): Collection
    {
        $query = Producto::with('categoria')->where('activo', true);

        if (!empty($filters['categoria_id'])) {
            $query->where('categoria_id', $filters['categoria_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('codigo_barras', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('nombre', 'asc')->get();
    }

    public function findById(int $id): Producto
    {
        return Producto::with('categoria')->findOrFail($id);
    }

    public function findByCodigoBarras(string $codigo): ?Producto
    {
        return Producto::with('categoria')->where('codigo_barras', $codigo)->first();
    }

    public function existeCodigoBarras(string $codigo): bool
    {
        return Producto::where('codigo_barras', $codigo)->exists();
    }

    public function create(array $data): Producto
    {
        return Producto::create($data);
    }

    public function update(int $id, array $data): Producto
    {
        $producto = $this->findById($id);
        $producto->update($data);
        return $producto;
    }

    public function delete(int $id): bool
    {
        $producto = $this->findById($id);
        return $producto->delete();
    }
}