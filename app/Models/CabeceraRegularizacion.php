<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabeceraRegularizacion extends Model
{
    use HasFactory;

    protected $table = 'cabecera_regularizaciones';

    protected $fillable = [
        'usuario_id',
        'folio_regularizacion',
        'movimiento',
        'motivo',
        'fecha_regularizacion',
    ];

    protected $casts = [
        'fecha_regularizacion' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleRegularizacion::class, 'regularizacion_id');
    }
}