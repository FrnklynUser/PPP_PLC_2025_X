<?php

namespace App\Livewire\Reportes;

use Livewire\Component;
use App\Models\Material;
use App\Models\MovimientoInventario;
use App\Models\Cliente;
use App\Models\GuiaRemision;
use App\Models\Camion;
use App\Exports\EntradasSalidasExport;
use App\Exports\ClientesActivosExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;

class ReporteFiltros extends Component
{
    public $tipo_reporte = 'movimientos_rango';
    public $fecha_inicio;
    public $fecha_fin;
    public $material_id = '';
    public $tipo_movimiento = '';
    public $materiales = [];
    public $data;
    public $dataChoferes;
    public $dataCamiones;

    public function mount()
    {
        $this->fecha_inicio = now()->startOfMonth()->toDateString();
        $this->fecha_fin = now()->toDateString();
        $this->materiales = Material::orderBy('nombre')->get();
        $this->data = collect();
        $this->dataChoferes = collect();
        $this->dataCamiones = collect();
    }

    public function render()
    {
        return view('livewire.reportes.reporte-filtros');
    }

    public function generarReporte()
    {
        $inicio = \Carbon\Carbon::parse($this->fecha_inicio)->startOfDay();
        $fin = \Carbon\Carbon::parse($this->fecha_fin)->endOfDay();

        switch ($this->tipo_reporte) {
            case 'movimientos_rango':
                $query = MovimientoInventario::with('material')
                    ->whereBetween('fecha_movimiento', [$inicio, $fin]);
                if (!empty($this->material_id)) {
                    $query->where('material_id', $this->material_id);
                }
                if (!empty($this->tipo_movimiento)) {
                    $query->where('tipo_movimiento', $this->tipo_movimiento);
                }
                $this->data = $query->orderBy('fecha_movimiento', 'desc')->get();
                break;

            case 'entradas_vs_salidas':
                $query = MovimientoInventario::query()
                    ->whereBetween('fecha_movimiento', [$inicio, $fin]);
                if (!empty($this->material_id)) {
                    $query->where('material_id', $this->material_id);
                }
                $this->data = $query
                    ->selectRaw('DATE(fecha_movimiento) as dia')
                    ->selectRaw('SUM(CASE WHEN tipo_movimiento = "entrada" THEN cantidad ELSE 0 END) as total_entradas')
                    ->selectRaw('SUM(CASE WHEN tipo_movimiento = "salida" THEN cantidad ELSE 0 END) as total_salidas')
                    ->groupBy('dia')
                    ->orderBy('dia')
                    ->get();
                break;

            case 'clientes_activos':
                $this->data = \App\Models\Cliente::query()
                    ->join('facturas', 'clientes.id', '=', 'facturas.cliente_id')
                    ->whereBetween('facturas.fecha_factura', [$inicio, $fin])
                    ->select('clientes.nombre', 'clientes.ruc')
                    ->selectRaw('COUNT(facturas.id) as numero_facturas')
                    ->selectRaw('SUM(facturas.total) as total_facturado')
                    ->groupBy('clientes.id', 'clientes.nombre', 'clientes.ruc')
                    ->orderByDesc('total_facturado')
                    ->get();
                break;

            case 'rendimiento_logistica':
                $this->dataChoferes = GuiaRemision::query()
                    ->join('choferes', 'guias_remision.chofer_id', '=', 'choferes.id')
                    ->whereBetween('guias_remision.fecha_emision', [$inicio, $fin])
                    ->selectRaw('choferes.nombre as chofer_nombre, COUNT(guias_remision.id) as total_guias')
                    ->groupBy('choferes.id', 'choferes.nombre')
                    ->orderByDesc('total_guias')
                    ->get();

                $this->dataCamiones = GuiaRemision::query()
                    ->join('camiones', 'guias_remision.camion_id', '=', 'camiones.id')
                    ->whereBetween('guias_remision.fecha_emision', [$inicio, $fin])
                    ->selectRaw('camiones.placa as camion_placa, camiones.marca as camion_marca, COUNT(guias_remision.id) as total_guias')
                    ->groupBy('camiones.id', 'camiones.placa', 'camiones.marca')
                    ->orderByDesc('total_guias')
                    ->get();
                break;
        }
    }

    public function exportXlsx()
    {
        $this->ensureDataReady();

        switch ($this->tipo_reporte) {
            case 'movimientos_rango':
                $export = new class($this->data) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
                    protected $data;
                    public function __construct($data) { $this->data = $data; }
                    public function collection() { return $this->data; }
                    public function headings(): array { return ['Fecha', 'Material', 'Tipo', 'Cantidad', 'Descripción']; }
                    public function map($row): array {
                        return [
                            \Carbon\Carbon::parse($row->fecha_movimiento)->format('d/m/Y H:i'),
                            optional($row->material)->nombre,
                            ucfirst($row->tipo_movimiento),
                            $row->cantidad,
                            $row->descripcion,
                        ];
                    }
                };
                return Excel::download($export, 'movimientos_rango.xlsx');
            case 'entradas_vs_salidas':
                return Excel::download(new EntradasSalidasExport(collect($this->data)), 'entradas_vs_salidas.xlsx');
            case 'clientes_activos':
                return Excel::download(new ClientesActivosExport(collect($this->data)), 'clientes_activos.xlsx');
            case 'rendimiento_logistica':
                $export = new class($this->dataChoferes) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
                    protected $data;
                    public function __construct($data) { $this->data = $data; }
                    public function collection() { return $this->data; }
                    public function headings(): array { return ['Chofer', 'Total Guías de Remisión']; }
                    public function map($row): array { return [$row->chofer_nombre, $row->total_guias]; }
                };
                return Excel::download($export, 'rendimiento_choferes.xlsx');
        }
    }

    public function exportCsv()
    {
        $this->ensureDataReady();

        switch ($this->tipo_reporte) {
            case 'movimientos_rango':
                $export = new class($this->data) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
                    protected $data;
                    public function __construct($data) { $this->data = $data; }
                    public function collection() { return $this->data; }
                    public function headings(): array { return ['Fecha', 'Material', 'Tipo', 'Cantidad', 'Descripción']; }
                    public function map($row): array {
                        return [
                            \Carbon\Carbon::parse($row->fecha_movimiento)->format('d/m/Y H:i'),
                            optional($row->material)->nombre,
                            ucfirst($row->tipo_movimiento),
                            $row->cantidad,
                            $row->descripcion,
                        ];
                    }
                };
                return Excel::download($export, 'movimientos_rango.csv', \Maatwebsite\Excel\Excel::CSV);
            case 'entradas_vs_salidas':
                return Excel::download(new EntradasSalidasExport(collect($this->data)), 'entradas_vs_salidas.csv', \Maatwebsite\Excel\Excel::CSV);
            case 'clientes_activos':
                return Excel::download(new ClientesActivosExport(collect($this->data)), 'clientes_activos.csv', \Maatwebsite\Excel\Excel::CSV);
            case 'rendimiento_logistica':
                $export = new class($this->dataChoferes) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
                    protected $data;
                    public function __construct($data) { $this->data = $data; }
                    public function collection() { return $this->data; }
                    public function headings(): array { return ['Chofer', 'Total Guías de Remisión']; }
                    public function map($row): array { return [$row->chofer_nombre, $row->total_guias]; }
                };
                return Excel::download($export, 'rendimiento_choferes.csv', \Maatwebsite\Excel\Excel::CSV);
        }
    }

    public function exportPdf()
    {
        $this->ensureDataReady();

        $baseData = [
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'filtros' => [
                'Material' => $this->material_id ? Material::find($this->material_id)->nombre ?? null : null,
                'Tipo de Movimiento' => $this->tipo_movimiento ? ucfirst($this->tipo_movimiento) : null,
            ]
        ];

        switch ($this->tipo_reporte) {
            case 'movimientos_rango':
                $pdf = Pdf::loadView('reportes.pdf.movimientos', array_merge($baseData, [
                    'data' => $this->data
                ]));
                return response()->streamDownload(fn() => print($pdf->output()), 'movimientos.pdf');
                
            case 'entradas_vs_salidas':
                $pdf = Pdf::loadView('reportes.pdf.entradas_salidas', array_merge($baseData, [
                    'data' => $this->data
                ]));
                return response()->streamDownload(fn() => print($pdf->output()), 'entradas_vs_salidas.pdf');
                
            case 'clientes_activos':
                $pdf = Pdf::loadView('reportes.pdf.clientes_activos', array_merge($baseData, [
                    'data' => $this->data
                ]));
                return response()->streamDownload(fn() => print($pdf->output()), 'clientes_activos.pdf');
                
            case 'rendimiento_logistica':
                $pdf = Pdf::loadView('reportes.pdf.rendimiento_logistica', array_merge($baseData, [
                    'dataChoferes' => $this->dataChoferes,
                    'dataCamiones' => $this->dataCamiones,
                ]));
                return response()->streamDownload(fn() => print($pdf->output()), 'rendimiento_logistica.pdf');
        }
    }

    protected function ensureDataReady(): void
    {
        if (($this->tipo_reporte === 'movimientos_rango' && ($this->data === null || $this->data->isEmpty()))
            || ($this->tipo_reporte === 'entradas_vs_salidas' && ($this->data === null || $this->data->isEmpty()))
            || ($this->tipo_reporte === 'clientes_activos' && ($this->data === null || $this->data->isEmpty()))
            || ($this->tipo_reporte === 'rendimiento_logistica' && (($this->dataChoferes === null || $this->dataChoferes->isEmpty()) && ($this->dataCamiones === null || $this->dataCamiones->isEmpty())))
        ) {
            $this->generarReporte();
        }
    }
}