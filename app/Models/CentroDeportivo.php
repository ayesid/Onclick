<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CentroDeportivo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'numero_canchas',
        'imagen',
        'descripcion',
        'parqueadero',
        'municipio_id',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'numero_canchas' => 'integer',
        ];
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    public function canchas(): HasMany
    {
        return $this->hasMany(Cancha::class);
    }

    public function horariocentrodeportivo(): HasMany
    {
        return $this->hasMany(HorarioCentroDeportivo::class);
    }

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class);
    }
}
