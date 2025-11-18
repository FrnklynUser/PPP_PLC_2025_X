<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bonificacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bonificaciones';

    protected $fillable = [
        'factura_id',
        'cantidad',
        'porcentaje_descuento',
        'observacion',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function factura()
    {
        return $this->belongsTo(Factura::class, 'factura_id');
    }
}
