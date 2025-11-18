<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EntradasSalidasExport implements FromCollection, WithHeadings, WithMapping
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
            'Día',
            'Total Entradas',
            'Total Salidas',
            'Balance Neto',
        ];
    }

    public function map($row): array
    {
        return [
            \Carbon\Carbon::parse($row->dia)->format('d/m/Y'),
            $row->total_entradas,
            $row->total_salidas,
            $row->total_entradas - $row->total_salidas,
        ];
    }


}
