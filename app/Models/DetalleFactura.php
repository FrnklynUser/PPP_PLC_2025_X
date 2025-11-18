<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema(
 *     title="DetalleFactura",
 *     description="Modelo de Detalle de Factura",
 *     @OA\Xml(name="DetalleFactura")
 * )
 */
class DetalleFactura extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'detalles_factura';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'factura_id',
        'material_id',
        'cantidad',
        'precio_unitario',
        'total_linea',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the invoice that owns the detail.
     */
    public function invoice()
    {
        return $this->belongsTo(Factura::class, 'factura_id');
    }

    /**
     * Get the material associated with the detail.
     */
    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }
}