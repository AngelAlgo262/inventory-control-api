<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kardex extends Model
{
    use HasFactory;

    protected $table = 'kardex';

    protected $fillable = [
        'producto_id',
        'user_id',
        'cabecera_venta_id',
        'documento_referencia',
        'tipo_movimiento',
        'piezas',
        'stock_anterior',
        'stock_resultante',
    ];

    protected $casts = [
        'piezas' => 'integer',
        'stock_anterior' => 'integer',
        'stock_resultante' => 'integer',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

     public function cabecera_venta(): BelongsTo
    {
        return $this->belongsTo(CabeceraVenta::class, 'cabecera_venta_id');
    }
}