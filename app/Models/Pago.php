<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    public const ESTADO_PENDIENTE = 'Pendiente';
    public const ESTADO_PAGADO = 'Pagado';
    public const ESTADO_REEMBOLSADO = 'Reembolsado';

    protected $fillable = [
        'reserva_id',
        'user_id',
        'monto',
        'metodo_pago',
        'estado',
        'referencia_pago',
        'codigo_transaccion',
        'fecha_pago',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'fecha_pago' => 'datetime',
        ];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
