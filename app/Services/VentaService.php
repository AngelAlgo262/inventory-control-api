<?php

namespace App\Services;

use App\Repositories\VentaRepository;
use App\Repositories\ProductoRepository;
use App\Repositories\KardexRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class VentaService
{
    public function __construct(
        protected VentaRepository $ventaRepository,
        protected ProductoRepository $productoRepository,
        protected KardexRepository $kardexRepository
    ) {}

    public function listVentas()
    {
        return $this->ventaRepository->getAll();
    }

    public function registrarVenta(array $data)
    {
        // Iniciamos la transacción para asegurar atomicidad
        return DB::transaction(function () use ($data) {
            
            $totalVenta = 0;

            // 1. Validar Stock disponible de todos los productos antes de procesar
            foreach ($data['detalles'] as $item) {
                $producto = $this->productoRepository->findById($item['producto_id']);

                if ($producto->stock < $item['cantidad']) {
                    throw new Exception("Stock insuficiente para el producto: {$producto->nombre}. Disponible: {$producto->stock}", 422);
                }

                $totalVenta += ($item['cantidad'] * $item['precio_unitario']);
            }
              
            // 2. Crear la Cabecera de la Venta
            $cabeceraData = [
                'user_id' => Auth::id() ?? 1, // Usuario autenticado por Sanctum
                'folio' => $this->ventaRepository->generarFolio(),
                'total' => $totalVenta,
                'metodo_pago' => $data['metodo_pago'],
                'monto_recibido' => $data['monto_recibido'],
                'cambio' => $data['monto_recibido'] - $totalVenta,
                'observaciones' => $data['observaciones'] ?? null,
                'fecha_venta' => Carbon::now()
            ];
             
            $venta = $this->ventaRepository->createCabecera($cabeceraData);
            
            // 3. Crear Detalle, Descontar Stock y Registrar en Kardex
            foreach ($data['detalles'] as $item) {
                $producto = $this->productoRepository->findById($item['producto_id']);
                $subtotal = $item['cantidad'] * $item['precio_unitario'];
                //dd($venta->id);
                // Insertar detalle
                $this->ventaRepository->createDetalle([
                    'cabecera_venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $subtotal,
                ]);

                $stockAnterior = $producto->stock;
                $stockNuevo = $stockAnterior - $item['cantidad'];

                // Descontar stock del producto
                $this->productoRepository->update($producto->id, [
                    'stock' => $stockNuevo
                ]);

                // Registrar en Kardex el movimiento de salida
                $this->kardexRepository->registrarMovimiento([
                    'producto_id' => $producto->id,
                    'user_id' => Auth::id() ?? 1,
                    'cabecera_venta_id' => $venta->id,
                    'documento_referencia' => "{$venta->folio}",
                    'tipo_movimiento' => 'V',
                    'piezas' => $item['cantidad'],
                    'stock_anterior' => $stockAnterior,
                    'stock_resultante' => $stockNuevo,
                ]);
            }

            return $venta->load('detalles.producto');
        });
    }
}