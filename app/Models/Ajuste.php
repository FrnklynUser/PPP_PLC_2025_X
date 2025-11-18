<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\System\User;

class Ajuste extends Model
{
    use HasFactory;

    protected $table = 'ajustes';

    protected $fillable = [
        'material_id',
        'usuario_id',
        'cantidad_sistema',
        'cantidad_fisica',
        'diferencia',
        'motivo',
        'estado',
        'observaciones_supervisor',
        'aprobado_por',
        'fecha_aprobacion',
    ];

    protected $casts = [
        'fecha_aprobacion' => 'datetime',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function aprobadoPor()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }
}
