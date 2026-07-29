<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Venta\StoreVentaRequest;
use App\Services\VentaService;
use Illuminate\Http\JsonResponse;
use Exception;

class VentaController extends Controller
{
    public function __construct(
        protected VentaService $ventaService
    ) {}

    public function index(): JsonResponse
    {
        $ventas = $this->ventaService->listVentas();
        return response()->json(['data' => $ventas]);
    }

    public function store(StoreVentaRequest $request): JsonResponse
    {
        try {
            $venta = $this->ventaService->registrarVenta($request->validated());
            
            return response()->json([
                'message' => 'Venta registrada con éxito.',
                'data' => $venta
            ], 201);
        } catch (Exception $e) {
            // Aseguramos que el status HTTP sea un entero válido (422 o 400 por defecto)
            $statusCode = (int) $e->getCode();
            if ($statusCode < 100 || $statusCode > 599) {
                $statusCode = 400; // Si traía un 0 o un string, lo forzamos a 400
            }

            return response()->json([
                'error' => $e->getMessage()
            ], $statusCode);
        }
    }
}
