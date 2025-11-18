<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'proveedores';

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

    /**
     * Relación: Un proveedor tiene muchos materiales
     */
    public function materiales()
    {
        return $this->hasMany(Material::class, 'proveedor_id');
    }

    /**
     * Relación: Un proveedor tiene muchas facturas
     */
    public function facturas()
    {
        return $this->hasMany(Factura::class, 'proveedor_id');
    }

    /**
     * Relación: Un proveedor tiene muchas guías de remisión
     */
    public function guiasRemision()
    {
        return $this->hasMany(GuiaRemision::class, 'proveedor_id');
    }

    /**
     * Relación: Un proveedor tiene muchos movimientos de inventario
     */
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'proveedor_id');
    }
}
