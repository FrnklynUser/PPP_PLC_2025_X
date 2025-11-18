<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'ruc',
        'direccion',
        'celular',
        'correo',
    ];
    
    protected $dates = [
        'email_verified_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships (if any, based on the schema)
    public function facturas()
    {
        return $this->hasMany(Factura::class, 'cliente_id');
    }

    public function guiasRemision()
    {
        return $this->hasMany(GuiaRemision::class, 'cliente_id');
    }

    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'cliente_id');
    }
}
