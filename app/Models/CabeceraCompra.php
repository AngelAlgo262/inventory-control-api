<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabeceraCompra extends Model
{
    use HasFactory;

    protected $table = 'cabecera_compras';

    protected $fillable = [
        'usuario_id',
        'folio_compra',
        'proveedor',
        'movimiento',
        'total',
        'fecha_compra',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'fecha_compra' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }
}