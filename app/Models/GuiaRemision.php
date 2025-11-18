<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuiaRemision extends Model
{
    use HasFactory;

    protected $table = 'guias_remision';

    protected $fillable = [
        'numero_guia',
        'motivo_traslado',
        'fecha_emision',
        'fecha_traslado',
        'punto_partida',
        'punto_llegada',
        'estado', // pendiente, en_transito, entregado, cancelado
        'factura_id',
        'empresa_transporte_id',
        'camion_id',
        'chofer_id',
        'cliente_id',
        'proveedor_id',
    ];

    protected $casts = [
        'fecha_emision' => 'datetime',
        'fecha_traslado' => 'datetime',
    ];

    // Constants for status
    const ESTADO_PENDIENTE = 1;
    const ESTADO_EN_TRANSITO = 2;
    const ESTADO_ENTREGADO = 3;
    const ESTADO_CANCELADO = 4;

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'factura_id');
    }

    public function empresaTransporte()
    {
        return $this->belongsTo(EmpresaTransporte::class, 'empresa_transporte_id');
    }

    public function camion()
    {
        return $this->belongsTo(Camion::class, 'camion_id');
    }

    public function chofer()
    {
        return $this->belongsTo(Chofer::class, 'chofer_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function attachments()
    {
        return $this->morphMany(\App\Models\Attachment::class, 'attachable');
    }
}