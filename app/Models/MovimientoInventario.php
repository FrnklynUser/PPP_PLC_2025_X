<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\System\User;

class MovimientoInventario extends Model
{
    use HasFactory;

    protected $table = 'movimientos_inventario';

    protected $fillable = [
        'material_id',
        'user_id',
        'tipo_movimiento',
        'status', // Agregado para la gestión de aprobaciones
        'cantidad',
        'fecha_movimiento',
        'proveedor_id',
        'cliente_id',
        'guia_remision_id',
        'factura_id',
        'condicion_material_id',
        'descripcion',
    ];

    protected $casts = [
        'fecha_movimiento' => 'datetime',
    ];

    // Relationships
    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function guiaRemision()
    {
        return $this->belongsTo(GuiaRemision::class, 'guia_remision_id');
    }

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'factura_id');
    }

    public function condicionMaterial()
    {
        return $this->belongsTo(CondicionMaterial::class, 'condicion_material_id');
    }
}
