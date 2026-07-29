<?php

namespace App\Repositories;

use App\Models\CabeceraVenta;
use App\Models\DetalleVenta;
use Illuminate\Database\Eloquent\Collection;

class VentaRepository
{
    public function getAll(): Collection
    {
        return CabeceraVenta::with(['detalles.producto', 'user'])->latest()->get();
    }

    public function findById(int $id): ?CabeceraVenta
    {
        return CabeceraVenta::with(['detalles.producto', 'user'])->find($id);
    }

    public function createCabecera(array $data): CabeceraVenta
    {
        return CabeceraVenta::create($data);

    }

    public function createDetalle(array $data): DetalleVenta
    {
        return DetalleVenta::create($data);
    }

    public function generarFolio(): string
    {
        $ultimoId = CabeceraVenta::max('id') ?? 0;
        return 'V-'. str_pad($ultimoId + 1, 5, '0', STR_PAD_LEFT);
    }
}