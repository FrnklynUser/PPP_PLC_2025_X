<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chofer extends Model
{
    use HasFactory;

    protected $table = 'choferes';

    protected $fillable = [
        'nombre',
        'apellidos',
        'dni',
        'licencia',
        'direccion',
        'celular',
        'nextel',
        'empresa_transporte_id',
    ];

    public function empresaTransporte()
    {
        return $this->belongsTo(EmpresaTransporte::class, 'empresa_transporte_id');
    }
}
