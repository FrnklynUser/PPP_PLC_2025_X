<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientesActivosExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Cliente',
            'RUC',
            'Número de Facturas',
            'Total Facturado (S/)',
        ];
    }

    public function map($row): array
    {
        return [
            $row->nombre,
            $row->ruc,
            $row->numero_facturas,
            $row->total_facturado,
        ];
    }
}
