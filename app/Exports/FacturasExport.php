<?php

namespace App\Exports;

use App\Models\Factura;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class FacturasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle, WithEvents
{
    protected $startDate;
    protected $endDate;
    protected $tipo;
    protected $estado;

    public function __construct($startDate = null, $endDate = null, $tipo = null, $estado = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->tipo = $tipo;
        $this->estado = $estado;
    }

    public function collection()
    {
        $query = Factura::with(['cliente', 'proveedor']);

        // Aplicar filtros
        if ($this->startDate) {
            $query->whereDate('fecha_factura', '>=', $this->startDate);
        }
        
        if ($this->endDate) {
            $query->whereDate('fecha_factura', '<=', $this->endDate);
        }
        
        if ($this->tipo) {
            if ($this->tipo === 'venta') {
                $query->whereNotNull('cliente_id');
            } else {
                $query->whereNotNull('proveedor_id');
            }
        }
        
        if ($this->estado) {
            $query->where('estado', $this->estado);
        }

        return $query->orderBy('fecha_factura', 'desc')->get();
    }

    public function map($factura): array
    {
        return [
            $factura->numero_factura,
            $factura->fecha_factura->format('d/m/Y'),
            $factura->tipo_factura,
            $factura->cliente ? $factura->cliente->nombre : ($factura->proveedor ? $factura->proveedor->nombre : 'N/A'),
            $factura->sub_total,
            $factura->igv,
            $factura->total,
            $this->getEstadoText($factura->estado),
            $factura->created_at->format('d/m/Y H:i'),
            $factura->updated_at->format('d/m/Y H:i'),
        ];
    }

    public function headings(): array
    {
        return [
            'N° Factura',
            'Fecha',
            'Tipo',
            'Cliente/Proveedor',
            'Subtotal (S/)',
            'IGV (S/)',
            'Total (S/)',
            'Estado',
            'Creado',
            'Actualizado',
        ];
    }

    public function title(): string
    {
        return 'Reporte de Facturas';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo para el encabezado
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'font' => [
                    'color' => ['rgb' => 'FFFFFF'],
                ],
            ],
            // Estilo para las celdas de total
            'A' => ['alignment' => ['horizontal' => 'left']],
            'B' => ['alignment' => ['horizontal' => 'left']],
            'C' => ['alignment' => ['horizontal' => 'left']],
            'D' => ['alignment' => ['horizontal' => 'left']],
            'E' => ['numberFormat' => ['formatCode' => 'S/ #,##0.00'], 'alignment' => ['horizontal' => 'right']],
            'F' => ['numberFormat' => ['formatCode' => 'S/ #,##0.00'], 'alignment' => ['horizontal' => 'right']],
            'G' => ['numberFormat' => ['formatCode' => 'S/ #,##0.00'], 'alignment' => ['horizontal' => 'right']],
            'H' => ['alignment' => ['horizontal' => 'center']],
            'I' => ['alignment' => ['horizontal' => 'left']],
            'J' => ['alignment' => ['horizontal' => 'left']],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Aplicar bordes a todas las celdas con datos
                $event->sheet->getStyle(
                    'A1:'.$event->sheet->getHighestColumn().$event->sheet->getHighestRow()
                )->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Autoajustar el ancho de las columnas
                foreach(range('A','J') as $columnID) {
                    $event->sheet->getColumnDimension($columnID)->setAutoSize(true);
                }

                // Congelar la primera fila
                $event->sheet->freezePane('A2');
            },
        ];
    }

    protected function getEstadoText($estado)
    {
        $estados = [
            'pendiente' => 'Pendiente',
            'pagada' => 'Pagada',
            'anulada' => 'Anulada',
        ];

        return $estados[$estado] ?? $estado;
    }
}
