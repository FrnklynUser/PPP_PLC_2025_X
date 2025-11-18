<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'materiales';

    protected $fillable = [
        'nombre',
        'descripcion',
        'unidad_medida',
        'proveedor_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relación: Un material pertenece a un proveedor
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /**
     * Relación: Un material tiene muchos detalles de factura
     */
    public function detallesFactura()
    {
        return $this->hasMany(DetalleFactura::class, 'material_id');
    }

    /**
     * Relación: Un material tiene muchos movimientos de inventario
     */
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'material_id');
    }

    /**
     * Calcular stock actual basado en movimientos
     */
    public function getStockActualAttribute(): float
    {
        return $this->movimientosInventario()
            ->selectRaw('
                SUM(CASE
                    WHEN tipo_movimiento = "entrada" THEN cantidad
                    WHEN tipo_movimiento = "salida" THEN -cantidad
                    ELSE cantidad
                END) as stock_total
            ')
            ->value('stock_total') ?? 0;
    }

    /**
     * Scope: Materiales con stock bajo
     */
    public function scopeStockBajo($query, $minimo = 50)
    {
        return $query->whereHas('movimientosInventario', function($q) use ($minimo) {
            // Esta es una aproximación, idealmente deberías tener un campo stock en la tabla
        });
    }
}
