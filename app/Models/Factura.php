<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema(
 *     title="Factura",
 *     description="Modelo de Factura",
 *     @OA\Xml(name="Factura")
 * )
 */
class Factura extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'facturas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'numero_factura',
        'fecha_factura',
        'cliente_id',
        'proveedor_id',
        'observacion',
        'sub_total',
        'igv',
        'total',
        'estado',
        'fecha_pago',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_factura' => 'date',
        'fecha_pago' => 'date',
        'sub_total' => 'decimal:2',
        'igv' => 'decimal:2',
        'total' => 'decimal:2',
        'estado' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Estados de factura
     */
    const ESTADO_PENDIENTE = 1;
    const ESTADO_PAGADA = 2;
    const ESTADO_ANULADA = 3;

    /**
     * Relación: Una factura pertenece a un cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /**
     * Relación: Una factura pertenece a un proveedor
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /**
     * Relación: Una factura tiene muchos detalles
     */
    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class, 'factura_id');
    }

    /**
     * Relación: Una factura tiene muchas guías de remisión
     */
    public function guiasRemision()
    {
        return $this->hasMany(GuiaRemision::class, 'factura_id');
    }

    /**
     * Relación: Una factura tiene muchas bonificaciones
     */
    public function bonificaciones()
    {
        return $this->hasMany(Bonificacion::class, 'factura_id');
    }

    /**
     * Relación: Una factura tiene muchos movimientos de inventario
     */
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'factura_id');
    }

    public function attachments()
    {
        return $this->morphMany(\App\Models\Attachment::class, 'attachable');
    }

    /**
     * Verificar si la factura es de venta (tiene cliente)
     */
    public function esVenta(): bool
    {
        return !is_null($this->cliente_id);
    }

    /**
     * Verificar si la factura es de compra (tiene proveedor)
     */
    public function esCompra(): bool
    {
        return !is_null($this->proveedor_id);
    }

    /**
     * Verificar si la factura está pagada
     */
    public function estaPagada(): bool
    {
        return $this->estado === self::ESTADO_PAGADA;
    }

    /**
     * Verificar si la factura está pendiente
     */
    public function estaPendiente(): bool
    {
        return $this->estado === self::ESTADO_PENDIENTE;
    }

    /**
     * Calcular subtotal desde los detalles
     */
    public function calcularSubTotal(): float
    {
        return $this->detalles()->sum('total_linea');
    }

    /**
     * Calcular IGV (18%)
     */
    public function calcularIGV(): float
    {
        return $this->sub_total * 0.18;
    }

    /**
     * Calcular total
     */
    public function calcularTotal(): float
    {
        return $this->sub_total + $this->igv;
    }

    /**
     * Calcular descuento aplicado
     */
    public function calcularDescuento(): float
    {
        $bonificaciones = $this->bonificaciones;
        if ($bonificaciones->isEmpty()) {
            return 0;
        }
        
        $descuento = 0;
        foreach ($bonificaciones as $bonificacion) {
            if (!is_null($bonificacion->cantidad)) {
                $descuento += $bonificacion->cantidad;
            } elseif (!is_null($bonificacion->porcentaje_descuento)) {
                $descuento += $this->sub_total * ($bonificacion->porcentaje_descuento / 100);
            }
        }
        
        return $descuento;
    }

    /**
     * Recalcular montos de la factura
     */
    public function recalcular(): void
    {
        $this->sub_total = $this->calcularSubTotal();
        // Apply discount if any
        $descuento = $this->calcularDescuento();
        $this->sub_total = $this->sub_total - $descuento;
        $this->igv = $this->calcularIGV();
        $this->total = $this->calcularTotal();
        $this->save();
    }

    /**
     * Scope: Facturas pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_PENDIENTE);
    }

    /**
     * Scope: Facturas pagadas
     */
    public function scopePagadas($query)
    {
        return $query->where('estado', self::ESTADO_PAGADA);
    }

    /**
     * Scope: Facturas de venta
     */
    public function scopeVentas($query)
    {
        return $query->whereNotNull('cliente_id');
    }

    /**
     * Scope: Facturas de compra
     */
    public function scopeCompras($query)
    {
        return $query->whereNotNull('proveedor_id');
    }
}