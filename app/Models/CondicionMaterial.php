<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CondicionMaterial extends Model
{
    use HasFactory;

    protected $table = 'condiciones_material';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships (if any, based on the schema)
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'condicion_material_id');
    }
}
