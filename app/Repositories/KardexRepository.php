<?php

namespace App\Repositories;

use App\Models\Kardex;

class KardexRepository
{
    public function registrarMovimiento(array $data): Kardex
    {
        return Kardex::create($data);
    }
}