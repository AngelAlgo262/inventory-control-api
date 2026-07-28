<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'codigo_barras',
        'nombre',
        'descripcion',
        'stock',
        'precio_publico',
        'ubicacion',
        'precio_compra',
        'stock_minimo',
        'fecha_ultima_compra',
        'activo',
        'imagen_path',
    ];

    protected $casts = [
        'precio_compra' => 'decimal:2',
        'precio_publico' => 'decimal:2',
        'stock' => 'integer',
        'stock_minimo' => 'integer',
        'activo' => 'boolean',
        'fecha_ultima_compra' => 'datetime',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function detallesVentas(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }

    public function detallesCompras(): HasMany
    {
        return $this->hasMany(DetalleCompra::class, 'producto_id');
    }

    public function detallesRegularizaciones(): HasMany
    {
        return $this->hasMany(DetalleRegularizacion::class, 'producto_id');
    }

    public function kardex(): HasMany
    {
        return $this->hasMany(Kardex::class, 'producto_id');
    }
}