<?php

namespace App\Services;

use App\Repositories\ProductoRepository;
use App\Models\Producto;
use Illuminate\Support\Str;
use Exception;

class ProductoService
{
    protected ProductoRepository $productoRepository;

    public function __construct(ProductoRepository $productoRepository)
    {
        $this->productoRepository = $productoRepository;
    }

    public function getAllProductos(array $filters = [])
    {
        return $this->productoRepository->getAll($filters);
    }

    public function getProductoById(int $id): Producto
    {
        return $this->productoRepository->findById($id);
    }

    public function getProductoByCodigoBarras(string $codigo): ?Producto
    {
        return $this->productoRepository->findByCodigoBarras($codigo);
    }

    public function createProducto(array $data): Producto
    {
        // Si no mandan código de barras, auto generar uno único
        if (empty($data['codigo_barras'])) {
            $data['codigo_barras'] = $this->generarCodigoBarrasUnico();
        }

        return $this->productoRepository->create($data);
    }

    public function updateProducto(int $id, array $data): Producto
    { 
        return $this->productoRepository->update($id, $data);
    }

    public function deleteProducto(int $id): bool
    {
        return $this->productoRepository->delete($id);
    }

    /**
     * Genera un código de barras único interno tipo: IC202684931
     */
    private function generarCodigoBarrasUnico(): string
    {
        do {
            // "IC" + Año + 5 dígitos aleatorios
            $codigo = 'IC' . date('Y') . str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while ($this->productoRepository->existeCodigoBarras($codigo));

        return $codigo;
    }
}