<?php

namespace App\Models\System;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @OA\Schema(
 *     title="User",
 *     description="User model",
 *     @OA\Xml(name="User")
 * )
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'system_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        // use 'correo' as public field mapped to the underlying 'email' column
        'correo',
        'password',
        'role',
        'dni',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Accessor for `correo` (maps to `email` column).
     */
    public function getCorreoAttribute(): ?string
    {
        return $this->attributes['email'] ?? null;
    }

    /**
     * Mutator for `correo` (writes into `email` column).
     */
    public function setCorreoAttribute($value): void
    {
        $this->attributes['email'] = $value;
    }

    /**
     * Constantes de roles
     */
    const ROLE_ADMINISTRADOR = 'administrador';
    const ROLE_SUPERVISOR = 'supervisor';
    const ROLE_OPERARIO = 'operario';

    /**
     * Obtener todos los roles disponibles
     */
    public static function getRoles(): array
    {
        return [
            self::ROLE_ADMINISTRADOR,
            self::ROLE_SUPERVISOR,
            self::ROLE_OPERARIO,
        ];
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMINISTRADOR;
    }

    /**
     * Verificar si el usuario es supervisor
     */
    public function isSupervisor(): bool
    {
        return $this->role === self::ROLE_SUPERVISOR;
    }

    /**
     * Verificar si el usuario es operario
     */
    public function isOperario(): bool
    {
        return $this->role === self::ROLE_OPERARIO;
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Verificar si el usuario tiene alguno de los roles especificados
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    /**
     * Obtener el nombre amigable del rol
     */
    public function getRoleName(): string
    {
        return match($this->role) {
            self::ROLE_ADMINISTRADOR => 'Administrador',
            self::ROLE_SUPERVISOR => 'Supervisor',
            self::ROLE_OPERARIO => 'Operario',
            default => 'Sin rol',
        };
    }

    /**
     * Relación con movimientos de inventario creados por el usuario
     */
    public function movimientosInventario()
    {
        return $this->hasMany(\App\Models\MovimientoInventario::class, 'user_id');
    }
}