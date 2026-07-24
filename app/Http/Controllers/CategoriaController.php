<?php

namespace App\Http\Controllers;

use App\Http\Requests\Categoria\StoreCategoriaRequest;
use App\Http\Requests\Categoria\UpdateCategoriaRequest;
use App\Services\CategoriaService;
use Illuminate\Http\JsonResponse;

class CategoriaController extends Controller
{
    public function __construct(
        protected CategoriaService $categoriaService
    ) {}

    public function index(): JsonResponse
    {
        $categorias = $this->categoriaService->listCategorias();
        return response()->json(['data' => $categorias]);
    }

    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        $categoria = $this->categoriaService->createCategoria($request->validated());
        return response()->json([
            'message' => 'Categoría creada con éxito.',
            'data' => $categoria
        ], 201);
    }

    public function update(UpdateCategoriaRequest $request, int $id): JsonResponse
    {
        try {
            $categoria = $this->categoriaService->updateCategoria($id, $request->validated());
            return response()->json([
                'message' => 'Categoría actualizada con éxito.',
                'data' => $categoria
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 400);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categoriaService->deleteCategoria($id);
            return response()->json(['message' => 'Categoría eliminada correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 400);
        }
    }
}