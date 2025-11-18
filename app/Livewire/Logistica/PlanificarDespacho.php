<?php

namespace App\Livewire\Logistica;

use Livewire\Component;
use App\Models\Factura;
use App\Models\EmpresaTransporte;
use App\Models\Camion;
use App\Models\Chofer;
use App\Models\GuiaRemision;

class PlanificarDespacho extends Component
{
    public $facturas;
    public $empresas;
    public $camiones = [];
    public $choferes = [];

    public $factura_id;
    public $empresa_transporte_id;
    public $camion_id;
    public $chofer_id;
    public $motivo_traslado;
    public $fecha_traslado;
    public $punto_partida;
    public $punto_llegada;

    public function mount()
    {
        $this->facturas = Factura::with('cliente', 'proveedor')->get();
        $this->empresas = EmpresaTransporte::all();
    }

    public function updatedEmpresaTransporteId()
    {
        if ($this->empresa_transporte_id) {
            $this->camiones = Camion::where('empresa_transporte_id', $this->empresa_transporte_id)->get();
            $this->choferes = Chofer::where('empresa_transporte_id', $this->empresa_transporte_id)->get();
        } else {
            $this->camiones = [];
            $this->choferes = [];
        }
    }

    public function crearGuia()
    {
        $this->validate([
            'factura_id' => 'required|exists:facturas,id',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
            'camion_id' => 'required|exists:camiones,id',
            'chofer_id' => 'required|exists:choferes,id',
            'motivo_traslado' => 'required|string|max:255',
            'fecha_traslado' => 'required|date',
            'punto_partida' => 'required|string|max:255',
            'punto_llegada' => 'required|string|max:255',
        ]);

        $factura = Factura::findOrFail($this->factura_id);
        
        $guiaRemision = GuiaRemision::create([
            'numero_guia' => 'GR-' . date('YmdHis'),
            'factura_id' => $this->factura_id,
            'empresa_transporte_id' => $this->empresa_transporte_id,
            'camion_id' => $this->camion_id,
            'chofer_id' => $this->chofer_id,
            'motivo_traslado' => $this->motivo_traslado,
            'fecha_emision' => now(),
            'fecha_traslado' => $this->fecha_traslado,
            'punto_partida' => $this->punto_partida,
            'punto_llegada' => $this->punto_llegada,
            'estado' => GuiaRemision::ESTADO_PENDIENTE,
            'cliente_id' => $factura->cliente_id,
            'proveedor_id' => $factura->proveedor_id,
        ]);

        $this->dispatch('guia-created', guiaId: $guiaRemision->id);
        $this->resetForm();
        session()->flash('success', 'Guía de remisión creada exitosamente. ID: ' . $guiaRemision->numero_guia);
    }

    public function resetForm()
    {
        $this->factura_id = null;
        $this->empresa_transporte_id = null;
        $this->camion_id = null;
        $this->chofer_id = null;
        $this->motivo_traslado = null;
        $this->fecha_traslado = null;
        $this->punto_partida = null;
        $this->punto_llegada = null;
        $this->camiones = [];
        $this->choferes = [];
    }

    public function render()
    {
        return view('livewire.logistica.planificar-despacho');
    }
}
