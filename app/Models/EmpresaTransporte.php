<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpresaTransporte extends Model
{
    use HasFactory;

    protected $table = 'empresas_transporte';

    protected $fillable = [
        'nombre_razon_social',
        'ruc',
        'direccion',
        'celular',
    ];

    public function choferes()
    {
        return $this->hasMany(Chofer::class, 'empresa_transporte_id');
    }

    public function camiones()
    {
        return $this->hasMany(Camion::class, 'empresa_transporte_id');
    }
}
