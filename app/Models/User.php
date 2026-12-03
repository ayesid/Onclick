<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_USUARIO = 'Usuario';
    public const ROLE_ADMINISTRADOR = 'Administrador';

    protected $fillable = [
        'name',
        'senombre',
        'apellido',
        'seapellido',
        'telefono',
        'direccion',
        'municipio_id',
        'tipo_persona_id',
        'activo',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function tipoPersona(): BelongsTo
    {
        return $this->belongsTo(TipoPersona::class, 'tipo_persona_id');
    }

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'municipio_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    public function verificationCodes(): HasMany
    {
        return $this->hasMany(VerificationCode::class);
    }

    public function getRoleName(): string
    {
        $tipo = $this->tipoPersona?->tipo_persona;
        if (in_array($tipo, [self::ROLE_ADMINISTRADOR, 'SuperAdmin'], true)) {
            return self::ROLE_ADMINISTRADOR;
        }

        return self::ROLE_USUARIO;
    }

    public function isAdministrador(): bool
    {
        return $this->getRoleName() === self::ROLE_ADMINISTRADOR;
    }
}
