<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camion extends Model
{
    use HasFactory;

    protected $table = 'camiones';

    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'capacidad',
        'empresa_transporte_id',
    ];

    public function empresaTransporte()
    {
        return $this->belongsTo(EmpresaTransporte::class, 'empresa_transporte_id');
    }
}
