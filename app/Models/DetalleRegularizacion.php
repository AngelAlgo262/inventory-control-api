<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleRegularizacion extends Model
{
    use HasFactory;

    protected $table = 'detalle_regularizaciones';

    protected $fillable = [
        'regularizacion_id',
        'producto_id',
        'tipo_ajuste',
        'cantidad',
    ];

    protected $casts = [
        'cantidad' => 'integer',
    ];

    public function regularizacion(): BelongsTo
    {
        return $this->belongsTo(CabeceraRegularizacion::class, 'regularizacion_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}