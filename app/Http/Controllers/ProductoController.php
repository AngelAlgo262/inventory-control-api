<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Producto\StoreProductoRequest;
use App\Http\Requests\Producto\UpdateProductoRequest;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    protected ProductoService $productoService;

    public function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
    }

    public function index(Request $request): JsonResponse
    {
        $productos = $this->productoService->getAllProductos($request->only(['categoria_id', 'search']));
        return response()->json(['data' => $productos], 200);
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $producto = $this->productoService->createProducto($request->validated());
        return response()->json([
            'message' => 'Producto creado con éxito.',
            'data' => $producto
        ], 201);
    }

    public function update(UpdateProductoRequest $request, int $id): JsonResponse
    {
        $producto = $this->productoService->updateProducto($id, $request->validated());
        return response()->json([
            'message' => 'Producto actualizado con éxito.',
            'data' => $producto
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->productoService->deleteProducto($id);
        return response()->json(['message' => 'Producto eliminado correctamente.'], 200);
    }

    /**
     * Endpoint para el escáner del celular
     * GET /api/productos/buscar/{codigo}
     */
    public function buscarPorCodigo(string $codigo): JsonResponse
    {
        $producto = $this->productoService->getProductoByCodigoBarras($codigo);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json(['data' => $producto], 200);
    }
}
