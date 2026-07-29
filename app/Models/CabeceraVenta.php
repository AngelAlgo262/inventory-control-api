<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabeceraVenta extends Model
{
    use HasFactory;

    protected $table = 'cabecera_ventas';

    protected $fillable = [
        'user_id',
        'folio',
        'total',
        'metodo_pago',
        'monto_recibido',
        'cambio',
        'observaciones', 
        'movimiento',
        'fecha_venta',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'fecha_venta' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'cabecera_venta_id');
    }

    public function kardex(): HasMany
    {
        return $this->hasMany(Kardex::class, 'cabecera_venta_id');
    }
}